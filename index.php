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
 * Report page entrypoint for report_teste.
 *
 * @package    report_teste
 * @copyright  2026 Dimche Kartinov <dimchekartinov@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

require_once(__DIR__ . '/../../config.php');

$courseid = optional_param('id', SITEID, PARAM_INT);
$course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);

require_login($course);
$context = \context_course::instance($course->id);
require_capability('report/teste:view', $context);

$PAGE->set_url('/report/teste/index.php', ['id' => $course->id]);
$PAGE->set_context($context);
$PAGE->set_pagelayout('report');
$PAGE->set_title(format_string($course->shortname) . ': ' . get_string('pluginname', 'report_teste'));
$PAGE->set_heading(format_string($course->fullname));

$service = \core\di::get(\report_teste\service\example_service::class);
$summary = $service->get_summary((int) $USER->id);
$page = new \report_teste\output\report_page($course, $summary);

echo $OUTPUT->header();
echo $OUTPUT->render($page);
echo $OUTPUT->footer();
