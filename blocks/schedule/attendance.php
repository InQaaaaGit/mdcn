<?php

/*ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);*/

require_once(__DIR__ . '/../../config.php');
global $CFG, $USER, $OUTPUT, $DB, $PAGE;
require_once($CFG->dirroot . '/blocks/schedule/lib.php');
require_once($CFG->dirroot . '/blocks/schedule/lib_integration.php');
require_login();

if ($USER->id === "1") {
    echo "Зайдите в свой личный кабинет!";
    die;
}
$services = new services();

$group_code = required_param("group_code", PARAM_TEXT);
$discipline = required_param("discipline", PARAM_TEXT);
$discipline_name = optional_param("discipline_name", "", PARAM_TEXT);
$control = required_param("control", PARAM_TEXT);
$date_attendance = required_param("date_attendance", PARAM_TEXT);
$date_start_attendance = required_param("date_start_attendance", PARAM_TEXT);
$date_end_attendance = required_param("date_end_attendance", PARAM_TEXT);

$teacher_id = $USER->id;

$PAGE->set_context(context_system::instance());
$title = "Посещаемость";

$PAGE->set_title($title);
$PAGE->set_url('/blocks/schedule/attendance.php');
$PAGE->set_heading($title);
$PAGE->set_pagelayout('base');
$PAGE->navbar->add($title, '/blocks/schedule/attendance.php');
$PAGE->requires->js(new moodle_url("js/attendance.js"));
echo $OUTPUT->header();

$table = new html_table();
$table->id = "attendance";
$table->size = array('20%');
$table->attributes = array('class' => 'attendance-table', 'style' => 'font-size:20px !important;');
$table->head = array("Отметка посещаемости", "ФИО");
$table->align = array('center', 'left', 'center');

$_GET['teacher_id'] = $USER->id; //подставим в полный GET доп. поле препода

$integration_1c = new integration_1c_general("/students", "attendance");

$attendances = $integration_1c->send_to_1c(http_build_query($_GET, "", "&"));
$PHP_list_attendance = json_decode($attendances);

if (!is_array($PHP_list_attendance) and !is_object($PHP_list_attendance)) {
    if (is_string($PHP_list_attendance))
        \core\notification::error("ОШИБКА!");
} else {
    if (!empty($PHP_list_attendance->error)) {
        \core\notification::error($PHP_list_attendance->error);
    } elseif ($PHP_list_attendance->closed) {
        \core\notification::error("Ведомость закрыта!");
    } else {

        $doc_guids = array();
        $d = new DateTime($PHP_list_attendance->uid_doc->date_attendance);
        $PHP_list_attendance->d = $d->format("d-m-Y");
        $PHP_list_attendance->discipline_name = $discipline_name;

        foreach ($PHP_list_attendance->array_uids as $docs) {
            $doc_guids[$docs->uid] = $docs->name . " " . $docs->time_realse;
            $p = $docs->uid;
        }

        foreach ($PHP_list_attendance->array_structures as $stud_attendance) {

            $att = ($stud_attendance->attendance ? "checked" : "");

            $commentary = "<textarea id='c_{$stud_attendance->uid_student}' name='{$stud_attendance->uid_student}'>{$stud_attendance->commentary}</textarea>";
            $attend = "
                <label class='checkbox-container'>
                    <input {$att} id='a_{$stud_attendance->uid_student}' 
                    attr-uid='{$stud_attendance->uid_student}' 
                    type='checkbox' 
                    name='{$stud_attendance->uid_student}' />
                    <span class='checkmark'></span>
                </label>
            ";

            $table->data[] = array($attend, $stud_attendance->fio);

        }

        # echo "Предзаполнить на основании предыдущей пары этой дисциплины: ";
        $PHP_list_attendance->prev = "";
        $PHP_list_attendance->prev_exist = !empty($PHP_list_attendance->array_uids);

        if (!empty($PHP_list_attendance->array_uids)) {
            $PHP_list_attendance->prev = $p;
        }

        $PHP_list_attendance->table_attendance = html_writer::table($table);
        echo $OUTPUT->render_from_template(
            "block_schedule/attendance_template",
            ["attendances" => $PHP_list_attendance]
        );
    }
}

echo $OUTPUT->footer();
