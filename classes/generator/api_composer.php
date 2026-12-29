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
 * Puts the routes of core's router next to, or instead of, the classic web service functions.
 *
 * Classic documents are returned untouched. In a combined document every core path declares its
 * own server, because core's routes hang from another base than the classic endpoint, and every
 * core operation declares the security core gives it, because the root one is the classic token.
 * A core component whose name is taken by a different classic one is renamed, references and
 * security requirements included.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class api_composer {
    /** @var string[] The values of the api parameter. */
    public const APIS = ['classic', 'core', 'all'];

    /** @var string Appended to a core component whose name is already taken. */
    private const RENAME_SUFFIX = '_moodleapi';

    /**
     * Classic functions that core's own JavaScript replaced with a router route
     * (user/amd/src/repository.js), with what the route does not cover.
     */
    private const REPLACEMENTS = [
        'core_user_get_user_preferences' => [
            'method' => 'get',
            'path' => '/user/{user}/preferences',
            'limitation' => 'The route only reaches the preferences of the user making the request.',
        ],
        'core_user_set_user_preferences' => [
            'method' => 'post',
            'path' => '/user/{user}/preferences',
            'limitation' => 'The route only reaches the preferences of the user making the request.',
        ],
    ];

    /**
     * The document for one value of the api parameter.
     *
     * @param array $classic The classic document, already in the requested protocol.
     * @param string $api One of self::APIS.
     * @param array|null $core Core's document from core_document::build(), null when unavailable.
     * @return array
     */
    public static function compose(array $classic, string $api, ?array $core = null): array {
        if ($api === 'classic') {
            return $classic;
        }

        return $api === 'core' ? self::core_only($classic, $core) : self::combined($classic, $core);
    }

    /**
     * Core's routes alone, under this plugin's info block.
     *
     * @param array $classic Source of the OpenAPI version and the Moodle release.
     * @param array|null $core
     * @return array
     */
    private static function core_only(array $classic, ?array $core): array {
        $info = [
            'title' => document_builder::site_name() . ' Moodle API',
            'version' => $classic['info']['version'],
            'description' => 'Generated from the routes of this site\'s router by tool_openapi.',
        ];

        if ($core === null) {
            return [
                'openapi' => $classic['openapi'],
                'info' => $info,
                'servers' => $classic['servers'],
                'security' => [],
                'tags' => [],
                'paths' => new \stdClass(),
                'components' => new \stdClass(),
                'x-moodle-skipped-apis' => ['core'],
            ];
        }

        return [
            'openapi' => $classic['openapi'],
            'info' => $info,
            'servers' => $core['servers'],
            'security' => $core['security'] ?? [],
            'tags' => self::tags([], $core['paths']),
            'paths' => $core['paths'],
            'components' => array_filter($core['components'] ?? [], is_array(...)) ?: new \stdClass(),
        ];
    }

    /**
     * The classic document with core's routes merged in.
     *
     * @param array $document
     * @param array|null $core
     * @return array
     */
    private static function combined(array $document, ?array $core): array {
        $document['info']['title'] .= ' and Moodle API';
        $document['info']['description'] = 'Generated from this site\'s external_functions catalog '
            . 'and the routes of its router by tool_openapi.';

        if ($core === null) {
            $document['x-moodle-skipped-apis'] = ['core'];
            return $document;
        }

        $renames = [];
        $schemerenames = [];
        foreach ($core['components'] ?? [] as $section => $components) {
            if (!is_array($components)) {
                continue;
            }
            foreach ($components as $name => $definition) {
                $newname = self::free_name($document['components'][$section] ?? [], $name, $definition);
                if ($newname === $name) {
                    continue;
                }
                $renames["#/components/{$section}/{$name}"] = "#/components/{$section}/{$newname}";
                if ($section === 'securitySchemes') {
                    $schemerenames[$name] = $newname;
                }
            }
        }

        foreach ($core['components'] ?? [] as $section => $components) {
            if (!is_array($components)) {
                continue;
            }
            foreach ($components as $name => $definition) {
                $newname = basename($renames["#/components/{$section}/{$name}"] ?? $name);
                $document['components'][$section][$newname] = self::rename_references($definition, $renames);
            }
        }

        $skipped = [];
        foreach ($core['paths'] as $path => $item) {
            if (isset($document['paths'][$path])) {
                $skipped[] = $path;
                continue;
            }
            foreach ($item as $method => $operation) {
                $security = $operation['security'] ?? $core['security'] ?? [];
                $operation['security'] = array_map(
                    static fn (mixed $requirement): mixed => self::rename_requirement($requirement, $schemerenames),
                    $security
                );
                $item[$method] = self::rename_references($operation, $renames);
            }
            $document['paths'][$path] = ['servers' => $core['servers']] + $item;
        }
        if ($skipped !== []) {
            $document['x-moodle-skipped-routes'] = $skipped;
        }

        $document['tags'] = self::tags($document['tags'] ?? [], $core['paths']);

        foreach (self::REPLACEMENTS as $function => $replacement) {
            if (
                isset($document['paths']["/{$function}"]['post'])
                && isset($core['paths'][$replacement['path']][$replacement['method']])
            ) {
                $document['paths']["/{$function}"]['post']['x-moodle-replaced-by'] = [
                    'method' => strtoupper($replacement['method']),
                ] + $replacement;
            }
        }

        return $document;
    }

    /**
     * The name a core component can take next to the classic ones of the same section.
     *
     * @param array $taken Components already in the section, by name.
     * @param string $name
     * @param mixed $definition
     * @return string The same name when free or when both definitions are equal.
     */
    private static function free_name(array $taken, string $name, mixed $definition): string {
        if (!array_key_exists($name, $taken) || $taken[$name] == $definition) {
            return $name;
        }

        $candidate = $name . self::RENAME_SUFFIX;
        for ($i = 2; array_key_exists($candidate, $taken); $i++) {
            $candidate = $name . self::RENAME_SUFFIX . $i;
        }

        return $candidate;
    }

    /**
     * Point every $ref in a node at the new name of a renamed component.
     *
     * @param mixed $node
     * @param string[] $renames Old reference => new reference.
     * @return mixed
     */
    private static function rename_references(mixed $node, array $renames): mixed {
        if (!is_array($node) || $renames === []) {
            return $node;
        }

        foreach ($node as $key => $value) {
            $node[$key] = $key === '$ref' && is_string($value)
                ? $renames[$value] ?? $value
                : self::rename_references($value, $renames);
        }

        return $node;
    }

    /**
     * Rename the schemes of one security requirement.
     *
     * @param mixed $requirement Scheme name => scopes.
     * @param string[] $renames Old name => new name.
     * @return mixed
     */
    private static function rename_requirement(mixed $requirement, array $renames): mixed {
        if (!is_array($requirement)) {
            return $requirement;
        }

        $renamed = [];
        foreach ($requirement as $scheme => $scopes) {
            $renamed[$renames[$scheme] ?? $scheme] = $scopes;
        }

        return $renamed;
    }

    /**
     * The root tag list covering the declared tags and the ones core's operations use, by name.
     *
     * @param array $declared Tag objects already declared.
     * @param array $paths Core's paths.
     * @return array
     */
    private static function tags(array $declared, array $paths): array {
        $tags = array_column($declared, null, 'name');
        foreach ($paths as $item) {
            foreach ($item as $operation) {
                foreach ($operation['tags'] ?? [] as $name) {
                    if (isset($tags[$name])) {
                        continue;
                    }
                    $description = tag_mapper::describe($name);
                    $tags[$name] = ['name' => $name] + ($description === null ? [] : ['description' => $description]);
                }
            }
        }
        ksort($tags);

        return array_values($tags);
    }
}
