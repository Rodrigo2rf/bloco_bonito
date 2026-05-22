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
 * Block Bonito caps.
 *
 * @package    block_bonito
 * @copyright  Instituto Metropole Digital
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(dirname(__FILE__) ."/../../config.php");
require_once(dirname(__FILE__) . "/classes/controller.php");

require_login( );

$systemcontext = context_system::instance();
require_capability('block/bonito:view', $systemcontext);

$userid = optional_param('userid', 0, PARAM_INT);
$course = optional_param('course', 0, PARAM_INT);
$timestart = optional_param('timestart', 0, PARAM_INT);
$timefinish = optional_param('timefinish', 0, PARAM_INT);

$user = core_user::get_user($userid);

$instance = new Instance;
$months = Controller::find_periods_semester_by_month( $timestart, $timefinish );
$data   = $instance->get_access_chat_by_user($course, $months[0]['start'], $months[count($months)-1]['finish'], $user->id);
$output = $instance->renderer_result_details(Controller::show_data_access_chat_by_user($data, $months, $userid), $course);

$PAGE->set_context($systemcontext);
$PAGE->set_pagelayout('standard');
$PAGE->set_url('/blocks/bonito/index.php');

$PAGE->set_heading(get_string('title', 'block_bonito'));
$PAGE->navbar->add(get_string('title', 'block_bonito'));

$PAGE->set_title( get_string('pluginname', 'block_bonito') );

$PAGE->set_cacheable(true);

echo $OUTPUT->header();

$outputhtml = "";
$outputhtml .= html_writer::tag('h4', get_string('titledetails', 'block_bonito'));
$outputhtml .= html_writer::tag('h5', 'Monitor: ' . $user->firstname .' '. $user->lastname .' | Matrícula: ' . $user->username );
$outputhtml .= $output;

echo $outputhtml;

echo $OUTPUT->footer();
    
?>