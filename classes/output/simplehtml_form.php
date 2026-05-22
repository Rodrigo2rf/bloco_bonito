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
 * Block Bonito
 *
 * @package    block_bonito
 * @copyright  Instituto Metropole Digital
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once($CFG->libdir . "/formslib.php");

class consultar_form extends moodleform {

    //Add elements to form
    public function definition() {

        $mform = $this->_form;
        $list_course = $this->_customdata['list_course'];
        $list_semester = $this->_customdata['list_semester'];

        $options_class = array(''=>'Selecionar turma');
        foreach($list_course as $course_id => $course){
            $options_class[$course_id] = $course->fullname;
        }

        $options_semester = array(''=>'Selecionar semestre');
        foreach($list_semester as $semester){
            $options_semester[$semester->timestart.'/'.$semester->timefinish] = $semester->name;
        }

        $mform->addElement('select', 'semester', 'Semestres encontradas:', $options_semester);
        $mform->addElement('select', 'course', 'Turmas encontradas:', $options_class);

        $mform->addElement('submit', 'submitbutton', 'Consultar');

    }

}


class add_semester_form extends moodleform {

    //Add elements to form
    public function definition() {

        global $CFG;

        $mform = $this->_form;

        echo html_writer::tag('h4', 'Cadastrar Semestre');

        // input text
        $mform->addElement('text', 'name', 'Título'); 
        $mform->setType('text', PARAM_RAW);   
        $mform->addRule('name', 'ops', 'required', null, 'client');

        // // $mform->addRule('name', 'Formato incorreto', 'numeric', null, 'client');
        // $mform->setDefault('name', $semestre->name );
        $mform->addElement('static', '', '', '* O título deve seguir o padrão "ano.identificador da Módulo", ex: 2016.3', array('class'=>'dica'));

        // Date     
        $mform->addElement('date_selector', 'timestart',  'inicio_semestre'); 
        $mform->addElement('date_selector', 'timefinish', 'fim_semestre'); 

        // button
        $mform->addElement('submit', 'submitbutton', 'Salvar');

    }

    // Custom validation should be added here
    function validation($data, $files) {

        $semestres_listados  = Semestre::buscarSemestres();
        $errors = array();   

        foreach ($semestres_listados as $key => $row) {
            if(!strcmp($data["name"], $row->name)){
                $errors["name"] = 'Semestre ja existe';
            }
        }    

        if( $data["timestart"] > $data["timefinish"] ){
            $errors["timestart"] = 'Data inicial maior que data final';                    
        }

        return $errors; 

    }

}

class edit_semester_form extends moodleform {

    //Add elements to form
    public function definition() {

        $semester_id = optional_param('semestreid' , NULL, PARAM_INT);
        $semestre = Semestre::buscarSemestre( $semester_id );

        $mform = $this->_form;

        echo html_writer::tag('h2', 'Editar Semestre');        

        $mform->addElement('hidden', 'id', $semestre->id);

        // input text
        $mform->addElement('text', 'name', 'Título'); 
        $mform->setType('text', PARAM_RAW);   
        $mform->addRule('name', 'Nenhum título foi adicionado', 'required', null, 'client');
        $mform->setDefault( 'name', $semestre->name );
        $mform->addElement('static', '', '', '* O título deve seguir o padrão "ano.identificador da Módulo", ex: 2016.3', array('class'=>'dica'));

        // Date     
        $mform->addElement('date_selector', 'timestart', 'Início', null, array('onchange' => 'ValidarData()')); 
        $mform->setDefault( 'timestart', $semestre->timestart );

        $mform->addElement('date_selector', 'timefinish', 'Fim'); 
        $mform->setDefault( 'timefinish', $semestre->timefinish );
        $mform->addElement('static', 'dica', '', 'A data de início não pode ser maior que a data de fim.', 0, array('class'=>'dica'));

         // button
        $this->add_action_buttons(true, get_string('save', 'block_bonito'));

    }

    // Custom validation should be added here
    function validation($data, $files) {

        $semestre = Semestre::buscarSemestre( $data["id"] );
        $semestres_listados  = Semestre::buscarSemestres();
        $errors = array();   

        foreach ($semestres_listados as $key => $row) {
            if(!strcmp($data["name"], $row->name)){
                if( $semestre->name != $data["name"] ){
                    $errors["name"] = 'Same title!';
                }
            }
        } 

        if( $data["timestart"] > $data["timefinish"] ){
            $errors["timestart"] = 'Wrong date!';                    
        }

        return $errors; 
    }
}