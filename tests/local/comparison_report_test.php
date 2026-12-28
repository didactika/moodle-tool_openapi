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

namespace tool_openapi\local;

/**
 * Tests for the comparison report.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\tool_openapi\local\comparison_report::class)]
final class comparison_report_test extends \advanced_testcase {
    /**
     * The exit code follows what the caller fails on.
     */
    public function test_exit_code(): void {
        $harmless = [new document_change('/a', 'GET', 'operation', 'operation-added', '', false)];
        $breaking = [new document_change('/a', 'GET', 'operation', 'operation-removed', '', true)];

        $this->assertSame(0, comparison_report::exit_code($harmless, 'breaking'));
        $this->assertSame(1, comparison_report::exit_code($harmless, 'any'));
        $this->assertSame(1, comparison_report::exit_code($breaking, 'breaking'));
        $this->assertSame(0, comparison_report::exit_code($breaking, 'none'));
        $this->assertSame(0, comparison_report::exit_code([], 'any'));
    }

    /**
     * Every format carries the change and the totals.
     */
    public function test_formats(): void {
        $changes = [new document_change('/a', 'POST', 'request', 'type-changed', 'body.x', true, 'a|b -> a')];

        $text = comparison_report::render($changes, 'text');
        $this->assertSame("BREAKING POST /a request type-changed body.x (a|b -> a)\n1 changes, 1 breaking.\n", $text);

        $json = json_decode(comparison_report::render($changes, 'json'), true);
        $this->assertSame(['total' => 1, 'breaking' => 1], $json['summary']);
        $this->assertSame('body.x', $json['changes'][0]['subject']);

        $this->assertStringContainsString('a\|b -> a', comparison_report::render($changes, 'markdown'));
    }
}
