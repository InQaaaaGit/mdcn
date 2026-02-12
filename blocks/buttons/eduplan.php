<?php

use block_buttons\edu_plan;
use local_cdo_uuc_integration\integration\uuc;
use local_cdo_uuc_integration\utility\helper;

require_once(__DIR__ . '/../../config.php');
global $DB, $PAGE, $CFG, $OUTPUT, $USER;
require_once($CFG->libdir . '/adminlib.php');



require_login();
if ($USER->id === "1") {
    echo "Зайдите в свой личный кабинет!";
    die;
}


$PAGE->set_context(context_system::instance());
$title = "Учебный план";
$PAGE->set_title($title);
$PAGE->set_url('/blocks/buttons/eduplan.php');
$PAGE->set_heading($title);
$PAGE->set_pagelayout('base');
$PAGE->navbar->add($title, '/blocks/buttons/eduplan.php');

$gb = helper::getCurrentGradeBook();


echo $OUTPUT->header();
#if (empty($gb)) {
if (empty(1)) {
    \core\notification::error("Не найдены зачетные книги!");
} else {

    echo html_writer::start_div('container');
    try {
        /*   $params = [
               "id" => $USER->id,
            //   "markbook" => "21278-пд"
               "markbook" => $gb->name
           ];

           $url = 'cdo_eois_Campus/get_eduplan';

               $cl = new uuc();
               $response = $cl->request(
                   'GET',
                   "$url",
                   [
                       'query' => ($params)
                   ]
               );
               $eduplan = json_decode($response->getBody()->getContents());*/
        $eduplan = edu_plan::getEduPlans($USER->id, $gb->name);
    } catch (GuzzleException $e) {
        $response = json_decode($e->getResponse()->getBody(true), true);
        throw new Exception("{$response['message']}", null, null);
    }
    if (!empty($eduplan)) {
        echo $OUTPUT->render_from_template(
            "block_buttons/eduplan/body",
            ["eduplan" => $eduplan->CurriculumEntries]
        );
    } else {
        \core\notification::warning("Ваши учебные планы не найдены");
    }
}
echo $OUTPUT->footer();
