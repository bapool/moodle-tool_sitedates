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
 * Language strings for tool_sitedates
 *
 * @package    tool_sitedates
 * @copyright  2026 Brian Pool
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Site Course Dates';
$string['sitedates'] = 'Site Course Dates';
$string['selectscope'] = 'Apply to';
$string['selectscope_help'] = 'Choose "Entire Site" to update all courses, or select a category to update only the courses within that category (and any of its sub-categories).';
$string['entiresite'] = 'Entire Site';
$string['semester1date'] = 'Semester 1 & All Year start date';
$string['semester2date'] = 'Semester 2 start date';
$string['semester1date_help'] = 'Start date for all courses except those with "Sem 2" in the title. Default is 2nd Monday of August.';
$string['semester2date_help'] = 'Start date for courses with "Sem 2" in the title. Default is 2nd Monday of January.';
$string['updatecourses'] = 'Update course dates';
$string['preview'] = 'Preview changes';
$string['confirmupdate'] = 'Are you sure you want to update {$a->total} courses?';
$string['semester1courses'] = 'Semester 1 & All Year courses: {$a}';
$string['semester2courses'] = 'Semester 2 courses: {$a}';
$string['updatecomplete'] = 'Successfully updated {$a} course start dates.';
$string['nocourses'] = 'No courses found to update.';
$string['privacy:metadata'] = 'The Site Course Dates plugin does not store any personal data.';
