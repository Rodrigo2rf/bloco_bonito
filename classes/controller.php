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

require_once(dirname(__FILE__) . "/output/rendered.php");
require_once(dirname(__FILE__) . "/instance-class.php");
require_once(dirname(__FILE__) . "/semestre-class.php");

class Controller{

    /**
     * Descrição
     * 
     * @param null
     * @return array
     */
    public static function render_form()
    {
        $instance = new Instance;
        $semester = new Semestre;

        $course = $instance->renderer_form( $instance->get_courses(), $semester->buscarSemestres());
        if(!empty($course)){
            
            $dados  = explode('/',$course);
            $course = $dados[0];

            // print_r($dados);
            // $months = self::find_periods_semester_by_month( $instance->get_current_semester()->timestart );

            $months = self::find_periods_semester_by_month($dados[1], $dados[2]); 
            $users  = $instance->get_users_in_course($course);
            $data   = $instance->get_access_chat_users($course, $months[0]['start'], $months[count($months)-1]['finish']);

            echo $instance->renderer_result(self::show_data_access_chat($data, $months, $users), $course, $dados[1], $dados[2]);

        }
        return false;
    }

    /**
     * Descrição
     * 
     * @param null
     * @return array
     */
    public static function render_tabs($page)
    {
        global $CFG;

        echo html_writer::tag('h2', get_string('fullname','block_bonito'));

        $tabrows   = array();
        $row = array();

        $row[] = new tabobject('index', $CFG->wwwroot.'/blocks/bonito/index.php', "Consultar" );
        $row[] = new tabobject('configurar_semestre', $CFG->wwwroot.'/blocks/bonito/configurar_semestre.php', "Configurar Semestre" );
        $row[] = new tabobject('release_notes', $CFG->wwwroot.'/blocks/bonito/release.php', "Release notes" );

        $tabrows[] = $row; 

        print_tabs($tabrows, $page);           
    }

    /**
     * Descricao
     *
     * @param int $start_semester
     * @return array
     */
    public static function find_periods_semester_by_month( $start_semester, $end_semester )
    {
        $periods = array();
        // $end_semester = $start_semester + ( 604800 * 20 ) - 1;
       
        if($end_semester > time()) $end_semester = time();
        for($i = date('m',$start_semester); $i <= date('m',$end_semester); $i++){
            
            $year = date('Y');
            
            $month = $i;
            $full_year = $year . '-' . $month . '-01';
            
            $last_day_month     = strtotime(date("23:59:59 Y-m-t", strtotime($full_year)));
            $first_day_month    = strtotime("00:00:00 " . $year ."-".$month."-01");

            if( $last_day_month > $end_semester ) $last_day_month = $end_semester;
            if( $first_day_month < $start_semester ) $first_day_month = $start_semester;

            $array = array(
                "start" => $first_day_month,
                "finish" => $last_day_month
            );
            array_push($periods, $array);
        }   

        return $periods;
    }

    /**
     * Descricao
     *
     * @param array $data
     * @param array $months
     * @param array $users
     * @return array 
     */
    public static function show_data_access_chat($data, $months, $users)
    {
        $user = array();
        foreach($users as $u){
            $array = array(
                "id" => $u->id,
                "name" => $u->username,
                "email" => $u->email,
                "identified" => $u->identified
            );
            $user[$u->id]['user'] = $array;
            foreach($months as $month){
                $user[$u->id]['access'][$month['start'].'/'.$month['finish']] = array();
            }
        }
        // Montando vetor usuario
        foreach($data as $dt){
            foreach($months as $month){                
                if( $dt->timestamp >= $month['start'] && $dt->timestamp <= $month['finish'] ){
                    $array = array(
                        "id" => $dt->id,
                        "issystem" => $dt->issystem,
                        "message" => $dt->message,
                        "timestamp" => $dt->timestamp
                    );
                    $user[$dt->userid]['access'][$month['start'].'/'.$month['finish']][] = $array;
                }
            }
        }
        return $user;
    }

    /**
     * Descricao
     *
     * @param array $data
     * @param array $months
     * @param array $users
     * @return array 
     */
    public static function show_data_access_chat_by_user($data, $months, $user)
    {
        $info = array();

        foreach($months as $month){
            $info[$month['start'].'/'.$month['finish']] = array();
        }

        // Montando vetor usuario
        foreach($data as $dt){
            foreach($months as $month){                
                if( $dt->timestamp >= $month['start'] && $dt->timestamp <= $month['finish'] ){
                    $array = array(
                        "id" => $dt->id,
                        "issystem" => $dt->issystem,
                        "message" => $dt->message,
                        "timestamp" => $dt->timestamp
                    );
                    $info[$month['start'].'/'.$month['finish']][] = $array;
                }
            }
        }
        return $info;
    }

