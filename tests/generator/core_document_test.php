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
 * Tests for the router document taken from core.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\tool_openapi\generator\core_document::class)]
final class core_document_test extends \advanced_testcase {
    /**
     * Core's own routes come out, with the server core declares for them.
     */
    public function test_builds_core_routes(): void {
        $this->resetAfterTest();

        $document = core_document::build();

        $this->assertArrayHasKey('/user/{user}/preferences', $document['paths']);
        $this->assertSame(
            \core\url::routed_path(\core\router\route_loader_interface::ROUTE_GROUP_API)->out(false),
            $document['servers'][0]['url']
        );
    }

    /**
     * A builder that throws, or answers something else, gives no document.
     */
    public function test_failure_gives_null(): void {
        $this->assertNull(core_document::build(static fn () => throw new \coding_exception('broken')));
        $this->assertNull(core_document::build(static fn (): string => 'not json'));
        $this->assertNull(core_document::build(static fn (): string => '{"openapi": "3.1.0"}'));
    }

    /**
     * A type JSON Schema does not know becomes object, in schemas only.
     */
    public function test_repairs_unknown_types(): void {
        $source = static fn (): string => json_encode([
            'servers' => [],
            'paths' => ['/a' => ['get' => ['responses' => ['200' => ['content' => ['application/json' => ['schema' => [
                'type' => 'object',
                'properties' => ['type' => ['type' => 'string']],
                'additionalProperties' => ['type' => 'core_question\\question_category'],
            ]]]]]]]],
            'components' => [
                'schemas' => ['b' => ['type' => 'Some\\Type', 'examples' => [['type' => '->']]]],
                'securitySchemes' => ['k' => ['type' => 'apiKey']],
            ],
        ]);

        $document = core_document::build($source);

        $schema = $document['paths']['/a']['get']['responses'][200]['content']['application/json']['schema'];
        $this->assertSame('object', $schema['additionalProperties']['type']);
        $this->assertSame('string', $schema['properties']['type']['type']);
        $this->assertSame('object', $document['components']['schemas']['b']['type']);
        $this->assertSame('->', $document['components']['schemas']['b']['examples'][0]['type']);
        $this->assertSame('apiKey', $document['components']['securitySchemes']['k']['type']);
    }

    /**
     * Empty objects stay objects, and OAuth2 URLs do not depend on the running script.
     */
    public function test_keeps_empty_objects_and_normalises_oauth_urls(): void {
        $flow = ['authorizationUrl' => 'http://elsewhere/vendor/bin/phpunit/oauth2/authorize'];
        $source = static fn (): string => json_encode([
            'paths' => new \stdClass(),
            'servers' => [],
            'components' => [
                'examples' => new \stdClass(),
                'securitySchemes' => ['oauth2' => ['flows' => ['authorizationCode' => $flow]]],
            ],
        ]);

        $document = core_document::build($source);

        $this->assertInstanceOf(\stdClass::class, $document['paths']);
        $this->assertInstanceOf(\stdClass::class, $document['components']['examples']);
        $this->assertSame(
            \core\url::routed_path('/oauth2/authorize')->out(false),
            $document['components']['securitySchemes']['oauth2']['flows']['authorizationCode']['authorizationUrl']
        );
    }
}
