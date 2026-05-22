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

	class Semestre{

	    public $id;
	    public $name;
	    public $timestart;
	    public $timefinish;
	    
		public function __construct( $id = NULL, $name = NULL, $timestart = NULL, $timefinish = NULL )
		{
	        $this->id         = $id;
	        $this->name       = $name;
	        $this->timestart  = $timestart;
	        $this->timefinish = $timefinish;
	    }

	    /**
	     * Cadastra o semestre
	     * @param Semestre
	     * @return boolean 
	     */
		public function cadastrarSemestre( Semestre $semestre )
		{
	    	global $DB;
	        $return = $DB->insert_record('block_bonito_semestre', $semestre);
	        if($return){
        		return true;
	        }else{
	            return false;
	        }
	    }

	    /**
	     * Editar semestres
	     * @return todos os semestres cadastrados 
	     */
		public function editarSemestre( $semestre )
		{
	        global $DB;
	       	$DB->update_record( "block_bonito_semestre", $semestre );
	    }

		/**
	     * Buscar semestres
	     * @return todos os semestres cadastrados 
	     */
		public static function buscarSemestres()
		{
	        global $DB;
	        $return = $DB->get_records("block_bonito_semestre", array(), 'timefinish DESC');
	       	if($return){
	            return $return;
	        }else{
	            return false;
	        }
	    }

	    /**
	     * Buscar semestre por id
	     * @return todos os semestres cadastrados 
	     */
		public function buscarSemestre( $id )
		{
	        global $DB;
	        $return = $DB->get_record("block_bonito_semestre", array('id' => $id));
	        if($return){
	            return $return;
	        }else{
	            return false;
	        }

	    }

	    /**
	     * Excluir semestre
	     */
		public function excluirSemestre( $id )
		{
	    	global $DB;
	    	$DB->delete_records('block_bonito_semestre', array('id' => $id));
	    } 

	}

?>