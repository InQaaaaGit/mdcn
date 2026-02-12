<?php

#defined('MOODLE_INTERNAL') || die;
require '../../../config.php';

global $CFG;
require_once($CFG->dirroot . "/blocks/schedule/lib.php");
require_once($CFG->dirroot . "/blocks/schedule/lib_integration.php");

/*require '../handler.php';
*/

global $USER;


$arr_lessons = array();
$services = new services();
$choosenLK = $services->getCurrentType();

if ($choosenLK->type === "teacher") {
    $param = [
        #"date" => (date("Y-m-d\TH:i:s")), // production
        "date" => "2021-09-06T08:00:00",
        "teacher" => "000074424",
        "period" => "week"
    ];
    $sf = new integration_1c_general("/timetable/custom", "campus");

    $schedules = json_decode($sf->send_to_1c_schedule($param));
} else {
    $gb = $services->getCurrentGB_(); // Текущая учебные группа
    if (!empty($gb)) {
        /* var_dump($gb);
         foreach ($gb as $value) {
             if ($value->priority === 1) {
                 $group_code = $value->groupcode;
                 $markbook = $value->name;
             }
         }*/
        $param = [
            "id" => $USER->lastnamephonetic,
            "markbook" =>trim($gb->name),
        ];
        $sf = new integration_1c_general("/plan/process/subgroups", "campus");
        $sub = json_decode($sf->send_to_1c($param));

        if (!empty($sub)) $sub = implode(";", $sub);
        else $sub = "";

        $param = [
            #"date" => (date("Y-m-d\TH:i:s")), // production
            "date" => "2021-09-06T08:00:00",
            "group" => trim($gb->groupcode),
            "period" => "year",
            "subgroup" => $sub
        ];
        $sf = new integration_1c_general("/timetable/custom", "campus");

        $schedules = json_decode($sf->send_to_1c_schedule($param));
        #var_dump($schedules);
    }
}

foreach ($schedules as $schedule) {

    foreach ($schedule->items as $schedule_item) {

        $date = strtotime($schedule->date);
        # var_dump($schedule->date);
        $date_formatted = getdate($date);
        #var_dump($date_formatted);
        $date_to_schedule = $date_formatted['year'] . '-' . $date_formatted['mon']
            . '-' . $date_formatted['mday'];
        $date_to_schedule = $schedule->date;
        $accurateLesson = array();
        $accurateLesson['id'] = rand();
        $accurateLesson['start_date'] = $date_to_schedule . " " . $schedule_item->start_time;
        $accurateLesson['end_date'] = $date_to_schedule . " " . $schedule_item->end_time;
        if ($choosenLK->type === "teacher") {
            $accurateLesson['text'] =   $schedule_item->lesson->lesson_type->name  ." ".
                $schedule_item->lesson->discipline->name ."<br>".
                $schedule_item->groups[0]->name ."<br>".
                $schedule_item->classrooms[0]->room->name;
        } else {
            $accurateLesson['text'] =   $schedule_item->lesson->lesson_type->name  ." ".
                $schedule_item->lesson->discipline->name ."<br>".
                $schedule_item->teachers[0]->name ."<br>".
                $schedule_item->classrooms[0]->room->name;
        }

        #var_dump($accurateLesson);
        $arr_lessons[] = $accurateLesson;
    }


}
$lessons = new stdClass();
$lessons->data = $arr_lessons;
$today = date("Ymd");
$info = json_encode($lessons, JSON_UNESCAPED_UNICODE);
header("Content-Type: application/json; charset=utf-8");
echo $info;
/*
global $USER;
//variables
$lessons = new stdClass();
$arr_lessons = array();

$today = date("Ymd");

$param = new stdClass();
//$param->id = $code1c;
$param->date = $today;
$param->period = "month";


$services = new exchange_services();
$typelk = $services->getCurrentType();

if (!empty($typelk)) {
    foreach ($typelk as $key => $value) {
        $optionsLK[$value->type] = $value->name;
        if ($value->choosen) {
            $choosenLK = $value;
        }
    }
}

if ($choosenLK->type === "teacher") {
    $param->teacher = $USER->lastnamephonetic;
    $param->date = $today;
    $param->period = "week";


    $schedules = json_decode($services->getScheduleForTeacher($param));
} elseif ($choosenLK->type === "student" || $choosenLK->type === "aspirant") {

    $n = new block_schedule();
    $schedules = $n->get_schedule_for_group();

    //var_dump($services->getScheduleForGroup($param));
} else {
    exit();
}

foreach ($schedules as $schedule) {

    foreach ($schedule->items as $schedule_item) {

        $date = strtotime($schedule->date);
        $date_formatted = getdate($date);

        $date_to_schedule = $date_formatted['year'] . '-' . $date_formatted['mon'] . '-' . $date_formatted['mday'];

        $accurateLesson = Array();
        $accurateLesson['id'] = rand();
        $accurateLesson['start_date'] = $date_to_schedule . " " . $schedule_item->start_time;
        $accurateLesson['end_date'] = $date_to_schedule . " " . $schedule_item->end_time;
        if ($choosenLK->type === "teacher") {
            $accurateLesson['text'] =   $schedule_item->lesson->lesson_type->id  ." ".
                $schedule_item->lesson->discipline->name ."<br>".
                $schedule_item->groups[0]->name ."<br>".
                $schedule_item->classrooms[0]->room->name;
        } else {
            $accurateLesson['text'] =   $schedule_item->lesson->lesson_type->id  ." ".
                $schedule_item->lesson->discipline->name ."<br>".
                $schedule_item->teachers[0]->name ."<br>".
                $schedule_item->classrooms[0]->room->name;
        }


        $arr_lessons[] = $accurateLesson;
    }

}

$lessons->data = $arr_lessons;
$info = json_encode($lessons, JSON_UNESCAPED_UNICODE);
$info = str_replace("\r\n", NULL, $info);
$info = preg_replace(
    '/
                ^
                [\pZ\p{Cc}\x{feff}]+
                |
                [\pZ\p{Cc}\x{feff}]+$
                /ux',
    '',
    $info
);
echo $info;
*/