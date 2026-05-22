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

defined('MOODLE_INTERNAL') || die();

require_once(dirname(__FILE__) . "/simplehtml_form.php");
require_once(dirname(__FILE__) . "/../controller.php");
require_once(dirname(__FILE__) . "/../semestre-class.php");

class Renderer extends Controller{

    /**
     * descricao
     *
     * @param array $list
     * @return form
     */
    public function renderer_form($list_course, $list_semester) 
    {
        // Instantiate simplehtml_form 
        $mform = new consultar_form('', array('list_course' => $list_course, 'list_semester' => $list_semester));

        $mform->display();
        $output = "";
        
        if($fromform = $mform->get_data()){
            $output = $fromform->course.'/'.$fromform->semester; 
        }
        return $output;
    }

    public function render_add_semester_form()
    {
        global $CFG;

        echo self::list_semester();

        $mform = new add_semester_form;
	    if ($fromform = $mform->get_data()) {
            Semestre::cadastrarSemestre(new Semestre( $id, $fromform->name, $fromform->timestart, $fromform->timefinish ));
            redirect($CFG->wwwroot.'/blocks/bonito/configurar_semestre.php','Semestre cadastrado com sucesso !!!', 2);
        } else {
            $mform->display();
        }
    }

    /**
     * Descricao
     *
     * @param array $result
     * @return  
     */
    public function render_edit_semester_form()
    {
        global $CFG;
        echo self::list_semester();

        $mform = new edit_semester_form;
        if($mform->is_cancelled()){
            redirect( $CFG->wwwroot . '/blocks/bonito/index.php','Operação cancelada pelo usuário.',2 );
        } elseif ($fromform = $mform->get_data()) {
            Semestre::editarSemestre(new Semestre($fromform->id, $fromform->name, $fromform->timestart, $fromform->timefinish));
            redirect( $CFG->wwwroot . '/blocks/bonito/configurar_semestre.php','Semestre editado com sucesso !!!',2);
        } else {
            $mform->display();
        }
    }



    public function list_semester(){

        $semestres = Semestre::buscarSemestres();

        $outputhtml = "";
        $outputhtml .= html_writer::tag('h4', get_string('list','block_bonito'));
        if( $semestres ){
			$table = new html_table();
			$table->head = array(get_string('title','block_bonito'), get_string('time_start','block_bonito'), get_string('time_finish','block_bonito'), '');
			foreach ($semestres as $s) {
				$editar  = html_writer::tag('a', 'editar', array('href' => 'editar_semestre.php?semestreid=' . $s->id ));
				$excluir = html_writer::tag('a', 'excluir', array('href' => 'configurar_semestre.php?semestreid=' . $s->id .'&action=delete' , 'onclick' => 'return confirm(\'' . get_string('deletar_dados','block_matuto') . '\')'));
				$row = new html_table_row( array( $s->name, gmdate( "d-m-Y", $s->timestart ), gmdate( "d-m-Y", $s->timefinish ), $editar .' | '. $excluir));
				$table->data[] = $row;
			}
			$outputhtml .= html_writer::table( $table );
			$outputhtml .= html_writer::tag('hr','');
		}else{
			$outputhtml .= html_writer::tag('p', get_string('not_found','block_bonito'));
		}

        return $outputhtml;

    }



    /**
     * Descricao
     *
     * @param array $result
     * @return  
     */
    public function renderer_result($result, $course, $timestart, $timefinish)
    {
        $output = "";   
        $output .= html_writer::empty_tag('hr');  

        foreach($result as $r){

            $output .= html_writer::tag('h5', 'Usuário: ' . $r['user']['name'] .' | Matrícula: ' .$r['user']['identified'] .' '. html_writer::tag('a', 'Ver mais', array('href' => 'details.php?userid='. $r['user']['id'] .'&course=' . $course.'&timestart='.$timestart.'&timefinish='.$timefinish, 'style' => 'float: right; font-size: 15px;' )));

            $table = new html_table();
            $table->width = "100%";

            $columns = array('Período','Carga Horária', 'Horas trabalhadas', 'Rendimento');
            foreach ($columns as $column) {
                $table->head[] = $column;
                $table->align[] = 'left';
            }

            // Informacoes
            foreach($r['access'] as $key => $access){

                $times      = explode('/', $key);
                $periodo    = date('d/m',$times[0]) .' - '. date('d/m',$times[1]).'<br>';

                $workload = $this->get_workload_by_month($times);
                $worked   = $this->get_workload_worked($access);
                $feedback = $this->calculate_percentage($workload['month_time'], $worked);
                
                $table->data[] = array ($periodo, $workload['workload'], $worked, $feedback);
                
            }
            $output .= html_writer::table($table);
            $output .= html_writer::empty_tag('br');
        }

        if(empty($result)){
            $output .= html_writer::tag('p','Nenhum resultado encontrado!');
        }else{
            $output .= html_writer::tag('p', html_writer::tag('a', 'Clique aqui', array('href' => 'pdf.php?course='.$course.'&timestart='.$timestart.'&timefinish='.$timefinish)) . ' para realizar o download do relatório;' );
        }

        return $output;
    }

