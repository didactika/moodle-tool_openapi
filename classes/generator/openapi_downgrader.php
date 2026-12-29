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

namespace tool_openapi\generator;

/**
 * Turns a document_builder document (OpenAPI 3.1 / JSON Schema 2020-12)
 * into OpenAPI 3.0.3.
 *
 * One generator, two outputs, three rewrites in the same recursive pass:
 * - a nullable field's "type": [X, "null"] (valid in 3.1, not in 3.0)
 *   becomes 3.0's own "type": X, "nullable": true, and several types an
 *   anyOf (see downgrade_type_array());
 * - a single-value "const" (2020-12 JSON Schema, used for wsfunction's
 *   fixed-per-operation value) becomes a one-element "enum" -- the closest
 *   3.0's older JSON Schema dialect has, since it has no "const" keyword;
 * - a schema's "examples" list, which core's router uses, becomes 3.0's single
 *   "example". The "examples" maps of parameters and media types stay.
 *
 * Which nodes are schemas matters here, and cannot be assumed from their
 * shape. Inside "properties" the keys are field names chosen by whoever
 * wrote the function, and plenty of Moodle functions return a field called
 * "type" -- treating that map as a schema would read a property's own
 * definition as a type declaration and overwrite it. So "properties" is
 * descended into one child at a time, and only those children are read as
 * schemas.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class openapi_downgrader {
    /**
     * Downgrade a document_builder document to OpenAPI 3.0.3.
     *
     * @param array $document A document as returned by document_builder::build().
     * @return array
     */
    public static function to_3_0(array $document): array {
        $document['openapi'] = '3.0.3';
        $document['paths'] = self::downgrade_tree($document['paths']);
        $document['components'] = self::downgrade_tree($document['components']);

        return $document;
    }

    /**
     * Rewrite this node's [type, "null"] pair and/or "const" if present,
     * then recurse.
     *
     * @param mixed $node
     * @return mixed
     */
    private static function downgrade_tree(mixed $node): mixed {
        if (!is_array($node)) {
            return $node;
        }

        // 3.0 has no 'null' type: a null-only schema (a function with no
        // return value answers the literal null) becomes the one value it
        // can hold. 3.0 also forbids nullable without a type, hence the
        // placeholder object type, which enum [null] narrows to null alone.
        if (($node['type'] ?? null) === 'null') {
            $node['type'] = 'object';
            $node['nullable'] = true;
            $node['enum'] = [null];
        }
        if (isset($node['type']) && is_array($node['type'])) {
            $node = self::downgrade_type_array($node);
        }

        if (array_key_exists('const', $node)) {
            $node['enum'] = [$node['const']];
            unset($node['const']);
        }

        if (is_array($node['examples'] ?? null) && $node['examples'] !== [] && array_is_list($node['examples'])) {
            $node['example'] = $node['examples'][0];
            unset($node['examples']);
        }

        foreach ($node as $key => $value) {
            if ($key === 'example') {
                continue;
            }
            if ($key === 'properties' && is_array($value)) {
                $node[$key] = self::downgrade_properties($value);
                continue;
            }

            $node[$key] = self::downgrade_tree($value);
        }

        return $node;
    }

    /**
     * Rewrite a 3.1 type array. One real type plus "null" becomes that type
     * with nullable: true. Several real types (PARAM_RAW in a response, or a
     * structure that may come back as an empty list) have no 3.0 spelling as
     * a type, so they become an anyOf of single types, each nullable when
     * null was one of them: 3.0 ignores nullable on a schema without a type.
     * The array branch carries an empty items schema, which 3.0 requires.
     *
     * @param array $node A schema whose "type" is an array.
     * @return array
     */
    private static function downgrade_type_array(array $node): array {
        $nullable = in_array('null', $node['type'], true) ? ['nullable' => true] : [];
        $realtypes = array_values(array_diff($node['type'], ['null']));

        if (count($realtypes) === 1) {
            $node['type'] = $realtypes[0];
            return $node + $nullable;
        }

        unset($node['type']);
        $node['anyOf'] = array_map(
            fn(string $type): array => ['type' => $type] + ($type === 'array' ? ['items' => new \stdClass()] : []) + $nullable,
            $realtypes
        );
        return $node;
    }

    /**
     * Recurse into a "properties" map without reading the map itself as a
     * schema -- see the class docblock.
     *
     * @param array $properties Field name => schema.
     * @return array
     */
    private static function downgrade_properties(array $properties): array {
        foreach ($properties as $name => $schema) {
            $properties[$name] = self::downgrade_tree($schema);
        }

        return $properties;
    }
}
