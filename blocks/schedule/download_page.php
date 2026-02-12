<?php

require_once(__DIR__ . '/../../config.php');
global $CFG, $USER, $OUTPUT, $DB, $PAGE;
require_once($CFG->dirroot . '/blocks/questionnaire/service_curl.php');
require_once($CFG->dirroot . '/blocks/schedule/lib.php');
require_once($CFG->dirroot . '/CDO/handler.php');
require_login();

if ($USER->id === "1") {
    echo "Зайдите в свой личный кабинет!";
    die;
}

$PAGE->set_context(context_system::instance());
$title = "Скачать посещаемость";

$PAGE->set_title($title);
$PAGE->set_url('/blocks/schedule/download_page.php');
$PAGE->set_heading($title);
$PAGE->set_pagelayout('base');
$PAGE->navbar->add($title, '/blocks/schedule/download_page.php');
$PAGE->requires->js(new moodle_url("js/schedule.js"));
echo $OUTPUT->header();

$mySheet = new exchange_services();
$typelk = $mySheet->getCurrentType();
foreach ($typelk as $key => $value) {
    if ($value->choosen) {
        $choosenLK = $value;
    }
}
if ($choosenLK->type == "teacher" OR is_siteadmin()) {
    $filters_from_1c = json_decode(integration_1c::get_filters());

    $options_faculty = array();
    foreach ($filters_from_1c->faculty as $faculty) {
      #  var_dump($faculty);
        $options_faculty[$faculty->id] = $faculty->value;
    }

} elseif ($choosenLK->type == "student" ) {
    $user = new stdClass();
    $user->user_id = $USER->id;
    $filters_from_1c = json_decode(integration_1c::get_filters($user));
}

$options = array();

foreach ($filters_from_1c->years_edu as $years) {
    if ($years->GUID == "ba87f14f-15e1-11e7-ba9b-00237dcf6128")
    $options[$years->GUID] = $years->name;
}

$options_g = array();
/*$t = new ArrayObject($filters_from_1c->groups_control);
$t->asort();*/
foreach ($filters_from_1c->groups_control as $groups_control) {
    if ($groups_control->GUID != '4697191c-fb00-11e5-ace4-00237dcf6128')
    $options_g[$groups_control->GUID] = $groups_control->name;
}

if ($choosenLK->type == "teacher") {
    echo html_writer::select($options, "years", "ba87f14f-15e1-11e7-ba9b-00237dcf6128", array('' => 'choosedots'), array("id"=>"edu_year"));
    echo html_writer::select($options_g, "group_period", "", array('' => 'choosedots'), array("id"=>"group_period"));
    echo html_writer::tag("button", "Скачать", array('class'=>'btn btn-primary', "id"=>"download_attendance"));
    echo html_writer::end_tag("button");

} elseif ($choosenLK->type == "student") {

    echo html_writer::select($options, "years", "", array('' => 'choosedots'), array("id"=>"edu_year"));
    echo html_writer::select($options_g, "group_period", "", array('' => 'choosedots'), array("id"=>"group_period"));
    echo html_writer::tag("button", "Скачать", array('class'=>'btn btn-primary', "id"=>"download_attendance_stud"));
    echo html_writer::end_tag("button");
}

if (is_siteadmin()) {
    echo html_writer::select($options, "years", "ba87f14f-15e1-11e7-ba9b-00237dcf6128", array('' => 'choosedots'), array("id"=>"edu_year"));
    echo html_writer::select($options_g, "group_period", "", array('' => 'choosedots'), array("id"=>"group_period"));
    echo html_writer::select($options_faculty, "group_period", "", array('' => 'choosedots'), array("id"=>"faculty"));
    echo html_writer::tag("button", "Скачать", array('class'=>'btn btn-primary', "id"=>"download_attendance_admin"));
    echo html_writer::end_tag("button");
}

echo $OUTPUT->footer();
