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

/**
 * Tests for wstoken_gate.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\tool_openapi\access\wstoken_gate::class)]
final class wstoken_gate_test extends \advanced_testcase {
    /**
     * Cleans up the simulated request after each test.
     */
    protected function tearDown(): void {
        unset($_GET['wstoken'], $_SERVER['REMOTE_ADDR']);
        parent::tearDown();
    }

    /**
     * Creates an external_services row wired to one function.
     *
     * @param int $enabled
     * @param array $fields Other external_services columns to set.
     * @return int The service id.
     */
    private function create_service(int $enabled = 1, array $fields = []): int {
        global $DB;

        $serviceid = $DB->insert_record('external_services', (object) ($fields + [
            'name' => 'svc',
            'shortname' => 'svc',
            'enabled' => $enabled,
            'restrictedusers' => 0,
            'downloadfiles' => 0,
            'uploadfiles' => 0,
            'timecreated' => time(),
        ]));
        $DB->insert_record('external_services_functions', (object) [
            'externalserviceid' => $serviceid,
            'functionname' => 'core_course_get_courses',
        ]);

        return $serviceid;
    }

    /**
     * Inserts an external_tokens row for the given service.
     *
     * @param int $serviceid
     * @param string $token
     * @param int|null $validuntil
     * @param array $fields Other external_tokens columns to set (userid, iprestriction, sid...).
     */
    private function create_token(int $serviceid, string $token, ?int $validuntil = null, array $fields = []): void {
        global $DB;

        $DB->insert_record('external_tokens', (object) ($fields + [
            'token' => $token,
            'tokentype' => 0,
            'userid' => get_admin()->id,
            'externalserviceid' => $serviceid,
            'contextid' => \context_system::instance()->id,
            'creatorid' => get_admin()->id,
            'validuntil' => $validuntil,
            'timecreated' => time(),
        ]));
    }

    /**
     * A site with web services and the REST protocol on, and a request
     * carrying a token for a fresh service.
     *
     * @param array $tokenfields See create_token().
     * @param array $servicefields See create_service().
     * @return int The service id.
     */
    private function request_with_token(array $tokenfields = [], array $servicefields = []): int {
        set_config('enablewebservices', 1);
        set_config('webserviceprotocols', 'rest');
        $serviceid = $this->create_service(1, $servicefields);
        $this->create_token($serviceid, 'validtoken123', null, $tokenfields);
        $_GET['wstoken'] = 'validtoken123';

        return $serviceid;
    }

    /**
     * A user who may call the REST protocol, so that a refusal in a test
     * comes from the one thing that test takes away.
     *
     * @param array $fields User columns to set.
     * @return \stdClass
     */
    private function create_rest_user(array $fields = []): \stdClass {
        $user = $this->getDataGenerator()->create_user($fields);
        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('webservice/rest:use', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $user->id, \context_system::instance());

        return $user;
    }

    /**
     * No wstoken param at all: this gate does not authorize.
     */
    public function test_no_token_param_does_not_authorize(): void {
        $this->resetAfterTest();

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A well-formed but unknown token does not authorize.
     */
    public function test_unknown_token_does_not_authorize(): void {
        $this->resetAfterTest();
        $_GET['wstoken'] = 'doesnotexist123';

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A valid token grants exactly its service's own functions.
     */
    public function test_valid_token_is_limited_to_its_service(): void {
        $this->resetAfterTest();
        $this->request_with_token();

        $scope = (new wstoken_gate())->authorize(null);

        $this->assertNotNull($scope);
        $this->assertSame(['core_course_get_courses'], $scope->allowed_functions());
    }

    /**
     * An expired token does not authorize.
     */
    public function test_expired_token_does_not_authorize(): void {
        $this->resetAfterTest();
        set_config('enablewebservices', 1);
        set_config('webserviceprotocols', 'rest');
        $serviceid = $this->create_service();
        $this->create_token($serviceid, 'expiredtoken123', time() - 3600);
        $_GET['wstoken'] = 'expiredtoken123';

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A token for a disabled service does not authorize.
     */
    public function test_token_for_disabled_service_does_not_authorize(): void {
        $this->resetAfterTest();
        set_config('enablewebservices', 1);
        set_config('webserviceprotocols', 'rest');
        $serviceid = $this->create_service(0);
        $this->create_token($serviceid, 'validtoken123');
        $_GET['wstoken'] = 'validtoken123';

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * With web services off, no token can call anything, so none reads
     * the documentation either.
     */
    public function test_token_does_not_authorize_with_web_services_off(): void {
        $this->resetAfterTest();
        $this->request_with_token();
        set_config('enablewebservices', 0);

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A token restricted to an address is accepted from it and refused
     * from elsewhere, as core does.
     */
    public function test_token_ip_restriction_is_enforced(): void {
        $this->resetAfterTest();
        $this->request_with_token(['iprestriction' => '192.0.2.0/24']);

        $_SERVER['REMOTE_ADDR'] = '192.0.2.5';
        $this->assertNotNull((new wstoken_gate())->authorize(null));

        $_SERVER['REMOTE_ADDR'] = '198.51.100.1';
        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * Only a permanent token: the protocols refuse an embedded one.
     */
    public function test_embedded_token_is_refused(): void {
        $this->resetAfterTest();
        $this->request_with_token(['tokentype' => EXTERNAL_TOKEN_EMBEDDED]);

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * No documented protocol enabled: the token cannot call anything.
     */
    public function test_token_does_not_authorize_without_a_documented_protocol(): void {
        $this->resetAfterTest();
        $this->request_with_token();
        set_config('webserviceprotocols', 'soap');

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * The user needs the protocol's own capability, as each server asks.
     */
    public function test_protocol_capability_is_enforced(): void {
        $this->resetAfterTest();
        // A site with the mobile app enabled gives it to every authenticated user.
        foreach (get_roles_with_capability('webservice/rest:use') as $role) {
            unassign_capability('webservice/rest:use', $role->id);
        }
        $user = $this->getDataGenerator()->create_user();
        $this->request_with_token(['userid' => $user->id]);

        $this->assertNull((new wstoken_gate())->authorize(null));

        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('webservice/rest:use', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $user->id, \context_system::instance());
        $this->assertNotNull((new wstoken_gate())->authorize(null));
    }

    /**
     * Catalyst's webservice_restful is documented too: its capability
     * alone opens the gate when it is the enabled protocol.
     */
    public function test_restful_protocol_opens_the_gate(): void {
        $this->resetAfterTest();
        if (!get_capability_info('webservice/restful:use')) {
            $this->markTestSkipped('webservice_restful is not installed.');
        }
        foreach (get_roles_with_capability('webservice/rest:use') as $role) {
            unassign_capability('webservice/rest:use', $role->id);
        }
        $user = $this->getDataGenerator()->create_user();
        $this->request_with_token(['userid' => $user->id]);
        set_config('webserviceprotocols', 'restful');

        $this->assertNull((new wstoken_gate())->authorize(null));

        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('webservice/restful:use', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $user->id, \context_system::instance());
        $this->assertNotNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A protocol listed as enabled but not installed opens nothing.
     */
    public function test_protocol_that_is_not_installed_is_ignored(): void {
        $this->resetAfterTest();
        $this->request_with_token();
        set_config('webserviceprotocols', 'restful');
        if (get_capability_info('webservice/restful:use')) {
            $this->markTestSkipped('webservice_restful is installed.');
        }

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A session-bound token whose session is gone is refused.
     */
    public function test_session_token_without_its_session_is_refused(): void {
        $this->resetAfterTest();
        $this->request_with_token(['sid' => 'nosuchsession']);

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * Users Moodle would not log in: their token reads nothing.
     *
     * @return array
     */
    public static function refused_user_provider(): array {
        return [
            'suspended' => [['suspended' => 1]],
            'not confirmed' => [['confirmed' => 0]],
            'nologin' => [['auth' => 'nologin']],
            'authentication plugin disabled' => [['auth' => 'ldap']],
        ];
    }

    /**
     * The token's user must still be allowed to log in.
     *
     * @param array $fields The user columns that make Moodle refuse the login.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('refused_user_provider')]
    public function test_token_of_a_user_who_cannot_log_in_is_refused(array $fields): void {
        $this->resetAfterTest();
        $user = $this->create_rest_user($fields);
        $this->request_with_token(['userid' => $user->id]);

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * The same user, with nothing against the login, is accepted: the
     * refusals above come from the user's state alone.
     */
    public function test_token_of_a_plain_user_with_the_protocol_capability_is_accepted(): void {
        $this->resetAfterTest();
        $user = $this->create_rest_user();
        $this->request_with_token(['userid' => $user->id]);

        $this->assertNotNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A deleted user's token reads nothing.
     */
    public function test_token_of_a_deleted_user_is_refused(): void {
        global $DB;
        $this->resetAfterTest();
        $user = $this->create_rest_user();
        $this->request_with_token(['userid' => $user->id]);
        // Not delete_user(): it removes the user's tokens, and the row would never be read.
        $DB->set_field('user', 'deleted', 1, ['id' => $user->id]);

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * Where the authentication plugin expires passwords, an expired one
     * closes the gate as it closes the protocols.
     */
    public function test_token_of_a_user_with_an_expired_password_is_refused(): void {
        $this->resetAfterTest();
        $user = $this->create_rest_user();
        $this->request_with_token(['userid' => $user->id]);
        set_config('expiration', 1, 'auth_manual');
        set_config('expirationtime', 30, 'auth_manual');

        $this->assertNotNull((new wstoken_gate())->authorize(null));

        set_user_preference('auth_manual_passwordupdatetime', time() - 40 * DAYSECS, $user);
        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A service's required capability applies to the token's user.
     */
    public function test_service_required_capability_is_enforced(): void {
        $this->resetAfterTest();
        $user = $this->create_rest_user();
        $this->request_with_token(['userid' => $user->id], ['requiredcapability' => 'moodle/site:config']);

        $this->assertNull((new wstoken_gate())->authorize(null));

        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/site:config', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $user->id, \context_system::instance());
        $this->assertNotNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A restricted service accepts only its allowed users, within their
     * own expiry.
     */
    public function test_restricted_service_requires_an_allowed_user(): void {
        global $DB;
        $this->resetAfterTest();
        $serviceid = $this->request_with_token([], ['restrictedusers' => 1]);

        $this->assertNull((new wstoken_gate())->authorize(null));

        $allowedid = $DB->insert_record('external_services_users', (object) [
            'externalserviceid' => $serviceid,
            'userid' => get_admin()->id,
            'timecreated' => time(),
        ]);
        $this->assertNotNull((new wstoken_gate())->authorize(null));

        $DB->set_field('external_services_users', 'validuntil', time() - 3600, ['id' => $allowedid]);
        $this->assertNull((new wstoken_gate())->authorize(null));

        $DB->set_field('external_services_users', 'validuntil', null, ['id' => $allowedid]);
        $DB->set_field('external_services_users', 'iprestriction', '192.0.2.0/24', ['id' => $allowedid]);
        $_SERVER['REMOTE_ADDR'] = '198.51.100.1';
        $this->assertNull((new wstoken_gate())->authorize(null));
        $_SERVER['REMOTE_ADDR'] = '192.0.2.5';
        $this->assertNotNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A refusal only reads: the token stays where it was and nothing is logged.
     */
    public function test_refusal_leaves_the_token_and_logs_nothing(): void {
        global $DB;
        $this->resetAfterTest();
        $this->request_with_token(['sid' => 'nosuchsession']);
        $sink = $this->redirectEvents();

        $this->assertNull((new wstoken_gate())->authorize(null));

        $this->assertTrue($DB->record_exists('external_tokens', ['token' => 'validtoken123']));
        $this->assertSame([], $sink->get_events());
        $sink->close();
    }

    /**
     * In maintenance mode only a user with maintenance access is accepted.
     */
    public function test_maintenance_mode_admits_only_users_with_maintenance_access(): void {
        $this->resetAfterTest();
        $user = $this->create_rest_user();
        $this->request_with_token(['userid' => $user->id]);
        set_config('maintenance_enabled', 1);

        $this->assertNull((new wstoken_gate())->authorize(null));

        $roleid = $this->getDataGenerator()->create_role();
        assign_capability('moodle/site:maintenanceaccess', CAP_ALLOW, $roleid, \context_system::instance());
        role_assign($roleid, $user->id, \context_system::instance());
        $this->assertNotNull((new wstoken_gate())->authorize(null));
    }
}
