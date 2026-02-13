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
     * Update course start dates based on semester
     *
     * @param int $semester1date Unix timestamp for Semester 1 start
     * @param int $semester2date Unix timestamp for Semester 2 start
     * @return int Number of courses updated
     */
    public function update_courses($semester1date, $semester2date) {
        global $DB;

        $updatecount = 0;

        // Get all courses except site course (id = 1)
        $courses = $DB->get_records_select('course', 'id > 1', null, '', 'id,fullname,startdate');

        foreach ($courses as $course) {
            // Store old startdate for event
            $oldstartdate = $course->startdate;
            
            // Check if course has "Sem 2" or "Semester 2" in the fullname (case-insensitive)
            if ($this->is_semester2_course($course->fullname)) {
                // This is a Semester 2 course
                $newstartdate = $semester2date;
            } else {
                // This is a Semester 1 or all-year course
                $newstartdate = $semester1date;
            }
            
            // Update the course startdate
            $DB->set_field('course', 'startdate', $newstartdate, array('id' => $course->id));
            
            // Trigger course_updated event
            $context = \context_course::instance($course->id);
            $event = \core\event\course_updated::create(array(
                'objectid' => $course->id,
                'context' => $context,
                'other' => array(
                    'shortname' => $course->fullname,
                    'fullname' => $course->fullname,
                    'updatedfields' => array('startdate' => $newstartdate)
                )
            ));
            $event->trigger();
            
            $updatecount++;
        }

        return $updatecount;
    }

    /**
     * Check if a course name indicates it's a Semester 2 course
     *
     * @param string $fullname Course fullname
     * @return bool True if it's a Semester 2 course
     */
    private function is_semester2_course($fullname) {
        // Check for various forms of "Sem 2" or "Semester 2" (case-insensitive)
        $patterns = array(
            '/sem\s*2/i',        // Matches "Sem 2", "Sem2", "sem 2", etc.
            '/semester\s*2/i',   // Matches "Semester 2", "Semester2", etc.
        );

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $fullname)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get count of courses by semester
     *
     * @return array Array with 'semester1' and 'semester2' counts
     */
    public function get_course_counts() {
        global $DB;

        $courses = $DB->get_records_select('course', 'id > 1', null, '', 'id,fullname');

        $semester1count = 0;
        $semester2count = 0;

        foreach ($courses as $course) {
            if ($this->is_semester2_course($course->fullname)) {
                $semester2count++;
            } else {
                $semester1count++;
            }
        }

        return array(
            'semester1' => $semester1count,
            'semester2' => $semester2count
        );
    }
}
