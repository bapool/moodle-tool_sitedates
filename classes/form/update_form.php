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
 * Form for updating course dates
 *
 * @package    tool_sitedates
 * @copyright  2026 Brian Pool
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tool_sitedates\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Form for setting semester dates
 */
class update_form extends \moodleform {

    /**
     * Define the form
     */
    public function definition() {
        global $DB;

        $mform = $this->_form;

        // --- Scope selector ---
        $options = [0 => get_string('entiresite', 'tool_sitedates')];

        // Get depth-1 categories, sorted by name.
        $depth1cats = $DB->get_records_select(
            'course_categories',
            'depth = 1',
            null,
            'name ASC',
            'id, name, parent, depth'
        );

        foreach ($depth1cats as $cat) {
            $options[$cat->id] = $cat->name;

            // Get depth-2 children of this category.
            $depth2cats = $DB->get_records_select(
                'course_categories',
                'depth = 2 AND parent = :parent',
                ['parent' => $cat->id],
                'name ASC',
                'id, name, parent, depth'
            );

            foreach ($depth2cats as $subcat) {
                // Em-dash indent to visually show hierarchy.
                $options[$subcat->id] = '— ' . $subcat->name;
            }
        }

        $mform->addElement('select', 'categoryid',
                           get_string('selectscope', 'tool_sitedates'), $options);
        $mform->setDefault('categoryid', 0);
        $mform->addHelpButton('categoryid', 'selectscope', 'tool_sitedates');

        // --- Calculate default dates (2nd Monday of August and January) ---
        $semester1default = $this->get_second_monday(8); // August
        $semester2default = $this->get_second_monday(1); // January

        // Semester 1 date
        $mform->addElement('date_selector', 'semester1date',
                           get_string('semester1date', 'tool_sitedates'));
        $mform->setDefault('semester1date', $semester1default);
        $mform->addHelpButton('semester1date', 'semester1date', 'tool_sitedates');

        // Semester 2 date
        $mform->addElement('date_selector', 'semester2date',
                           get_string('semester2date', 'tool_sitedates'));
        $mform->setDefault('semester2date', $semester2default);
        $mform->addHelpButton('semester2date', 'semester2date', 'tool_sitedates');

        // Action buttons
        $this->add_action_buttons(true, get_string('updatecourses', 'tool_sitedates'));
    }

    /**
     * Calculate the second Monday of a given month
     *
     * @param int $month Month number (1-12)
     * @return int Unix timestamp
     */
    private function get_second_monday($month) {
        $year = date('Y');

        // If we're past August, use next year for August (Semester 1).
        if ($month == 8 && date('n') >= 8) {
            $year++;
        }

        // If we're past January but before August, use current year for January (Semester 2).
        // Otherwise use next year.
        if ($month == 1 && date('n') < 8) {
            // Keep current year - we're in Semester 2.
        } else if ($month == 1) {
            $year++;
        }

        // Find first day of the month.
        $firstday = mktime(0, 0, 0, $month, 1, $year);
        $firstweekday = date('w', $firstday); // 0 (Sunday) through 6 (Saturday).

        // Calculate days until first Monday (1 = Monday).
        if ($firstweekday == 1) {
            $daystomonday = 0; // First day IS Monday.
        } else if ($firstweekday == 0) {
            $daystomonday = 1; // First day is Sunday, Monday is next day.
        } else {
            $daystomonday = 8 - $firstweekday; // Days until next Monday.
        }

        // Second Monday is first Monday + 7 days.
        $secondmonday = mktime(0, 0, 0, $month, 1 + $daystomonday + 7, $year);

        return $secondmonday;
    }
}
