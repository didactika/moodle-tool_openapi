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
 * The OpenAPI description of the routes of core's router, as core itself builds it on this server.
 *
 * Core's own documentation controller is called in process, never over HTTP, and what it declares
 * is kept, with two exceptions. The OAuth2 authorization and token URLs, which core derives from
 * the script that happens to be running, are rebuilt the way core builds the server URL, so that
 * the same site gives the same document from the web, the command line and a task. And a schema
 * type that is not a JSON Schema type (core 5.3 writes PHP class names there) becomes object.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class core_document {
    /** @var string[] The type names JSON Schema knows. */
    private const TYPES = ['array', 'boolean', 'integer', 'null', 'number', 'object', 'string'];

    /**
     * Core's document as a PHP array, or null when core cannot build one.
     *
     * Empty JSON objects stay objects, so that they are written back as {} and not [].
     *
     * @param callable|null $source Returns core's document as JSON; defaults to core's controller.
     * @return array|null
     */
    public static function build(?callable $source = null): ?array {
        try {
            $json = $source === null ? self::from_core() : $source();
            $document = self::to_array(json_decode($json, false, 512, JSON_THROW_ON_ERROR));
        } catch (\Throwable) {
            return null;
        }

        if (!is_array($document) || !isset($document['paths'], $document['servers'])) {
            return null;
        }

        $document = self::repair_types($document);

        foreach ($document['components']['securitySchemes'] ?? [] as $name => $scheme) {
            foreach ($scheme['flows'] ?? [] as $flow => $urls) {
                foreach (['authorizationUrl', 'tokenUrl', 'refreshUrl'] as $key) {
                    $position = isset($urls[$key]) ? strrpos($urls[$key], '/oauth2/') : false;
                    if ($position !== false) {
                        $document['components']['securitySchemes'][$name]['flows'][$flow][$key] =
                            \core\url::routed_path(substr($urls[$key], $position))->out(false);
                    }
                }
            }
        }

        return $document;
    }

    /**
     * Replace, in every schema of a node, the type names JSON Schema does not know with object.
     *
     * @param mixed $node
     * @param bool $schema Whether the node is a schema.
     * @return mixed
     */
    private static function repair_types(mixed $node, bool $schema = false): mixed {
        if (!is_array($node)) {
            return $node;
        }

        if ($schema && is_string($node['type'] ?? null) && !in_array($node['type'], self::TYPES, true)) {
            $node['type'] = 'object';
        }

        foreach ($node as $key => $value) {
            if (in_array($key, ['example', 'examples'], true)) {
                continue;
            }
            if (($schema && $key === 'properties') || (!$schema && $key === 'schemas')) {
                $node[$key] = is_array($value)
                    ? array_map(static fn (mixed $child): mixed => self::repair_types($child, true), $value)
                    : $value;
                continue;
            }
            $isschema = $schema || $key === 'schema';
            $node[$key] = self::repair_types($value, $isschema);
        }

        return $node;
    }

    /**
     * The JSON core's router documentation controller answers with.
     *
     * @return string
     * @throws \RuntimeException If this Moodle has no such controller.
     */
    private static function from_core(): string {
        if (!class_exists(\core\router\apidocs::class)) {
            throw new \RuntimeException('This Moodle has no router documentation.');
        }

        $response = (new \core\router\apidocs())->openapi_docs(new \GuzzleHttp\Psr7\Response());

        return (string) $response->getBody();
    }

    /**
     * Turn decoded JSON into arrays, keeping empty objects as objects.
     *
     * @param mixed $node
     * @return mixed
     */
    private static function to_array(mixed $node): mixed {
        if ($node instanceof \stdClass) {
            $properties = get_object_vars($node);
            return $properties === [] ? $node : array_map(self::to_array(...), $properties);
        }

        return is_array($node) ? array_map(self::to_array(...), $node) : $node;
    }
}
