<?php

//use function block_exaport\get_string;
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
 * This script triggers a full purging of system caches,
 * this is useful mostly for developers who did not disable the caching.
 *
 * @package    core
 * @copyright  2010 Petr Skoda {@link http://skodak.org}
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../config.php');

global $CFG, $USER, $OUTPUT;

require_once($CFG->libdir . '/adminlib.php');

require_once('handler.php');
require_once('handler_ver1.php');
require_once('handler_renderer.php');

require_login();

if ($USER->id === "1") {
    echo "Зайдите в свой личный кабинет!";
    die;
}

global $DB, $PAGE;

$PAGE->set_context(context_system::instance());
$title = "Успеваемость";

$PAGE->set_title($title);
$PAGE->set_url('/CDO/academic_progress.php');
$PAGE->set_heading($title);
$PAGE->set_pagelayout('base');
$PAGE->navbar->add($title, '/CDO/academic_progress.php');

echo $OUTPUT->header();

$integration = new integration_service();
$renderer = new render_service();

if (!is_siteadmin()) {

    $progressALL = $integration->get_academical_progress();
    $progress = $progressALL->russian;
    $progressBritish = $progressALL->british;
    $co = $progressALL->british_coruse;
    #var_dump($co);
    #   var_dump($progressALL);
    if (isset($progressALL) && !empty($progressALL)) {
        $countsemesters = count($progress);
        $i = 1;
        $j = 1;
        echo html_writer::start_div('container-fluid'/*, array('style'=>'overflow:scroll; height: 400px;')*/);
        echo html_writer::start_tag('ul', array('class' => 'nav nav-pills nav-fill'));
        echo html_writer::tag('li', html_writer::tag('a', "Российская", array('href' => '#rus', 'data-toggle' => 'pill', 'class' => 'nav-link active')), array('class' => 'nav-item'));
        echo html_writer::tag('li', html_writer::tag('a', "Британская", array('href' => '#bri', 'data-toggle' => 'pill', 'class' => 'nav-link')), array('class' => 'nav-item'));
        echo html_writer::end_tag('ul');

        echo html_writer::start_div('tab-content');
        echo html_writer::start_div('tab-pane container-fluid in active', array('id' => 'rus'));
        echo html_writer::start_div('container-fluid', array('style' => 'padding-top: 20px;'));
        echo html_writer::start_tag('ul', array('class' => 'nav nav-pills'));
        foreach ($progress as $value) {

            if ($i === 1)
                echo html_writer::tag('li', html_writer::tag('a', $value->semester . " семестр", array('href' => '#ep' . $value->semester . $i, 'data-toggle' => 'pill', 'class' => 'nav-link active')), array('class' => 'nav-item'));
            else
                echo html_writer::tag('li', html_writer::tag('a', $value->semester . " семестр", array('href' => '#ep' . $value->semester . $i, 'data-toggle' => 'pill', 'class' => 'nav-link')), array('class' => 'nav-item '));
            $i++;

        }
        echo html_writer::end_tag('ul');

        echo html_writer::start_div('tab-content');
        foreach ($progress as $progresssemeseters) {
            if ($progresssemeseters->semester_name != "Внутренняя аттестация" && $progresssemeseters->semester_name != "Текущая аттестация") {
                if ($j === 1)
                    echo html_writer::start_div('tab-pane container-fluid in active', array('id' => 'ep' . $progresssemeseters->semester . $j));
                else
                    echo html_writer::start_div('tab-pane container-fluid fade', array('id' => 'ep' . $progresssemeseters->semester . $j));
                $table = new html_table();
                $table->width = '100%';
                $table->id = "att" . $progresssemeseters->semester;
                $table->attributes = array('class' => 'table table-bordered table-striped h5');
                $table->head = array("Дисциплина", "Дата сдачи", "Вид контроля", "Отметка", "Пересдача", "Преподаватель");
                $table->align = array('center', 'center', 'center', 'center', 'center', 'center', 'center');
                foreach ($progresssemeseters->attestation as $value) {
                    if ($value->retake) {
                        $retake = "Была пересдача";
                    } else {
                        $retake = "";
                    }
                    $teacher_echo = "";
                    foreach ($value->teacher as $teacher) {
                        $teacher_echo .= $teacher->name . "<br>";
                    }
                    $table->data[] = array($value->discipline->name, date("d.m.Yг.", strtotime($value->date)), $value->type_control, $value->mark, $retake, $teacher_echo);
                }
                echo html_writer::table($table);
                echo html_writer::end_div();
                $j++;
            }
        }
        echo html_writer::end_div();
        echo html_writer::end_div();
        echo html_writer::end_div();

        // britanish
        echo html_writer::start_div('tab-pane container-fluid', array('id' => 'bri'));
        $k = 1;
        $l = 1;
        echo html_writer::start_div('container-fluid', array('style' => 'padding-top: 20px;'));
        echo html_writer::start_tag('ul', array('class' => 'nav nav-pills nav-fill'));
        #var_dump($progressBritish);
        foreach ($progressBritish as $period) {
            if ($k === 1)
                echo html_writer::tag('li', html_writer::tag('a', $period->name, array('href' => '#epb' . $k, 'data-toggle' => 'pill', 'class' => 'nav-link active')), array('class' => 'nav-item'));
            else
                echo html_writer::tag('li', html_writer::tag('a', $period->name, array('href' => '#epb' . $k, 'data-toggle' => 'pill', 'class' => 'nav-link')), array('class' => 'nav-item '));
            $k++;
        }
        echo html_writer::end_tag('ul');

        echo html_writer::start_div('tab-content');
        foreach ($progressBritish as $period) {

            if ($l === 1)
                echo html_writer::start_div('tab-pane container-fluid in active', array('id' => 'epb' . $l));
            else
                echo html_writer::start_div('tab-pane container-fluid fade', array('id' => 'epb' . $l));

            $tableBrit = new html_table();

            $tableBrit->id = "att_brit" . $l;
            $tableBrit->attributes = array('class' => 'table table-bordered table-responsive h4 ');
            $tableBrit->head = array("Дисциплина", "Дата сдачи", "Вид контроля", "Кредиты", "Статус", "Туториалс", "Отметка", "Тема", /*"M", "D", "E",*/
                "F", "Критерии", "Комментарий первого преподавателя", "Комментарий второго преподавателя");
            $tableBrit->align = array('center', 'center', 'center', 'center', 'center', 'center', 'center', 'center', 'center', 'center', 'center');

            $check_rep1 = false;
            $check_rep2 = false;
            $check_rep3 = false;
            $jk1 = 0;
            $jk2 = 100;
            $jk3 = 1000;

            foreach ($period->list as $listGrade) {

                // rowspan - if discipline have 3 controls count each
                $rowspan = 1;

                if (!empty($listGrade->report2)) {
                    $rowspan++;
                }

                if (!empty($listGrade->report3)) {
                    $rowspan++;
                }

                // check and render criteria for discipline
                if (!empty($listGrade->report1_criteria)) {

                    echo $renderer->render_criteria_modal($listGrade->report1_criteria, $jk1);

                    $button_tag = html_writer::tag("button", "Посмотреть критерии",
                        array("type" => "button", "class" => "btn btn-primary", "data-toggle" => "modal", "data-target" => "#myModal{$jk1}"));
                    $cell_criteria = new html_table_cell($button_tag);

                } else {
                    $cell_criteria = new html_table_cell("");
                }

                $cell_rowspan = new html_table_cell($listGrade->discipline);
                $cell_rowspan->rowspan = $rowspan;
                $cell_rowspan->style = "vertical-align: middle;";

                $cell_grade = new html_table_cell($listGrade->value);
                $cell_grade->rowspan = $rowspan;
                $cell_grade->style = "vertical-align: middle;";

                $cell_credit = new html_table_cell($listGrade->credit);
                $cell_credit->rowspan = $rowspan;
                $cell_credit->style = "vertical-align: middle;";

                $cell_tutorials = new html_table_cell($listGrade->tutorials);
                $cell_tutorials->rowspan = $rowspan;
                $cell_tutorials->style = "vertical-align: middle;";
                $control_status = "";
                if (!empty($listGrade->end1)) {
                    $control_status = "Контроль пройден";
                } else {
                    $control_status = "Контроль не пройден";
                }

                $array_cell1 = array(
                    $cell_rowspan,
                    new html_table_cell($listGrade->dateReport1),
                    new html_table_cell($listGrade->report1),
                    $cell_credit,
                    new html_table_cell($control_status),
                    # (empty($listGrade->status1) ? "Контроль не пройден" : new html_table_cell($listGrade->status1)),
                    $cell_tutorials,
                    $cell_grade,
                    new html_table_cell($listGrade->themeReport1),
                    /*     new html_table_cell($listGrade->base1),
                         new html_table_cell($listGrade->doublemark1),
                         new html_table_cell($listGrade->externalExaminer1),*/
                    new html_table_cell($listGrade->end1),
                    $cell_criteria,
                    new html_table_cell($listGrade->commentary1),
                    new html_table_cell($listGrade->commentary_d1)
                );

                $row = new html_table_row();
                $row->cells = $array_cell1;
                $tableBrit->data[] = $row;

                if (!empty($listGrade->report2)) {

                    if (!empty($listGrade->report2_criteria)) {
                        echo $renderer->render_criteria_modal($listGrade->report2_criteria, $jk2);
                        $button_tag = html_writer::tag("button", "Посмотреть критерии",
                            array("type" => "button", "class" => "btn btn-primary", "data-toggle" => "modal", "data-target" => "#myModal{$jk2}"));
                        $cell_criteria = new html_table_cell($button_tag);
                    } else {
                        $cell_criteria = new html_table_cell("");
                    }

                    $control_status = "";
                    if (!empty($listGrade->end2)) {
                        $control_status = "Контроль пройден";
                    } else {
                        $control_status = "Контроль не пройден";
                    }

                    $array_cell2 = array(
                        new html_table_cell($listGrade->dateReport2),
                        new html_table_cell($listGrade->report2),
                        new html_table_cell($control_status),
                        //new html_table_cell($listGrade->status1),
                        new html_table_cell($listGrade->themeReport2),
                        /*  new html_table_cell($listGrade->base2),
                          new html_table_cell($listGrade->doublemark2),
                          new html_table_cell($listGrade->externalExaminer2),*/
                        new html_table_cell($listGrade->end2),
                        $cell_criteria,
                        new html_table_cell($listGrade->commentary2),
                        new html_table_cell($listGrade->commentary_d2)
                    );

                    $row = new html_table_row();
                    $row->cells = $array_cell2;
                    $tableBrit->data[] = $row;
                }

                if (!empty($listGrade->report3)) {

                    if (!empty($listGrade->report3_criteria)) {
                        echo $renderer->render_criteria_modal($listGrade->report3_criteria, $jk3);
                        $button_tag = html_writer::tag("button", "Посмотреть критерии",
                            array("type" => "button", "class" => "btn btn-primary", "data-toggle" => "modal", "data-target" => "#myModal{$jk3}"));
                        $cell_criteria = new html_table_cell($button_tag);
                    } else {
                        $cell_criteria = new html_table_cell("");
                    }

                    $control_status = "";
                    if (!empty($listGrade->end3)) {
                        $control_status = "Контроль пройден";
                    } else {
                        $control_status = "Контроль не пройден";
                    }


                    $array_cell3 = array(
                        new html_table_cell($listGrade->dateReport3),
                        new html_table_cell($listGrade->report3),
                        new html_table_cell($control_status),
                        new html_table_cell($listGrade->themeReport3),
                        /* new html_table_cell($listGrade->base3),
                         new html_table_cell($listGrade->doublemark3),
                         new html_table_cell($listGrade->externalExaminer3),*/
                        new html_table_cell($listGrade->end3),
                        $cell_criteria,
                        new html_table_cell($listGrade->commentary3),
                        new html_table_cell($listGrade->commentary_d3)
                    );

                    $row = new html_table_row();
                    $row->cells = $array_cell3;
                    $tableBrit->data[] = $row;
                }

                $jk1++;
                $jk2++;
                $jk3++;
            }

            echo html_writer::table($tableBrit);
            echo html_writer::end_div();
            $l++;
        }
        echo html_writer::end_div();
        echo html_writer::end_div();
        echo html_writer::end_div();
        echo html_writer::end_div();
        echo html_writer::end_div();
        echo html_writer::end_div();
    } else {
        echo "Ваша успеваемость не найдена!";
    }
}

echo $OUTPUT->footer();
