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
 * One difference between two documents, seen from a client built against the first one.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class document_change {
    /**
     * Constructor.
     *
     * @param string $path The documented path.
     * @param string $method Upper case HTTP method.
     * @param string $direction request or response; operation when the operation itself changed.
     * @param string $change The kind of change.
     * @param string $subject What changed: a parameter or response key, empty for the operation.
     * @param bool $breaking Whether an existing client can stop working.
     * @param string $detail Old and new values, when the kind has them.
     */
    public function __construct(
        /** @var string The documented path. */
        public readonly string $path,
        /** @var string Upper case HTTP method. */
        public readonly string $method,
        /** @var string request, response or operation. */
        public readonly string $direction,
        /** @var string The kind of change. */
        public readonly string $change,
        /** @var string What changed. */
        public readonly string $subject,
        /** @var bool Whether an existing client can stop working. */
        public readonly bool $breaking,
        /** @var string Old and new values. */
        public readonly string $detail = '',
    ) {
    }
}
