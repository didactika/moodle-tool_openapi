<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace tool_openapi\access;

use tool_openapi\local\cli_generator;
use tool_openapi\local\service_functions;

/**
 * Authorizes a request bearing an existing Moodle webservice token
 * (external_tokens), reused for reading documentation instead of issuing a
 * second secret to an integrator that already has one.
 *
 * The scope is always that token's own service functions, computed live
 * from external_services_functions -- never the full catalog, not even for
 * an administrator's token, and never stored on any tool_openapi table.
 * Enabling this gate adds no new authorization surface: anyone who could
 * already obtain a legitimate wstoken already had access to call those
 * functions; seeing them documented gives nothing they did not already
 * have.
 *
 * A token opens the document only while the site, the token, its user and
 * its service meet the conditions Moodle sets on a call. The gate only
 * reads: it does not log the user in, delete tokens or trigger events.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class wstoken_gate implements access_gate {
    /**
     * Whether the wstoken-reuse gate is turned on.
     *
     * @return bool
     */
    public function is_enabled(): bool {
        return (bool) get_config('tool_openapi', 'enablewstokengate');
    }

    /**
     * Authorizes via an existing Moodle webservice token.
     *
     * A token documents exactly what it could call, so it is accepted only
     * when Moodle would let it call a function over a protocol this plugin
     * documents: the checks of webservice_base_server::authenticate_user()
     * and load_function_info() in webservice/lib.php, maintenance mode
     * included, minus their side effects (logging the user in, deleting
     * expired tokens, login-failed events) which have no place on a
     * read-only endpoint.
     *
     * @param string|null $requestedservice Unused: the scope is always the token's own service.
     * @return scope|null
     */
    public function authorize(?string $requestedservice): ?scope {
        global $CFG, $DB;

        $token = optional_param('wstoken', '', PARAM_ALPHANUM);
        if ($token === '' || empty($CFG->enablewebservices)) {
            return null;
        }

        // Permanent tokens only: the protocols refuse an embedded (session) token.
        $record = $DB->get_record(
            'external_tokens',
            ['token' => $token, 'tokentype' => EXTERNAL_TOKEN_PERMANENT],
            '*',
            IGNORE_MISSING
        );
        if (!$record || !self::token_is_usable($record)) {
            return null;
        }

        $user = $DB->get_record('user', ['id' => $record->userid, 'deleted' => 0], '*', IGNORE_MISSING);
        $context = \context::instance_by_id($record->contextid, IGNORE_MISSING);
        if (!$user || !$context || !self::user_may_log_in($user) || !self::maintenance_admits($user)) {
            return null;
        }
        if (!self::may_use_a_protocol($context, $user)) {
            return null;
        }

        $service = $DB->get_record('external_services', ['id' => $record->externalserviceid, 'enabled' => 1], '*', IGNORE_MISSING);
        if (!$service || !self::service_allows($service, $user, $context)) {
            return null;
        }

        return scope::limited_to(service_functions::for_id((int) $service->id));
    }

    /**
     * The token's own limits: expiry, IP restriction, and for a
     * session-bound token, its session still existing.
     *
     * @param \stdClass $record An external_tokens row.
     * @return bool
     */
    private static function token_is_usable(\stdClass $record): bool {
        if (!empty($record->validuntil) && $record->validuntil < time()) {
            return false;
        }
        if (!empty($record->iprestriction) && !address_in_subnet(getremoteaddr(), $record->iprestriction)) {
            return false;
        }

        return empty($record->sid) || \core\session\manager::session_exists($record->sid);
    }

    /**
     * What Moodle asks of a user before an external login: confirmed, not
     * suspended, an authentication plugin that is enabled, and a password
     * that has not expired where the plugin expires them.
     *
     * @param \stdClass $user A user row, not deleted.
     * @return bool
     */
    private static function user_may_log_in(\stdClass $user): bool {
        $authentication = \core\di::get(\core\authentication::class);
        if (
            empty($user->confirmed)
            || !empty($user->suspended)
            || $user->auth === 'nologin'
            || !$authentication->is_enabled($user->auth)
        ) {
            return false;
        }

        $auth = $authentication->get_plugin($user->auth);
        if (empty($auth->config->expiration) || $auth->config->expiration != 1) {
            return true;
        }

        return (int) $auth->password_expire($user->username) >= 0;
    }

    /**
     * Whether maintenance mode, when on, lets the user in.
     *
     * @param \stdClass $user A user row, not deleted.
     * @return bool
     */
    private static function maintenance_admits(\stdClass $user): bool {
        global $CFG;

        return empty($CFG->maintenance_enabled)
            || has_capability('moodle/site:maintenanceaccess', \context_system::instance(), $user);
    }

    /**
     * Whether one of the protocols this plugin documents is enabled and
     * open to the user: each server asks for its own
     * webservice/<protocol>:use, in the token's context.
     *
     * @param \context $context The token's context.
     * @param \stdClass $user
     * @return bool
     */
    private static function may_use_a_protocol(\context $context, \stdClass $user): bool {
        global $CFG;

        $enabled = explode(',', (string) ($CFG->webserviceprotocols ?? ''));
        foreach (array_intersect(cli_generator::PROTOCOLS, $enabled) as $protocol) {
            $capability = "webservice/{$protocol}:use";
            // Listed but not installed: no such capability, and no way to call it.
            if (get_capability_info($capability) && has_capability($capability, $context, $user)) {
                return true;
            }
        }

        return false;
    }

    /**
     * The service's own limits on who may use it: a required capability,
     * and for a restricted service, the user's entry in its allowed users
     * with that entry's expiry and IP restriction.
     *
     * @param \stdClass $service An external_services row.
     * @param \stdClass $user
     * @param \context $context The token's context.
     * @return bool
     */
    private static function service_allows(\stdClass $service, \stdClass $user, \context $context): bool {
        global $DB;

        if ($service->requiredcapability && !has_capability($service->requiredcapability, $context, $user)) {
            return false;
        }
        if (!$service->restrictedusers) {
            return true;
        }

        $allowed = $DB->get_record(
            'external_services_users',
            ['externalserviceid' => $service->id, 'userid' => $user->id],
            '*',
            IGNORE_MULTIPLE
        );

        return $allowed
            && (empty($allowed->validuntil) || $allowed->validuntil >= time())
            && (empty($allowed->iprestriction) || address_in_subnet(getremoteaddr(), $allowed->iprestriction));
    }
}