    /**
     * Descricao
     *
     * @param array $data
     * @param int $course
     * @return Tabela com detalhes de acesso dos monitores
     */
    public function renderer_result_details($data)
    {
        $output = ''; 
        $output .= "<table class='table'>";
        foreach($data as $key => $d){
            
            $times      = explode('/', $key);
            $periodo    = date('d/m',$times[0]) .' - '. date('d/m',$times[1]);

            $month = $this->get_month($times[0]);

            $output .= "<tr style='background:#f9f9f9'>";
            $output .= "<th colspan='3'>" . $month." (".$periodo.")</th>";
            $output .= "</tr>";
            
            if( empty($d) ){
                    $output .= "<tr><td colspan='3'>Nenhum acesso válido encontrado!</td></tr>";
            }else{
                $output .= $this->get_list_workload_worked($d);
            }
        }
        $output .= "</table>";

        return $output;
    }

    /**
     * descricao
     *
     * @param array $result
     * @return  
     */
    public function renderer_result_pdf($result)
    {
        $output = ''; 

        $time = date("d/m/Y"); 
        $hour = date("H:i"); 
        
        $output .= '<table style="border-bottom:1px solid #666666;">
        <tr><td style="line-height:18px; text-align:center">Instituto Metrópole Digital<br>Relatório de acesso ao chat da monitoria<br><span style="font-size: 12px;">Gerado em: '.$time.' às '.$hour.'</span><br></td></tr></table>';

        foreach($result as $r){

            // $output .= '<div style="border-bottom:1px solid #666666;"><br><span style="border-top:1px solid #666666; line-height:24px;">Usuário: '.$r['user']['name'].' | Matrícula: '.$r['user']['identified'].'</span></div>';

            // $table = new html_table();
            // $table->width = "100%";

            $output .= '<div></div>';

            $output .= '<table style="border-bottom:1px solid #666666;" nobr="true">
            <thead>
                <tr style="line-height:29px;">
                    <th style="border-bottom:1px solid #666666;" colspan="4">Usuário: '.$r['user']['name'].' | Matrícula: '.$r['user']['identified'].'</th>
                </tr>
            </thead><tbody>';

            $output .= '<tr style="line-height:25px; background-color: #f2f2f2;">
                    <th>Período</th>
                    <th>Carga Horária</th>
                    <th>Horas trabalhadas</th>
                    <th>Rendimento</th>
                </tr>';

            // $columns = array('Período','Carga Horária', 'Horas trabalhadas', 'Rendimento');
            // foreach ($columns as $column) {
            //     $table->head[] = $column;
            //     $table->align[] = 'left';
            // }

            // Informacoes
            foreach($r['access'] as $key => $access){

                $times   = explode('/', $key);
                $periodo = date('d/m',$times[0]) .' - '. date('d/m',$times[1]);

                $workload = $this->get_workload_by_month($times);
                $worked   = $this->get_workload_worked($access);
                $feedback = $this->calculate_percentage($workload['month_time'], $worked);

                // $output .= '<tr><td>'.$periodo.'</td><td>'.$workload.'</td><td>'.$worked.'</td><td>'.$feedback.'</td></tr>';
                // $table->data[] = array ($periodo, $workload['workload'], $worked, $feedback);

                $output .='<tr style="line-height:24px;">
                    <td>'.$periodo.'</td>
                    <td>'.$workload['workload'].'</td>
                    <td>'.$worked.'</td>
                    <td>'.$feedback.'</td>
                </tr>';


            }
            // $output .= html_writer::table($table);
            // $output .= html_writer::empty_tag('br');
    
            $output .= '</tbody></table>';

        }

        $output .= '<p style="font-size: 12px; text-align:right;">*Todas as informações exibidas neste relatório foram extraídas do Moodle Metrópole Digital.</p>';

        return $output;
    }

}