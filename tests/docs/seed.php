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

/**
 * Example data of the documentation captures: a manager, two IP rules and two tokens, all with invented names.
 *
 * The secret of each token is random and discarded, so no token can be used. It can run again: what exists is kept.
 * The option --remove deletes the example data.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/testing/generator/lib.php');
require_once($CFG->dirroot . '/user/lib.php');

[$options] = cli_get_params(['remove' => false]);

\core\session\manager::set_user(get_admin());

$username = 'oamanager';
$rules = [
    'oa. Documentation server' => ['192.0.2.10', null, 1],
    'oa. Continuous integration' => ['198.51.100.0/24', "core_course_get_courses\ncore_user_get_users", 0],
];
$tokens = [
    'oa. Integration portal' => [null, null],
    'oa. Reporting dashboard' => ["core_course_get_courses", '203.0.113.0/24'],
];

if ($options['remove']) {
    foreach (array_keys($rules) as $description) {
        $DB->delete_records_select(
            'tool_openapi_ip_rules',
            $DB->sql_compare_text('description') . ' = ?',
            [$description]
        );
    }
    foreach (array_keys($tokens) as $name) {
        $DB->delete_records_select('tool_openapi_tokens', $DB->sql_compare_text('name') . ' = ?', [$name]);
    }
    if ($user = $DB->get_record('user', ['username' => $username, 'deleted' => 0])) {
        delete_user($user);
    }
    cli_writeln('Example data removed.');
    exit(0);
}

$password = getenv('DOCS_PASSWORD');
if (!$password) {
    cli_error('Set DOCS_PASSWORD with the password of the example account.');
}

$user = $DB->get_record('user', ['username' => $username, 'deleted' => 0]);
if (!$user) {
    $user = (new testing_data_generator())->create_user([
        'username' => $username,
        'firstname' => 'Marta',
        'lastname' => 'Olivares',
        'email' => $username . '@example.com',
        'password' => $password,
    ]);
}
update_internal_user_password($user, $password);
role_assign(
    (int) $DB->get_field('role', 'id', ['shortname' => 'manager'], MUST_EXIST),
    $user->id,
    context_system::instance()->id
);

foreach ($rules as $description => [$iprange, $allowedfunctions, $enabled]) {
    if (!$DB->record_exists_select('tool_openapi_ip_rules', $DB->sql_compare_text('description') . ' = ?', [$description])) {
        $DB->insert_record('tool_openapi_ip_rules', (object) [
            'iprange' => $iprange,
            'description' => $description,
            'allowedfunctions' => $allowedfunctions,
            'enabled' => $enabled,
            'timecreated' => time(),
        ]);
    }
}

foreach ($tokens as $name => [$allowedfunctions, $iprestriction]) {
    if (!$DB->record_exists_select('tool_openapi_tokens', $DB->sql_compare_text('name') . ' = ?', [$name])) {
        $DB->insert_record('tool_openapi_tokens', (object) [
            'name' => $name,
            'tokenhash' => hash('sha256', random_string(32)),
            'allowedfunctions' => $allowedfunctions,
            'iprestriction' => $iprestriction,
            'createdby' => $user->id,
            'timecreated' => time(),
            'lastused' => null,
        ]);
    }
}

cli_writeln('Example data ready.');
