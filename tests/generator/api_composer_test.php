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
 * Tests for the combination of classic and router documents.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\tool_openapi\generator\api_composer::class)]
final class api_composer_test extends \advanced_testcase {
    /**
     * A small classic document.
     *
     * @return array
     */
    private static function classic(): array {
        $operation = ['operationId' => 'core_user_get_user_preferences', 'tags' => ['core_user']];

        return [
            'openapi' => '3.1.0',
            'info' => ['title' => 'Site web services', 'version' => '5.3', 'description' => 'x'],
            'servers' => [['url' => 'https://example.com']],
            'security' => [['wstoken' => []]],
            'tags' => [['name' => 'core_user']],
            'paths' => ['/core_user_get_user_preferences' => ['post' => $operation]],
            'components' => [
                'schemas' => ['Warning' => ['type' => 'object']],
                'securitySchemes' => ['wstoken' => ['type' => 'apiKey', 'in' => 'query', 'name' => 'wstoken']],
            ],
        ];
    }

    /**
     * A small router document whose schema and scheme names clash with the classic ones.
     *
     * @return array
     */
    private static function core(): array {
        $schema = ['$ref' => '#/components/schemas/Warning'];

        return [
            'openapi' => '3.1.0',
            'servers' => [['url' => 'https://example.com/r.php/api/rest/v2']],
            'security' => [['wstoken' => []]],
            'paths' => [
                '/user/{user}/preferences' => ['get' => [
                    'tags' => ['core_user'],
                    'responses' => [200 => ['content' => ['application/json' => ['schema' => $schema]]]],
                ]],
                '/core/open' => ['get' => ['tags' => ['core'], 'security' => [], 'responses' => []]],
            ],
            'components' => [
                'schemas' => ['Warning' => ['type' => 'string']],
                'examples' => new \stdClass(),
                'securitySchemes' => ['wstoken' => ['type' => 'http', 'scheme' => 'bearer']],
            ],
        ];
    }

    /**
     * The default value leaves the document exactly as it was.
     */
    public function test_classic_is_untouched(): void {
        $this->assertSame(self::classic(), api_composer::compose(self::classic(), 'classic', self::core()));
    }

    /**
     * Core's paths keep their own server and security next to the classic ones.
     */
    public function test_combined_paths_keep_their_server_and_security(): void {
        $document = api_composer::compose(self::classic(), 'all', self::core());

        $preferences = $document['paths']['/user/{user}/preferences'];
        $this->assertSame('https://example.com/r.php/api/rest/v2', $preferences['servers'][0]['url']);
        $this->assertSame([['wstoken_moodleapi' => []]], $preferences['get']['security']);
        $this->assertSame([], $document['paths']['/core/open']['get']['security']);
        $this->assertArrayNotHasKey('servers', $document['paths']['/core_user_get_user_preferences']);
        $this->assertSame('https://example.com', $document['servers'][0]['url']);
        $this->assertSame(['core', 'core_user'], array_column($document['tags'], 'name'));
    }

    /**
     * A clashing component is renamed, and every reference follows.
     */
    public function test_clashing_components_are_renamed(): void {
        $document = api_composer::compose(self::classic(), 'all', self::core());

        $this->assertSame(['type' => 'object'], $document['components']['schemas']['Warning']);
        $this->assertSame(['type' => 'string'], $document['components']['schemas']['Warning_moodleapi']);
        $this->assertSame('apiKey', $document['components']['securitySchemes']['wstoken']['type']);
        $this->assertSame('http', $document['components']['securitySchemes']['wstoken_moodleapi']['type']);
        $response = $document['paths']['/user/{user}/preferences']['get']['responses'][200];
        $this->assertSame('#/components/schemas/Warning_moodleapi', $response['content']['application/json']['schema']['$ref']);
    }

    /**
     * A classic function a route replaces says so, only where the route is in the document.
     */
    public function test_replaced_functions_point_at_the_route(): void {
        $document = api_composer::compose(self::classic(), 'all', self::core());
        $replacement = $document['paths']['/core_user_get_user_preferences']['post']['x-moodle-replaced-by'];
        $this->assertSame(['GET', '/user/{user}/preferences'], [$replacement['method'], $replacement['path']]);

        $core = self::core();
        unset($core['paths']['/user/{user}/preferences']);
        $document = api_composer::compose(self::classic(), 'all', $core);
        $this->assertArrayNotHasKey('x-moodle-replaced-by', $document['paths']['/core_user_get_user_preferences']['post']);
    }

    /**
     * The router alone has its own server and security at the root, and no classic operation.
     */
    public function test_core_only(): void {
        $this->resetAfterTest();

        $document = api_composer::compose(self::classic(), 'core', self::core());

        $this->assertSame(['/user/{user}/preferences', '/core/open'], array_keys($document['paths']));
        $this->assertSame('https://example.com/r.php/api/rest/v2', $document['servers'][0]['url']);
        $this->assertSame(['schemas', 'securitySchemes'], array_keys($document['components']));
        $this->assertStringEndsWith('Moodle API', $document['info']['title']);
    }

    /**
     * Without core's document the classic one still comes out, and the gap is declared.
     */
    public function test_missing_core_is_declared(): void {
        $this->resetAfterTest();

        $all = api_composer::compose(self::classic(), 'all');
        $this->assertArrayHasKey('/core_user_get_user_preferences', $all['paths']);
        $this->assertSame(['core'], $all['x-moodle-skipped-apis']);

        $core = api_composer::compose(self::classic(), 'core');
        $this->assertSame('{}', json_encode($core['paths']));
        $this->assertSame(['core'], $core['x-moodle-skipped-apis']);
        $this->assertStringContainsString('"paths": {}', yaml_encoder::encode($core));
    }
}
