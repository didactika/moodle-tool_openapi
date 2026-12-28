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
 * Tests for who may read core's routes.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\tool_openapi\access\api_access::class)]
final class api_access_test extends \advanced_testcase {
    /**
     * The classic API is never refused here, whatever the scope or service.
     */
    public function test_classic_is_always_allowed(): void {
        $this->assertNull(api_access::refusal('classic', scope::limited_to([]), 'svc'));
    }

    /**
     * Only the whole catalog opens core's routes.
     */
    public function test_narrowed_scope_is_refused(): void {
        foreach (['core', 'all'] as $api) {
            $this->assertNull(api_access::refusal($api, scope::full_catalog(), null));
            $this->assertSame([403, 'api_not_allowed'], api_access::refusal($api, scope::limited_to(['a']), null));
            $this->assertSame([403, 'api_not_allowed'], api_access::refusal($api, scope::limited_to(['a']), 'svc'));
            $this->assertSame([400, 'service_not_allowed_with_api'], api_access::refusal($api, scope::full_catalog(), 'svc'));
        }
    }
}
