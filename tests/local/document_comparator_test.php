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
 * Tests for the comparison of two documents.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\tool_openapi\local\document_comparator::class)]
final class document_comparator_test extends \advanced_testcase {
    /**
     * A document with one operation taking a form body and answering one object.
     *
     * @param array $request Request body schema.
     * @param array $response Success schema.
     * @return array
     */
    private static function document(array $request, array $response): array {
        return [
            'openapi' => '3.1.0',
            'paths' => ['/f' => ['post' => [
                'requestBody' => ['content' => ['application/x-www-form-urlencoded' => ['schema' => $request]]],
                'responses' => ['200' => ['content' => ['application/json' => ['schema' => [
                    'anyOf' => [$response, ['$ref' => '#/components/schemas/WebserviceError']],
                ]]]]],
            ]]],
            'components' => ['schemas' => ['WebserviceError' => ['type' => 'object', 'required' => ['exception'],
                'properties' => ['exception' => ['type' => 'string']]]]],
        ];
    }

    /**
     * An object schema.
     *
     * @param array $properties
     * @param string[] $required
     * @return array
     */
    private static function object(array $properties, array $required = []): array {
        return ['type' => 'object', 'properties' => $properties, 'required' => $required];
    }

    /**
     * The changes as "direction change subject breaking" lines.
     *
     * @param array $from
     * @param array $to
     * @return string[]
     */
    private static function lines(array $from, array $to): array {
        return array_map(
            static fn (document_change $c): string => "{$c->direction} {$c->change} {$c->subject} " . (int) $c->breaking,
            document_comparator::compare($from, $to)
        );
    }

    /**
     * Equal documents have no changes.
     */
    public function test_no_changes(): void {
        $document = self::document(self::object(['a' => ['type' => 'integer']]), self::object([]));

        $this->assertSame([], self::lines($document, $document));
    }

    /**
     * Operations that disappear break; new ones do not.
     */
    public function test_operations(): void {
        $from = ['openapi' => '3.1.0', 'paths' => ['/a' => ['get' => []], '/b' => ['post' => []]]];
        $to = ['openapi' => '3.1.0', 'paths' => ['/b' => ['post' => []], '/c' => ['post' => []]]];

        $changes = document_comparator::compare($from, $to);

        $this->assertSame(['/a', '/c'], array_column($changes, 'path'));
        $this->assertSame(['operation-removed', 'operation-added'], array_column($changes, 'change'));
        $this->assertSame([true, false], array_column($changes, 'breaking'));
    }

    /**
     * What the server starts demanding or stops accepting breaks; what it newly accepts does not.
     */
    public function test_request_direction(): void {
        $from = self::document(self::object([
            'gone' => ['type' => 'string'],
            'later' => ['type' => 'string'],
            'narrowed' => ['type' => ['string', 'null']],
            'widened' => ['type' => 'integer'],
            'mode' => ['type' => 'string', 'enum' => ['a', 'b']],
            'list' => ['type' => 'array', 'items' => self::object(['x' => ['type' => 'string']])],
        ]), self::object([]));
        $item = ['x' => ['type' => 'string'], 'y' => ['type' => 'string']];
        $to = self::document(self::object([
            'later' => ['type' => 'string'],
            'narrowed' => ['type' => 'string'],
            'widened' => ['type' => 'number'],
            'mode' => ['type' => 'string', 'enum' => ['a', 'c']],
            'list' => ['type' => 'array', 'items' => self::object($item, ['y'])],
            'need' => ['type' => 'string'],
            'extra' => ['type' => 'string'],
        ], ['later', 'need']), self::object([]));

        $this->assertSame([
            'request parameter-removed body.gone 1',
            'request parameter-added-required body.later 1',
            'request parameter-added-required body.list[].y 1',
            'request enum-values-lost body.mode 1',
            'request type-changed body.narrowed 1',
            'request parameter-added-required body.need 1',
            'request type-changed body.widened 0',
        ], self::lines($from, $to));
    }

