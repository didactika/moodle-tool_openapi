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
     * Cleans up the simulated request param after each test.
     */
    protected function tearDown(): void {
        unset($_GET['wstoken']);
        parent::tearDown();
    }

    /**
     * Creates an external_services row wired to one function.
     *
     * @param int $enabled
     * @param array $fields Further columns of external_services.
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
     * @param array $fields Further columns of external_tokens.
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
     * Sends a token of the given user for a service, and says whether the gate accepts it.
     *
     * @param int $userid
     * @param array $service Further columns of external_services.
     * @param array $token Further columns of external_tokens.
     * @return bool
     */
    private function accepts(int $userid, array $service = [], array $token = []): bool {
        $serviceid = $this->create_service(1, $service);
        $this->create_token($serviceid, 'checkedtoken123', null, $token + ['userid' => $userid]);
        $_GET['wstoken'] = 'checkedtoken123';

        return (new wstoken_gate())->authorize(null) !== null;
    }

    /**
     * Puts the user on the allowed users list of the service of the last token.
     *
     * @param int $userid
     * @param array $fields validuntil and iprestriction.
     */
    private function allow_user(int $userid, array $fields = []): void {
        global $DB;

        $DB->insert_record('external_services_users', (object) ($fields + [
            'externalserviceid' => $DB->get_field('external_tokens', 'externalserviceid', ['token' => 'checkedtoken123']),
            'userid' => $userid,
            'timecreated' => time(),
        ]));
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
        $serviceid = $this->create_service();
        $this->create_token($serviceid, 'validtoken123');
        $_GET['wstoken'] = 'validtoken123';

        $scope = (new wstoken_gate())->authorize(null);

        $this->assertNotNull($scope);
        $this->assertSame(['core_course_get_courses'], $scope->allowed_functions());
    }

    /**
     * An expired token does not authorize.
     */
    public function test_expired_token_does_not_authorize(): void {
        $this->resetAfterTest();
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
        $serviceid = $this->create_service(0);
        $this->create_token($serviceid, 'validtoken123');
        $_GET['wstoken'] = 'validtoken123';

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A token restricted to addresses is only accepted from them.
     */
    public function test_ip_restriction_of_the_token(): void {
        $this->resetAfterTest();
        $_SERVER['REMOTE_ADDR'] = '192.0.2.10';
        $userid = (int) $this->getDataGenerator()->create_user()->id;

        $this->assertTrue($this->accepts($userid, [], ['iprestriction' => '192.0.2.0/24']));

        $_SERVER['REMOTE_ADDR'] = '198.51.100.7';
        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A token bound to a session that is gone does not authorize, and is not deleted nor logged.
     */
    public function test_token_of_a_missing_session_does_not_authorize(): void {
        global $DB;

        $this->resetAfterTest();
        $userid = (int) $this->getDataGenerator()->create_user()->id;
        $sink = $this->redirectEvents();

        $this->assertFalse($this->accepts($userid, [], ['sid' => 'nosuchsession']));

        $this->assertTrue($DB->record_exists('external_tokens', ['token' => 'checkedtoken123']));
        $this->assertSame([], $sink->get_events());
        $sink->close();
    }

    /**
     * The token of a user whose account core refuses does not authorize.
     */
    public function test_refused_account_does_not_authorize(): void {
        global $DB;

        $this->resetAfterTest();
        $userid = (int) $this->getDataGenerator()->create_user()->id;
        $this->assertTrue($this->accepts($userid));

        foreach (['deleted' => 1, 'confirmed' => 0, 'suspended' => 1, 'auth' => 'nologin'] as $field => $value) {
            $original = $DB->get_field('user', $field, ['id' => $userid]);
            $DB->set_field('user', $field, $value, ['id' => $userid]);

            $this->assertNull((new wstoken_gate())->authorize(null), $field);

            $DB->set_field('user', $field, $original, ['id' => $userid]);
        }

        $DB->delete_records('user', ['id' => $userid]);
        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * The token of a user whose password has expired does not authorize.
     */
    public function test_expired_password_does_not_authorize(): void {
        $this->resetAfterTest();
        $userid = (int) $this->getDataGenerator()->create_user()->id;
        set_config('expiration', 1, 'auth_manual');
        set_config('expirationtime', 30, 'auth_manual');
        $this->assertTrue($this->accepts($userid));

        set_user_preference('auth_manual_passwordupdatetime', time() - 60 * DAYSECS, $userid);

        $this->assertNull((new wstoken_gate())->authorize(null));
    }

    /**
     * In maintenance mode only a user with maintenance access is accepted.
     */
    public function test_maintenance_mode(): void {
        $this->resetAfterTest();
        $userid = (int) $this->getDataGenerator()->create_user()->id;
        set_config('maintenance_enabled', 1);

        $this->assertFalse($this->accepts($userid));

        unset($_GET['wstoken']);
        $this->create_token($this->create_service(1, ['name' => 'svc2', 'shortname' => 'svc2']), 'admintoken123');
        $_GET['wstoken'] = 'admintoken123';
        $this->assertNotNull((new wstoken_gate())->authorize(null));
    }

    /**
     * The capability a service requires is asked of the token's user.
     */
    public function test_required_capability_of_the_service(): void {
        $this->resetAfterTest();
        $userid = (int) $this->getDataGenerator()->create_user()->id;

        $this->assertFalse($this->accepts($userid, ['requiredcapability' => 'moodle/site:config']));

        set_config('siteadmins', get_config('core', 'siteadmins') . ',' . $userid);
        $this->assertNotNull((new wstoken_gate())->authorize(null));
    }

    /**
     * A restricted service only accepts a listed user.
     */
    public function test_restricted_service_needs_the_user_on_its_list(): void {
        $this->resetAfterTest();
        $userid = (int) $this->getDataGenerator()->create_user()->id;

        $this->assertFalse($this->accepts($userid, ['restrictedusers' => 1]));

        $this->allow_user($userid);
        $this->assertNotNull((new wstoken_gate())->authorize(null));
    }

    /**
     * The expiry date and the address restriction of a listed user are respected.
     */
    public function test_restricted_service_conditions_of_the_listed_user(): void {
        global $DB;

        $this->resetAfterTest();
        $_SERVER['REMOTE_ADDR'] = '192.0.2.10';
        $userid = (int) $this->getDataGenerator()->create_user()->id;
        $this->assertFalse($this->accepts($userid, ['restrictedusers' => 1]));
        $this->allow_user($userid, ['validuntil' => time() + HOURSECS, 'iprestriction' => '192.0.2.0/24']);
        $this->assertNotNull((new wstoken_gate())->authorize(null));

        $DB->set_field('external_services_users', 'validuntil', time() - HOURSECS, ['userid' => $userid]);
        $this->assertNull((new wstoken_gate())->authorize(null));

        $DB->set_field('external_services_users', 'validuntil', 0, ['userid' => $userid]);
        $_SERVER['REMOTE_ADDR'] = '198.51.100.7';
        $this->assertNull((new wstoken_gate())->authorize(null));
    }
}
