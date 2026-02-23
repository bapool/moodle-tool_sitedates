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
 * Processor for updating course dates
 *
 * @package    tool_sitedates
 * @copyright  2026 Brian Pool
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_sitedates;

defined('MOODLE_INTERNAL') || die();

/**
 * Handles the logic for updating course start dates
 */
class processor {

    /**
     * Update course start dates based on semester, optionally scoped to a category.
     *
     * When $categoryid is 0 (Entire Site), all courses are updated.
     * When $categoryid is non-zero, only courses in that category or any of its
     * descendant categories are updated.
     *
     * @param int $semester1date Unix timestamp for Semester 1 start
     * @param int $semester2date Unix timestamp for Semester 2 start
     * @param int $categoryid    Category ID to scope update, or 0 for entire site
     * @return int Number of courses updated
     */
    public function update_courses($semester1date, $semester2date, $categoryid = 0) {
        global $DB;

        $updatecount = 0;

        if ($categoryid == 0) {
            // Entire site - get all courses except the site course (id = 1).
            $courses = $DB->get_records_select('course', 'id > 1', null, '', 'id, fullname, startdate');
        } else {
            // Collect this category plus all descendant category IDs.
            $categoryids = $this->get_category_ids_recursive($categoryid);

            if (empty($categoryids)) {
                return 0;
            }

            list($insql, $inparams) = $DB->get_in_or_equal($categoryids, SQL_PARAMS_NAMED);
            $courses = $DB->get_records_select(
                'course',
                "id > 1 AND category $insql",
                $inparams,
                '',
                'id, fullname, startdate'
            );
        }

        foreach ($courses as $course) {
            // Determine which semester this course belongs to.
            if ($this->is_semester2_course($course->fullname)) {
                $newstartdate = $semester2date;
            } else {
                $newstartdate = $semester1date;
            }

            // Update the course startdate.
            $DB->set_field('course', 'startdate', $newstartdate, ['id' => $course->id]);

            // Trigger course_updated event.
            $context = \context_course::instance($course->id);
            $event = \core\event\course_updated::create([
                'objectid' => $course->id,
                'context'  => $context,
                'other'    => [
                    'shortname'     => $course->fullname,
                    'fullname'      => $course->fullname,
                    'updatedfields' => ['startdate' => $newstartdate],
                ],
            ]);
            $event->trigger();

            $updatecount++;
        }

        return $updatecount;
    }

    /**
     * Return an array of category IDs consisting of the given category
     * plus all of its descendant categories (any depth).
     *
     * @param int $categoryid Root category ID
     * @return int[] Array of category IDs
     */
    private function get_category_ids_recursive($categoryid) {
        global $DB;

        $ids = [(int)$categoryid];

        $children = $DB->get_records_select(
            'course_categories',
            'parent = :parent',
            ['parent' => $categoryid],
            '',
            'id'
        );

        foreach ($children as $child) {
            // Recurse into grandchildren (and beyond, future-proofing).
            $ids = array_merge($ids, $this->get_category_ids_recursive($child->id));
        }

        return $ids;
    }

    /**
     * Check if a course name indicates it's a Semester 2 course
     *
     * @param string $fullname Course fullname
     * @return bool True if it's a Semester 2 course
     */
    private function is_semester2_course($fullname) {
        $patterns = [
            '/sem\s*2/i',       // Matches "Sem 2", "Sem2", "sem 2", etc.
            '/semester\s*2/i',  // Matches "Semester 2", "Semester2", etc.
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $fullname)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get count of courses by semester, optionally scoped to a category.
     *
     * @param int $categoryid Category ID to scope, or 0 for entire site
     * @return array Array with 'semester1' and 'semester2' counts
     */
    public function get_course_counts($categoryid = 0) {
        global $DB;

        if ($categoryid == 0) {
            $courses = $DB->get_records_select('course', 'id > 1', null, '', 'id, fullname');
        } else {
            $categoryids = $this->get_category_ids_recursive($categoryid);

            if (empty($categoryids)) {
                return ['semester1' => 0, 'semester2' => 0];
            }

            list($insql, $inparams) = $DB->get_in_or_equal($categoryids, SQL_PARAMS_NAMED);
            $courses = $DB->get_records_select(
                'course',
                "id > 1 AND category $insql",
                $inparams,
                '',
                'id, fullname'
            );
        }

        $semester1count = 0;
        $semester2count = 0;

        foreach ($courses as $course) {
            if ($this->is_semester2_course($course->fullname)) {
                $semester2count++;
            } else {
                $semester1count++;
            }
        }

        return ['semester1' => $semester1count, 'semester2' => $semester2count];
    }
}