    /**
     * What a client may newly receive breaks; a narrower answer does not.
     */
    public function test_response_direction(): void {
        $from = self::document(self::object([]), self::object([
            'gone' => ['type' => 'string'],
            'optional' => ['type' => 'string'],
            'nullable' => ['type' => 'string'],
            'narrowed' => ['type' => ['string', 'null']],
            'state' => ['type' => 'string', 'enum' => ['a', 'b']],
        ], ['gone', 'optional']));
        $to = self::document(self::object([]), self::object([
            'optional' => ['type' => 'string'],
            'nullable' => ['type' => ['string', 'null']],
            'narrowed' => ['type' => 'string'],
            'state' => ['type' => 'string', 'enum' => ['a']],
        ]));

        $this->assertSame([
            'response response-key-removed 200.gone 1',
            'response type-changed 200.narrowed 0',
            'response type-changed 200.nullable 1',
            'response response-key-removed 200.optional 1',
            'response enum-values-lost 200.state 0',
        ], self::lines($from, $to));
    }

    /**
     * New values of a response, or losing its list of values, break; in a request they do not.
     */
    public function test_widened_enums(): void {
        $schema = self::object([
            'more' => ['type' => 'string', 'enum' => ['a']],
            'open' => ['type' => 'string', 'enum' => ['a']],
        ]);
        $wider = self::object([
            'more' => ['type' => 'string', 'enum' => ['a', 'b']],
            'open' => ['type' => 'string'],
        ]);

        $this->assertSame([
            'response enum-values-added 200.more 1',
            'response enum-values-added 200.open 1',
        ], self::lines(self::document($schema, $schema), self::document($wider, $wider)));
    }

    /**
     * A request body that becomes required breaks; one that stops being required does not.
     */
    public function test_request_body_becoming_required(): void {
        $optional = self::document(self::object([]), self::object([]));
        $explicit = $optional;
        $explicit['paths']['/f']['post']['requestBody']['required'] = false;
        $required = $optional;
        $required['paths']['/f']['post']['requestBody']['required'] = true;
        $bodiless = $optional;
        unset($bodiless['paths']['/f']['post']['requestBody']);

        foreach ([$optional, $explicit, $bodiless] as $from) {
            $this->assertSame(['request parameter-added-required body 1'], self::lines($from, $required));
        }
        $this->assertSame([], self::lines($required, $optional));
        $this->assertSame([], self::lines($required, $required));
    }

    /**
     * Query parameters and the schemas behind references are compared, and recursion ends.
     */
    public function test_references_and_recursion(): void {
        $node = ['$ref' => '#/components/schemas/node'];
        $document = static fn (string $type): array => [
            'openapi' => '3.1.0',
            'paths' => ['/r' => ['get' => [
                'parameters' => [['$ref' => '#/components/parameters/q']],
                'responses' => [200 => ['content' => ['application/json' => ['schema' => $node]]]],
            ]]],
            'components' => [
                'parameters' => ['q' => ['name' => 'q', 'in' => 'query', 'schema' => ['type' => $type]]],
                'schemas' => ['node' => ['type' => 'object', 'properties' => [
                    'id' => ['type' => $type],
                    'child' => $node,
                ]]],
            ],
        ];

        $this->assertSame(
            ['request type-changed query:q 1', 'response type-changed 200.id 1'],
            self::lines($document('integer'), $document('string'))
        );
    }

    /**
     * The 3.0 spelling of a nullable type is read as the 3.1 one.
     */
    public function test_nullable_of_30(): void {
        $from = ['openapi' => '3.0.3'] + self::document(self::object(['a' => ['type' => 'string', 'nullable' => true]]), []);
        $to = ['openapi' => '3.0.3'] + self::document(self::object(['a' => ['type' => 'string']]), []);

        $this->assertSame(['request type-changed body.a 1'], self::lines($from, $to));
    }

    /**
     * Documents of different versions, and references that lead nowhere, are refused.
     */
    public function test_bad_input(): void {
        $document = self::document(['$ref' => '#/components/schemas/absent'], []);

        try {
            document_comparator::compare($document, $document);
            $this->fail('A missing reference was accepted.');
        } catch (\moodle_exception $e) {
            $this->assertSame('comparisonreference', $e->errorcode);
        }

        $this->expectException(\moodle_exception::class);
        document_comparator::compare(['openapi' => '3.0.3'] + $document, $document);
    }

    /**
     * Only an OpenAPI document in JSON is loaded.
     */
    public function test_load(): void {
        $file = make_request_directory() . '/document.json';
        file_put_contents($file, '{"openapi": "3.1.0", "paths": {}}');
        $this->assertSame('3.1.0', document_comparator::load($file)['openapi']);

        file_put_contents($file, "openapi: 3.1.0\n");
        $this->expectException(\moodle_exception::class);
        document_comparator::load($file);
    }
}
