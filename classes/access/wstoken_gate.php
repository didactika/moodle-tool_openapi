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

use tool_openapi\local\service_functions;

/**
 * Authorizes a request bearing an existing Moodle webservice token
 * (external_tokens), reused for reading documentation instead of issuing a
 * second secret to an integrator that already has one.
 *
 * The scope is always that token's own service functions, computed live
 * from external_services_functions -- never the full catalog, not even for
 * an administrator's token, and never stored on any tool_openapi table.
 *
 * A token opens the document only while the token, its user and its service
 * meet the conditions that core's webservice::authenticate_user() sets on
 * them; whether web services are turned on for the site is not one of the
 * checks. The gate only reads: it does not log the user in, delete tokens or
 * trigger events.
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
     * @param string|null $requestedservice Unused: the scope is always the token's own service.
     * @return scope|null
     */
    public function authorize(?string $requestedservice): ?scope {
        global $DB;

        $token = optional_param('wstoken', '', PARAM_ALPHANUM);
        if ($token === '') {
            return null;
        }

        $record = $DB->get_record('external_tokens', ['token' => $token], '*', IGNORE_MISSING);
        if (!$record || !$this->token_accepted($record)) {
            return null;
        }

        $user = $DB->get_record('user', ['id' => $record->userid, 'deleted' => 0], '*', IGNORE_MISSING);
        if (!$user || !$this->account_accepted($user) || !$this->maintenance_admits($user)) {
            return null;
        }

        $service = $DB->get_record(
            'external_services',
            ['id' => $record->externalserviceid, 'enabled' => 1],
            'id, requiredcapability, restrictedusers',
            IGNORE_MISSING
        );
        if (!$service || !$this->service_admits($service, $user)) {
            return null;
        }

        return scope::limited_to(service_functions::for_id((int) $service->id));
    }

    /**
     * Whether the token is in date, usable from this address and, if it is bound to a session, that session is alive.
     *
     * @param \stdClass $token A row of external_tokens.
     * @return bool
     */
    private function token_accepted(\stdClass $token): bool {
        return !$this->has_expired($token->validuntil)
            && $this->address_accepted($token->iprestriction)
            && (!$token->sid || \core\session\manager::session_exists($token->sid));
    }

    /**
     * Whether the account of the token's user may use web services.
     *
     * @param \stdClass $user A row of user.
     * @return bool
     */
    private function account_accepted(\stdClass $user): bool {
        return !empty($user->confirmed)
            && empty($user->suspended)
            && $user->auth !== 'nologin'
            && !$this->password_expired($user);
    }

    /**
     * Whether the authentication method of the user expires passwords and this one has expired.
     *
     * @param \stdClass $user A row of user.
     * @return bool
     */
    private function password_expired(\stdClass $user): bool {
        $auth = \core\di::get(\core\authentication::class)->get_plugin($user->auth);

        return !empty($auth->config->expiration)
            && $auth->config->expiration == 1
            && (int) $auth->password_expire($user->username) < 0;
    }

    /**
     * Whether maintenance mode, when on, lets the user in.
     *
     * @param \stdClass $user A row of user.
     * @return bool
     */
    private function maintenance_admits(\stdClass $user): bool {
        global $CFG;

        return empty($CFG->maintenance_enabled)
            || has_capability('moodle/site:maintenanceaccess', \context_system::instance(), $user);
    }

    /**
     * Whether the user meets the required capability and the allowed users list of the service.
     *
     * @param \stdClass $service A row of external_services.
     * @param \stdClass $user A row of user.
     * @return bool
     */
    private function service_admits(\stdClass $service, \stdClass $user): bool {
        if (
            $service->requiredcapability
            && !has_capability($service->requiredcapability, \context_system::instance(), $user)
        ) {
            return false;
        }

        return !$service->restrictedusers || $this->allowed_user_accepted((int) $service->id, (int) $user->id);
    }

    /**
     * Whether the user is on the allowed users list of a restricted service, in date and from this address.
     *
     * @param int $serviceid
     * @param int $userid
     * @return bool
     */
    private function allowed_user_accepted(int $serviceid, int $userid): bool {
        global $DB;

        $allowed = $DB->get_record(
            'external_services_users',
            ['externalserviceid' => $serviceid, 'userid' => $userid],
            'id, validuntil, iprestriction',
            IGNORE_MULTIPLE
        );

        return $allowed
            && !$this->has_expired($allowed->validuntil)
            && $this->address_accepted($allowed->iprestriction);
    }

    /**
     * Whether a validuntil value of core lies in the past; an empty one never does.
     *
     * @param int|string|null $validuntil
     * @return bool
     */
    private function has_expired(int|string|null $validuntil): bool {
        return !empty($validuntil) && $validuntil < time();
    }

    /**
     * Whether the request address satisfies an IP restriction; an empty one accepts any.
     *
     * @param string|null $iprestriction
     * @return bool
     */
    private function address_accepted(?string $iprestriction): bool {
        return !$iprestriction || address_in_subnet(getremoteaddr(), $iprestriction);
    }
}
