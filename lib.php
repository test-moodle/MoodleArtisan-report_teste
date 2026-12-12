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

/**
 * Course navigation callbacks for report_teste.
 *
 * @package    report_teste
 * @copyright  2026 Dimche Kartinov <dimchekartinov@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Add Teste to Course -> Reports navigation.
 *
 * @param \navigation_node $navigation Course reports navigation node.
 * @param \stdClass $course Course record.
 * @param \context_course $context Course context.
 */
function report_teste_extend_navigation_course(
    \navigation_node $navigation,
    \stdClass $course,
    \context_course $context,
): void {
    if (!has_capability('report/teste:view', $context)) {
        return;
    }

    $url = new \moodle_url('/report/teste/index.php', ['id' => $course->id]);
    $navigation->add(
        get_string('pluginname', 'report_teste'),
        $url,
        \navigation_node::TYPE_SETTING,
        null,
        'report_teste',
        new \pix_icon('i/report', ''),
    );
}
