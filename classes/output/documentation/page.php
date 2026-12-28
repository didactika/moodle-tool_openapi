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

namespace tool_openapi\output\documentation;

use renderer_base;

/**
 * Everything to do with the generated catalog itself: view it, download it,
 * and force a rebuild of the cached copy.
 *
 * Icons are rendered here rather than with {{#pix}} in the template, the
 * same way the token, IP rule and access method lists render theirs: one
 * place decides what an action looks like. Each is decorative -- the label
 * beside it already names the action -- so each gets an empty alt, which is
 * what marks it aria-hidden.
 *
 * @package    tool_openapi
 * @copyright  2026 Didactika.org
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class page implements \renderable, \templatable {
    /**
     * Export for the template.
     *
     * @param renderer_base $output
     * @return array
     */
    public function export_for_template(renderer_base $output): array {
        $downloadurl = new \moodle_url('/admin/tool/openapi/pages/documentation/download.php');
        $purgeurl = new \moodle_url('/admin/tool/openapi/pages/documentation/purge_cache.php', [
            'sesskey' => sesskey(),
        ]);

        $apis = [];
        foreach (\tool_openapi\generator\api_composer::APIS as $api) {
            $params = $api === 'classic' ? [] : ['api' => $api];
            $apis[] = [
                'label' => get_string('api' . $api, 'tool_openapi'),
                'jsonurl' => (new \moodle_url($downloadurl, $params + ['format' => 'json']))->out(false),
                'yamlurl' => (new \moodle_url($downloadurl, $params + ['format' => 'yaml']))->out(false),
            ];
        }

        return [
            'apis' => $apis,
            'catalogheading' => get_string('catalogheading', 'tool_openapi'),
            'catalogheadingdesc' => get_string('catalogheading_desc', 'tool_openapi'),
            'cacheheading' => get_string('cacheheading', 'tool_openapi'),
            'cacheheadingdesc' => get_string('cacheheading_desc', 'tool_openapi'),
            'jsonurl' => $apis[0]['jsonurl'],
            'jsonlabel' => get_string('downloadjson', 'tool_openapi'),
            'yamlurl' => $apis[0]['yamlurl'],
            'yamllabel' => get_string('downloadyaml', 'tool_openapi'),
            'downloadicon' => $output->pix_icon('t/download', ''),
            'purgeurl' => $purgeurl->out(false),
            'purgelabel' => get_string('purgecache', 'tool_openapi'),
            'purgeicon' => $output->pix_icon('t/reload', ''),
            'viewerlabel' => get_string('viewer', 'tool_openapi'),
            'viewerurl' => (new \moodle_url('/admin/tool/openapi/pages/documentation/viewer.php'))->out(false),
            'viewericon' => $output->pix_icon('i/preview', ''),
        ];
    }
}