    /**
     * descricao
     *
     * @param array $data
     * @return array 
     */
    public function get_month($date)
    {
        switch (date('m', $date)) {
            case "01":  
                $month = 'Janeiro';     
                break;
            case "02":  
                $month = 'Fevereiro';   
                break;
            case "03":  
                $month = 'Março';       
                break;
            case "04":  
                $month = 'Abril';       
                break;
            case "05":  
                $month = 'Maio';        
                break;
            case "06":  
                $month = 'Junho';       
                break;
            case "07":  
                $month = 'Julho';       
                break;
            case "08":  
                $month = 'Agosto';      
                break;
            case "09":  
                $month = 'Setembro';    
                break;
            case "10":  
                $month = 'Outubro';     
                break;
            case "11":  
                $month = 'Novembro';    
                break;
            case "12":  
                $month = 'Dezembro';    
                break; 
        } 
        return $month;
    }

    /**
     * descricao
     *
     * @param array $month
     */
    public function get_workload_by_month($month){

        // pego mes atual
        $current_month = date('m',time());
        $workload = '';

        // verificar se a data pertence ao mes atual
        if( date('m',$month[0]) != $current_month ){  

            // verificar se data inicial maior que 01
            if( date('d',$month[0]) == 1 ){
                return self::set_waiting_workload_fullmonth($month);
            }else{
                return self::set_waiting_workload_halfmonth($month);
            } 
        }else{
            // verificar se estamos no ultimo dia do mes
            if( date('d',$month[1]) == date('t',$month[0]) ){
                return self::set_waiting_workload_fullmonth($month);
            }else{
                return self::set_waiting_workload_halfmonth($month);
            }
        }
    }

    /**
     * Setar as horas de acordo com o mes
     *
     * @param array $month
     */
    public function set_waiting_workload_fullmonth($month){
        if( date('m',$month[0]) == 2 ){
            $month_time = 28800;
            $workload = '08hs';
        }else{
            $month_time = 32400;
            $workload = '09hs';
        }
        return array('workload' => $workload, 'month_time' => $month_time );
    }

    /**
     * Setar as horas de acordo com o mes
     *
     * @param array $month
     */
    public function set_waiting_workload_halfmonth($month){
        
        // calcular as horas de acordo com o mes
        $days_month = (($month[1] + 1) - $month[0]) / 86400;

        // encontrar o primeiro e ultimo dia do mes
        $dt = date('Y',$month[0])."-".date('m',$month[0])."-01";

        $days_month_full = ((strtotime(date("Y-m-t 23:59:59", strtotime($dt)))+1) - strtotime(date("Y-m-01 00:00:00", strtotime($dt)))) / 86400;

        // calcular as horas de acordo com o mes
        if( date('m',$month[0]) == 2 ){
            $month_time = 28800;
            $total_seconds = round($month_time * $days_month / $days_month_full);
            $workload = self::seconds_to_hours_and_minutes($total_seconds);
        }else{
            $month_time = 32400;
            $total_seconds = round($month_time * $days_month / $days_month_full);
            $workload = self::seconds_to_hours_and_minutes($total_seconds);
        }
        return array('workload' => $workload, 'month_time' => $total_seconds );
    }

    /**
     * Descricao
     *
     * @param array $data
     */
    public function get_workload_worked($data){
        return self::seconds_to_hours(self::get_current_fulltime($data));
    }

