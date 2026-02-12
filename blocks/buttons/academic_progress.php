<?php

use block_buttons\academic_progress;
use local_cdo_uuc_integration\utility\helper;

require_once(__DIR__ . '/../../config.php');
global $CFG, $USER, $OUTPUT, $DB, $PAGE;

require_login();
$redirect = optional_param("own", true, PARAM_BOOL);
$title = "Успеваемость";
$PAGE->set_context(context_system::instance());
$PAGE->set_title($title);
$PAGE->set_url('/blocks/buttons/academic_progress.php');
$PAGE->set_heading($title);
$PAGE->set_pagelayout('base');
$PAGE->navbar->add($title, '/blocks/buttons/academic_progress.php');

echo $OUTPUT->header();

$user_id = new stdClass();
if (!$redirect) {
    $id = required_param("user_id", PARAM_INT);
    $gb = required_param("gb", PARAM_TEXT);
    $user_id->id = $id;
    $user_id->user_id = $id;
    $user_id->markbook = $gb;
} else {
    $user_id->id = $USER->lastnamephonetic;
    $user_id->markbook = "";
    $gb = helper::getCurrentGradeBook();
}

$progress = academic_progress::getAcademicProgressByMarkbook($USER->id, $gb->name);

/*$integration_1c = new integration_1c_general("/progress", "campus/student/academic");
#$progress = (json_decode($services->getAcademicProgress($user_id)));
$progress = json_decode(
    $integration_1c->send_to_1c(http_build_query($user_id, "", "&"))
);*/

/*$clean_progress = $progress;*/

if (isset($progress) && !empty($progress)) {

    $countsemesters = count($progress);
    $i = 1;
    $j = 1;
    if (!$redirect) {
        $profile_needed = (profile_user_record($id));
        $user = $DB->get_record('user', array('id' => $id));
        $s = "$user->lastname $user->firstname - Зачетная книга: $gb";
        echo html_writer::tag("h2", $s);
    }
    $i = 0;
    foreach ($progress as $item => $value) {

        if (
            $value->type === 1
            /*trim($value->semester_name) == "Текущая аттестация"
            ||
            trim($value->semester_name) == "Внутренняя аттестация"*/
        ) {

            array_splice($progress, $item - $i, 1, NULL);
            $i++;
        }

    }
    foreach ($progress as $item => $progresssemeseters) {

        $progresssemeseters->first = "";
        if ($item === count($progress) - 1)
            $progresssemeseters->first = "active";

        if ($progresssemeseters->semester_name != "Внутренняя аттестация"
            && $progresssemeseters->semester_name != "Текущая аттестация") {

            $table = new html_table();
            $table->id = "att" . $progresssemeseters->semester;
            $table->attributes = array('class' => 'academic-table');
            $table->head = array("Дисциплина", "Дата сдачи", "Вид контроля", "Отметка", "Пересдача", "Преподаватель");
            #$table->align = array('center', 'center', 'center', 'center', 'center');
            foreach ($progresssemeseters->attestation as $value) {
                $html_mark = $value->mark;
                if ($value->mark === "Зачтено") {
                    $html_mark = '<span class="d-flex align-items-center">
                                    <svg class="mr-1" width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                      <circle cx="9.5" cy="9.5" r="9.5" fill="#27AE60"/>
                                      <rect x="8.59961" y="11.7544" width="8.13789" height="0.913326" rx="0.456663"
                                            transform="rotate(-45 8.59961 11.7544)" fill="white"/>
                                      <rect x="5.68164" y="7.55664" width="5.93662" height="0.913326" rx="0.456663"
                                            transform="rotate(45 5.68164 7.55664)" fill="white"/>
                                    </svg>
                                    Зачтено
                                    </span>';
                } elseif ($value->mark === "Не зачтено") {
                    $html_mark = '<span class="d-flex align-items-center">
                                    <svg class="mr-1" width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                            d="M19 9.5C19 14.7467 14.7467 19 9.5 19C4.25329 19 0 14.7467 0 9.5C0 4.25329 4.25329 0 9.5 0C14.7467 0 19 4.25329 19 9.5Z"
                                            fill="#EB5757"/>
                                    <path
                                            d="M6.03873 12.8047C5.86039 12.6264 5.86039 12.3372 6.03873 12.1589L12.1587 6.03893C12.337 5.86059 12.6262 5.86059 12.8045 6.03893C12.9829 6.21727 12.9829 6.50641 12.8045 6.68475L6.68455 12.8047C6.50621 12.9831 6.21707 12.9831 6.03873 12.8047Z"
                                            fill="white"/>
                                    <path
                                            d="M12.5758 12.5755C12.3975 12.7539 12.1084 12.7539 11.93 12.5755L6.26846 6.91395C6.09012 6.73562 6.09012 6.44647 6.26846 6.26814C6.4468 6.0898 6.73594 6.0898 6.91428 6.26814L12.5758 11.9297C12.7542 12.108 12.7542 12.3972 12.5758 12.5755Z"
                                            fill="white"/>
                                    </svg>
                                    Не зачтено
                                   </span>';
                }
                $value->mark = $html_mark;
                if ($value->retake) {
                    $retake = "Была пересдача";
                } else {
                    $retake = "";
                }
                $teacher_echo = "";
                foreach ($value->teacher as $teacher) {
                    $teacher_echo .= $teacher->name . "<br>";
                }

                if (property_exists($progresssemeseters, "have_tema")) {

                    if (!$progresssemeseters->have_tema) {
                        $table->data[] = array($value->discipline->name, date("d.m.Yг.", strtotime($value->date)), $value->type_control, $value->mark, $retake, $teacher_echo);
                    } else
                        $table->data[] = array($value->discipline->name, date("d.m.Yг.", strtotime($value->date)), $value->type_control, $value->mark, $retake, $teacher_echo, $value->coursework);

                }
                $table->data[] = array($value->discipline->name, date("d.m.Yг.", strtotime($value->date)), $value->type_control, $value->mark, $retake, $teacher_echo);

            }

            if (property_exists($progresssemeseters, "have_tema")) {
                if ($progresssemeseters->have_tema) {
                    $table->head . push("Тема работы");
                }
            }

            $j++;
            $progresssemeseters->table_progress = html_writer::table($table);
        }

    }
    echo $OUTPUT->render_from_template(
        "block_buttons/academic_progress_template",
        ["progress" => $progress]
    );
} else {
    echo "Ваша успеваемость не найдена!";
}


echo $OUTPUT->footer();
