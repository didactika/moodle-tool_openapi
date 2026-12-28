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
 * Turns each of the 4 access gates on or off.
 *
 * The plugin's landing page: this is what "OpenAPI documentation" in Admin
 * tools opens. Each row carries a real Moodle switch (core/toggle) and, for
 * the methods that have something of their own to configure, a cog linking
 * to it -- tokens and IP rules are reached from here rather than from tabs
 * of their own.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('tool_openapi_access');

$PAGE->requires->js_call_amd('tool_openapi/gate_toggle', 'init');

$renderable = new \tool_openapi\output\access_control\page();

echo $OUTPUT->header();
echo $OUTPUT->render(\tool_openapi\local\settings_nav::tabtree(\tool_openapi\local\settings_nav::TAB_ACCESS));
echo $OUTPUT->render_from_template('tool_openapi/access_control/index', $renderable->export_for_template($OUTPUT));
echo $OUTPUT->footer();