    /**
     * Descricao
     *
     * @param array $data
     */
    public function get_list_workload_worked($data){

        $current_enter = 0;
        $current_exit  = 0;
        $last_message  = 0;
        $current_full  = 0;
        $print = "";
        
        foreach($data as $key => $value){

            // verifica se existe entrada e se o campo nao é do sistema 1
            if( $current_enter != 0 && $value['issystem'] == 0 )
            {
                $last_message = $value['timestamp'];
            }

            // verifica se é uma entrada e se nao existe nenhuma entrada em memoria
            if( $value['message'] == 'enter' && $current_enter == 0 && $value['issystem'] == 1 )
            { 
                if( ($key + 1) != count($data) && $value['issystem'] == 1 && $data[$key + 1]['message'] != 'enter' && $data[$key + 1]['message'] != 'exit' ){
                    $current_enter = $value['timestamp'];  
                    //$output .= "<tr><td>".date("d/m/Y", $current_enter)."</td><td>".date("H:i:s", $current_enter)."</td></tr>";
                    $print .= "<tr><td>".date("d/m/Y", $current_enter)."</td><td>E: ".date("H:i:s", $current_enter);
                }
            }

            else if( $value['issystem'] == 0 && $current_enter == 0 ){
                $current_enter = $value['timestamp'];
                $print .= "<tr><td>".date("d/m/Y", $current_enter)."</td><td>E: ".date("H:i:s", $current_enter);
            }

            // verifica se é uma entrada e se existe entrada em memoria
            else if(( $value['message'] == 'enter' || $value['message'] == 'exit' ) && $current_enter != 0 && $value['issystem'] == 1 )
            {
                // nao existe mensagem enviada
                if( $last_message == 0 )
                {
                    // sai (marcando a saida com a tempo da entra)
                    // $output .= "<tr style='background:#f8f9fa'><td>".date("d/m/Y", $current_enter)."</td><td>".date("H:i:s", $current_enter)."</td></tr>";
                    if( $value['message'] != 'exit' ){
                        $print .= "<tr><td>".date("d/m/Y", $current_enter)."</td><td>E: ".date("H:i:s", $current_enter);
                    }
                    // atualiza entrada
                    if( ($key + 1) != count($data) ){
                        $current_enter = $value['timestamp'];
                        // $output .= "<tr><td>".date("d/m/Y", $current_enter)."</td><td>".date("H:i:s", $current_enter)."</td></tr>";
                        $print .= "<tr><td>".date("d/m/Y", $current_enter)."</td><td>E: ".date("H:i:s", $current_enter);
                    }
                // existe mensagem enviada
                }else{ 
                    // sai (marcando saida com a ultima mensagem enviada, zera o tempo)
                    $current_full += $last_message - $current_enter;
                    $time_in_chat = $last_message - $current_enter;
                    // $output .= "<tr style='background:#f8f9fa'><td>".date("d/m/Y", $last_message)."</td><td>".date("H:i:s", $last_message)."</td></tr>"; 
                    $print .= " - S: ".date("H:i:s", $last_message). "</td><td style='text-align: right;'>".self::seconds_to_hours($time_in_chat)."</td></tr>";
                    // marca entrada
                    if( ($key + 1) != count($data) ){
                        // $output .= "<tr><td>".date("d/m/Y", $current_enter)."</td><td>".date("H:i:s", $current_enter)."</td></tr>"; 
                        if( $value['message'] != 'exit' && $data[$key + 1]['message'] != 'enter' && $data[$key + 1]['message'] != 'exit' ){
                            $current_enter = $value['timestamp'];
                            $print .= "<tr><td>".date("d/m/Y", $current_enter)."</td><td>E: ".date("H:i:s", $current_enter);
                        }else{
                            $current_enter = 0; 
                        }
                    }  
                    $last_message = 0;
                }
            }

            // verifica se é o último dado, se é uma mensagem e se existe entrada em memoria
            if( ($key + 1) == count($data) && $value['issystem'] != 1 && $current_enter != 0 ){
                $current_full += $last_message - $current_enter;
                $time_in_chat = $last_message - $current_enter;
                // $output .= "<tr style='background:#f8f9fa'><td>".date("d/m/Y", $last_message)."</td><td>".date("H:i:s", $last_message)."</td></tr>"; 
                $print .= " - S: ".date("H:i:s", $last_message). "</td><td style='text-align: right;'>".self::seconds_to_hours($time_in_chat)."</td></tr>";
            }

            // verifica se o dado é uma saida 5
            if( $value['message'] == 'chat_exit' && $value['issystem'] == 1 )
            {
                $current_exit = $value['timestamp'];
                if( $current_enter != 0 ){ 
                    $current_full += $current_exit - $current_enter; 
                    $time_in_chat = $current_exit - $current_enter;
                    // $output .= "<tr style='background:#f8f9fa'><td>".date("d/m/Y", $current_exit)."</td><td>".date("H:i:s", $current_exit)."</td></tr>"; 
                    $print .= " - S: ".date("H:i:s", $current_exit). "</td><td style='text-align: right;'>".self::seconds_to_hours($time_in_chat)."</td></tr>";
                    $current_enter = 0;
                    $last_message = 0;
                    $current_enter = 0;
                }
            } 
        }

        $print .= "<tr><td colspan='3' style='text-align: right;'><b>Total de horas registradas: ".self::seconds_to_hours($current_full)."</b></td></tr>";

        return $print;
    }

