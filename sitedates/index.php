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
 * Main page for tool_sitedates
 *
 * @package    tool_sitedates
 * @copyright  2026 Brian Pool
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('tool_sitedates');

require_login();
require_capability('moodle/site:config', context_system::instance());

$PAGE->set_url(new moodle_url('/admin/tool/sitedates/index.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_title(get_string('pluginname', 'tool_sitedates'));
$PAGE->set_heading(get_string('pluginname', 'tool_sitedates'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('pluginname', 'tool_sitedates'));

// Include the form
require_once($CFG->dirroot . '/admin/tool/sitedates/classes/form/update_form.php');

$form = new \tool_sitedates\form\update_form();

if ($form->is_cancelled()) {
    redirect(new moodle_url('/admin/tool/sitedates/index.php'));
} else if ($data = $form->get_data()) {
    // Confirm sesskey for security
    require_sesskey();
    
    // Process the form
    require_once($CFG->dirroot . '/admin/tool/sitedates/classes/processor.php');
    $processor = new \tool_sitedates\processor();
    $result = $processor->update_courses($data->semester1date, $data->semester2date);
    
    echo $OUTPUT->notification(get_string('updatecomplete', 'tool_sitedates', $result), 'notifysuccess');
}

$form->display();

echo $OUTPUT->footer();
