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

namespace tool_openapi;

/**
 * Who finds the pages of the plugin in the administration tree
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class settings_test extends \advanced_testcase {
    /** @var string[] Every page the plugin registers. */
    private const PAGES = [
        'tool_openapi_access',
        'tool_openapi_docs',
        'tool_openapi_viewer',
        'tool_openapi_tokens',
        'tool_openapi_ip_rules',
    ];

    /**
     * Load the library that builds the administration tree
     */
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        parent::setUpBeforeClass();
    }

    /**
     * A manager holds tool/openapi:manage but not moodle/site:config, and opens every page
     */
    public function test_manager_opens_the_pages(): void {
        $this->resetAfterTest();
        $user = $this->getDataGenerator()->create_user();
        role_assign($this->manager_role(), $user->id, \context_system::instance());
        $this->setUser($user);

        $this->assertFalse(has_capability('moodle/site:config', \context_system::instance()));
        $root = admin_get_root(true, false);
        foreach (self::PAGES as $name) {
            $page = $root->locate($name);
            $this->assertInstanceOf(\admin_externalpage::class, $page, $name);
            $this->assertTrue($page->check_access(), $name);
        }
    }

    /**
     * Without the capability the pages are not in the tree
     */
    public function test_manager_without_the_capability_finds_nothing(): void {
        $this->resetAfterTest();
        $role = $this->manager_role();
        unassign_capability('tool/openapi:manage', $role);
        $user = $this->getDataGenerator()->create_user();
        role_assign($role, $user->id, \context_system::instance());
        $this->setUser($user);

        $root = admin_get_root(true, false);
        foreach (self::PAGES as $name) {
            $this->assertNull($root->locate($name), $name);
        }
    }

    /**
     * A site administrator finds the pages under the admin tools
     */
    public function test_administrator_finds_the_pages_under_tools(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $root = admin_get_root(true, false);
        $this->assertNotNull($root->locate('tools')->locate('tool_openapi_access'));
    }

    /**
     * The id of the manager role
     *
     * @return int
     */
    private function manager_role(): int {
        global $DB;
        return (int) $DB->get_field('role', 'id', ['shortname' => 'manager'], MUST_EXIST);
    }
}
