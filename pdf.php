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
require_once($CFG->libdir.'/pdflib.php');
require_once(dirname(__FILE__) . "/classes/instance-class.php");
require_once(dirname(__FILE__) . "/classes/controller.php");

require_login( );

$systemcontext = context_system::instance();
require_capability('block/bonito:view', $systemcontext);

$course = optional_param('course', 0, PARAM_INT);
$timestart = optional_param('timestart', 0, PARAM_INT);
$timefinish = optional_param('timefinish', 0, PARAM_INT);

$instance = new Instance;

//$months = Controller::find_periods_semester_by_month( $instance->get_current_semester()->timestart,  );
$months = Controller::find_periods_semester_by_month( $timestart, $timefinish );
$users  = $instance->get_users_in_course($course);
$data   = $instance->get_access_chat_users($course, $months[0]['start'], $months[count($months)-1]['finish']);
$info   = $instance->renderer_result_pdf(Controller::show_data_access_chat($data, $months, $users));

class myPdf extends pdf {
    public function Footer() {
        $this->SetFont('helvetica', '', 8);
        $this->Cell(0, 0, 'Moodle Metrópole Digital - Bloco Novo - Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, true, 'R', 1, '', 0, true, 'M', 'T');
    }
}

$pdf = new myPdf();

$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 005', PDF_HEADER_STRING);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Instituto Metrópole Digital - Setor de Produção Multimídia do IMD');
$pdf->SetTitle('Moodle Metrópole Digital - Relatório monitoria');
$pdf->SetSubject('Relatório de acesso ao chat da monitoria');
$pdf->SetKeywords('Moodle, PDF, Relatório monitoria');

// set font
$pdf->SetFont('helvetica', '', 12,'', 'false');

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set print header/footer or not
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(true);

// set margins
$pdf->SetMargins(12, 15, 12);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

$pdf->AddPage();

// header
$header = '<table style="border-bottom:1px sold black; padding-bottom:0px;">
        <tr>
            <td><img src="img/Logo_imd.png" height="31px"></td>
            <td align="right"><img src="img/moodle-logo.png" height="34px"></td>
        </tr>
    </table>';

// output the HTML content
$pdf->writeHTML($header, true, false, false);

$pdf->SetTextColor(0,0,0);
$pdf->WriteHTML($info, true, false, false);

$pdf->Output('relatorio.pdf', 'D');