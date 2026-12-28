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
 * Writes the changes of a comparison and decides its exit code.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class comparison_report {
    /** @var string[] The formats of cli/compare.php. */
    public const FORMATS = ['text', 'json', 'markdown'];

    /** @var string[] What can make cli/compare.php exit with 1. */
    public const FAIL_ON = ['breaking', 'any', 'none'];

    /**
     * The report in one of self::FORMATS.
     *
     * @param document_change[] $changes
     * @param string $format
     * @return string
     */
    public static function render(array $changes, string $format): string {
        return match ($format) {
            'json' => self::json($changes),
            'markdown' => self::markdown($changes),
            default => self::text($changes),
        };
    }

    /**
     * 1 when the changes include what the caller fails on, 0 otherwise.
     *
     * @param document_change[] $changes
     * @param string $failon One of self::FAIL_ON.
     * @return int
     */
    public static function exit_code(array $changes, string $failon): int {
        $failed = match ($failon) {
            'any' => $changes !== [],
            'none' => false,
            default => self::breaking($changes) > 0,
        };

        return (int) $failed;
    }

    /**
     * How many changes break existing clients.
     *
     * @param document_change[] $changes
     * @return int
     */
    private static function breaking(array $changes): int {
        return count(array_filter($changes, static fn (document_change $change): bool => $change->breaking));
    }

    /**
     * The closing line of the text and markdown reports.
     *
     * @param document_change[] $changes
     * @return string
     */
    private static function summary(array $changes): string {
        return count($changes) . ' changes, ' . self::breaking($changes) . ' breaking.';
    }

    /**
     * One line per change.
     *
     * @param document_change[] $changes
     * @return string
     */
    private static function text(array $changes): string {
        $lines = array_map(static fn (document_change $change): string => implode(' ', array_filter([
            $change->breaking ? 'BREAKING' : 'ok      ',
            "{$change->method} {$change->path}",
            $change->direction === 'operation' ? '' : $change->direction,
            $change->change,
            $change->subject,
            $change->detail === '' ? '' : "({$change->detail})",
        ], static fn (string $part): bool => $part !== '')), $changes);
        $lines[] = self::summary($changes);

        return implode("\n", $lines) . "\n";
    }

    /**
     * The changes and their totals as JSON.
     *
     * @param document_change[] $changes
     * @return string
     */
    private static function json(array $changes): string {
        return json_encode([
            'summary' => ['total' => count($changes), 'breaking' => self::breaking($changes)],
            'changes' => array_map(get_object_vars(...), $changes),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n";
    }

    /**
     * A table of changes.
     *
     * @param document_change[] $changes
     * @return string
     */
    private static function markdown(array $changes): string {
        $out = self::summary($changes) . "\n";
        if ($changes === []) {
            return $out;
        }

        $out .= "\n| Breaking | Operation | Direction | Change | Subject | Detail |\n"
            . "| --- | --- | --- | --- | --- | --- |\n";
        foreach ($changes as $change) {
            $cells = [
                $change->breaking ? 'yes' : 'no',
                "`{$change->method} {$change->path}`",
                $change->direction,
                $change->change,
                $change->subject === '' ? '' : "`{$change->subject}`",
                $change->detail,
            ];
            $out .= '| ' . implode(' | ', array_map(static fn (string $cell): string => str_replace('|', '\|', $cell), $cells))
                . " |\n";
        }

        return $out;
    }
}