    /**
     * Descricao
     *
     * @param array $data
     */
    public function get_current_fulltime($data){

        $current_enter = 0;
        $current_exit  = 0;
        $last_message  = 0;
        $current_full  = 0;
        
        foreach($data as $key => $d)
        { 
            if( $current_enter != 0 && $d['issystem'] == 0 )
            {
                $last_message = $d['timestamp'];
            }
            // --
            if( $d['message'] == 'enter' && $current_enter == 0 && $d['issystem'] == 1)
            { 
                $current_enter = $d['timestamp'];  
            
            }else if( $d['issystem'] == 0 && $current_enter == 0 ){
                
                $current_enter = $d['timestamp'];
                
            }else if( ($d['message'] == 'enter' || $d['message'] == 'exit') && $current_enter != 0 && $d['issystem'] == 1 ){
                if( $last_message == 0 )
                {
                    $current_enter = $d['timestamp'];
                }else{
                    $current_full += $last_message - $current_enter;
                    // $current_enter = 0;
                    $current_enter = $current_enter = $d['timestamp'];
                    $last_message = 0;
                }
            }
            // --
            if( ($key + 1) == count($data) && $d['issystem'] != 1 ){
                $current_full += $last_message - $current_enter;
                $current_enter = 0;
                $last_message  = 0;
            }
            // --
            if( $d['message'] == 'chat_exit' && $d['issystem'] == 1 )
            {
                $current_exit = $d['timestamp'];
                if( $current_enter != 0 ){            
                    $current_full += $current_exit - $current_enter;
                    $current_enter = 0;
                    $last_message  = 0;
                }
            }
        }
        return $current_full;
    }

    /**
     * Descricao
     *
     * @param array $data
     * @param array $month
     */
    public function calculate_percentage($monthly_hours, $hours_worked){

        $hours_worked = explode(':', $hours_worked);
        $hours_worked = ( $hours_worked[0] *(60*60) ) + ( $hours_worked[1] * 60 ) + $hours_worked[2];
  
        return self::get_percentage($monthly_hours, $hours_worked);

    }

    /**
     * Descricao
     *
     * @param int $seconds
     */
    public function seconds_to_hours($seconds) 
    {
        $hours = floor($seconds / 3600);
        if( $hours <= 9 ) $hours = '0'.$hours;
        
        $minutes = floor(($seconds / 60) % 60);
        if( $minutes <= 9 ) $minutes = '0'.$minutes;
        
        $seconds = $seconds % 60;
        if( $seconds <= 9 ) $seconds = '0'.$seconds;
        
        return "$hours:$minutes:$seconds";
    }

    /**
     * Descricao
     *
     * @param int $seconds
     */
    public function seconds_to_hours_and_minutes($seconds) {
       
        $hours = floor($seconds / 3600);
        if( $hours <= 9 ) $hours = '0'.$hours;
        
        $minutes = floor(($seconds / 60) % 60);
        if( $minutes <= 9 ) $minutes = '0'.$minutes;
        
        return $hours.'h'.$minutes;

    }

    /**
     * Descricao
     *
     * @param int $seconds
     * @param int $month_time
     */
    public function get_percentage($monthly_hours, $hours_worked) {
        global $CFG;
        $count = round(( $hours_worked * 100 ) / $monthly_hours );
        if($count >= 75){
            if($count >= 100){ $count = 100; }
            return $count .'% <img src="'.$CFG->wwwroot.'/pix/i/grade_correct.svg">'; 
        }else{
            return $count .'% <img src="'.$CFG->wwwroot.'/pix/i/grade_incorrect.svg">';
        }
    }

    /**
     * Descrição
     * 
     * @param null
     * @return array
     */
    public static function render_add_semester()
    {
        $instance = new Instance;
        $instance->render_add_semester_form();
    }

    /**
     * 
     */
    public function render_edit_semester()
    {
        $instance = new Instance;
        $instance->render_edit_semester_form();
    }

}