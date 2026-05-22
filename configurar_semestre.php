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
require_once(dirname(__FILE__) . "/classes/semestre-class.php");

require_login( );

$systemcontext = context_system::instance();
require_capability('block/bonito:view', $systemcontext);

$PAGE->set_context($systemcontext);
$PAGE->set_pagelayout('standard');
$PAGE->set_url('/blocks/bonito/index.php');
$PAGE->set_cacheable(true);

$PAGE->set_title(get_string('pluginname', 'block_bonito'));
$PAGE->set_heading(get_string('sitename', 'block_bonito'));
$PAGE->navbar->add( get_string('pluginname', 'block_bonito'), $CFG->wwwroot.'/blocks/bonito');
$PAGE->navbar->add('Configurar semestre');

echo $OUTPUT->header();

Controller::render_tabs('configurar_semestre');

$semestre_id     = optional_param('semestreid', NULL, PARAM_INT);
$semestre_action = optional_param('action',     NULL, PARAM_RAW);

if( !empty( $semestre_id ) && $semestre_action == 'delete' ){
    Semestre::excluirSemestre( $semestre_id );
    redirect( $CFG->wwwroot . '/blocks/bonito/configurar_semestre.php',get_string('semestre_excluido','block_matuto'), 2);
}

Controller::render_add_semester();

echo $OUTPUT->footer();
    
?>