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
 * Whether an authorized caller may have the API it asked for.
 *
 * Core's routes belong to no external service, so only a caller whose scope is the whole catalog
 * gets them. A narrowed scope is refused with 403, being a matter of what the credential allows;
 * a ?service= from an unrestricted caller is refused with 400, being two parameters that cannot
 * be combined. Refusing is preferred to answering with less than was asked for.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class api_access {
    /**
     * The refusal for a request, if any.
     *
     * @param string $api One of generator\api_composer::APIS.
     * @param scope $scope The caller's scope.
     * @param string|null $service The ?service= parameter.
     * @return array|null HTTP status and error code, or null when the request is allowed.
     */
    public static function refusal(string $api, scope $scope, ?string $service): ?array {
        if ($api === 'classic') {
            return null;
        }
        if (!$scope->is_unrestricted()) {
            return [403, 'api_not_allowed'];
        }

        return $service === null ? null : [400, 'service_not_allowed_with_api'];
    }
}
