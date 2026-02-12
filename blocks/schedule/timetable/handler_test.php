<?php
require '../../config.php';
require '../lib_.php';
/*
require_once($CFG->dirroot.'/user/profile/lib.php');
 */
global $USER;

$lessons = new stdClass();
$arr_lessons = array();
;

$test = optional_param("test", "0", PARAM_TEXT);
$conn = checkTest($test);

$url = "http://10.1.0.25/cdo_asr/hs/campus/v1/timetable/week/teacher/00000001/20161010";
//$url = "https://web.hmtpk.ru/collegprof/hs/Mobile_app/timetadle_teacher?eos=1&teacherid=721&date=".getTodayFor1C();
//$url = "https://web.hmtpk.ru/collegprof/hs/Mobile_app/Timetadle_teacher/?teacherid=";
$schedules = requestServices($url, "mobdummy", "123", null);
//var_dump($groupinfo);
foreach ($schedules as $schedule) {
   // var_dump($schedule);
    foreach ($schedule->items as $schedule_item) {
        $accurateLesson = Array();
        $accurateLesson['id'] = rand();
        $accurateLesson['start_date'] = $schedule_item->date ." ". $schedule_item->time_start;
        $accurateLesson['end_date'] = $schedule_item->date ." ". $schedule_item->time_end;
        $accurateLesson['text'] = "Каб. ".$schedule_item->classRoom." ".$schedule_item->discipline. " группа ". $schedule_item->group;
        $arr_lessons[]= $accurateLesson;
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
?>