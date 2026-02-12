<?php

require_once(__DIR__ . '/../../config.php');
global $DB, $PAGE, $OUTPUT, $USER, $CFG;

require_once($CFG->dirroot . '/blocks/buttons/lib_integration.php');

require_login();

$PAGE->set_context(context_system::instance());
$title = /*"Ведомости";*/
    get_string("sheet", "block_buttons");
$PAGE->set_title($title);
$PAGE->set_url('/blocks/buttons/grade_sheet.php');
$PAGE->set_heading($title);
$PAGE->requires->js(new moodle_url('js/grade_sheet.js'));
$PAGE->set_pagelayout('base');
$PAGE->navbar->add($title, '/blocks/buttons/grade_sheet.php');

$user_id = new stdClass();
$user_id->user_id = 225;
$integration_1c = new integration_1c_general("/GetListSheet", "cdo_eois_Campus");
$grade_sheets = $integration_1c->send_to_1c(http_build_query($user_id, "", "&"));
var_dump($grade_sheet);
echo "<style>.row {padding: 0 !important; } </style>";
echo $OUTPUT->header();
echo html_writer::start_div('container');

if (!empty($grade_sheets)) {
    $options = array();
    $i = 1;
    foreach ($grade_sheets as $grade_sheet) {
        $newarr = array();
        foreach ($grade_sheet->systemgrade as $systemgrade) {

            if ($systemgrade->grade !== "Не допущен")
                $newarr[$systemgrade->GUID] = $systemgrade->grade;
        }
        $i++;
        $options[$grade_sheet->GUID] = $newarr;
    }

    foreach ($grade_sheets as $sheet) {

        $sheet->teachers_table = "";
        $show_agreed = false; // Признак отрисовки согласованности ведомости для комиисионных ведомостей
        $hidden_end = true; // Признак отрисовки кнпоки "закрыть ведомость"
        $i_chairman = false;
        // Проверяем тип ведомости. если это комиссионая - делаем нужный интерфейс.
        if ($sheet->typeCode !== $CFG->block_buttons_chairman) {
            // Признак отрисовки согласованности ведомости
        } else {
            $i_chairman = false; // Признак председателя
            $all_agreed = false; // признак согласованности ведомости
            $a = 0; // Итератор
            $count_agreeds = count($sheet->teachers); // Количество преподавателей в ведомости

            //Проверяем количество согласовавших ведомость
            foreach ($sheet->teachers as $teacher) {
                if ($teacher->agreed) {
                    $a++;
                }
                // Проверка является ли текущий пользователь председателем - для дальнейшего построения интерфейса
                if ($teacher->CODE == $USER->lastnamephonetic && $teacher->chairman) {
                    $i_chairman = true;
                }
            }
            // Если ведомость согласовали все преподы кроме председателя - для дальнейшего построения интерфейса
            if ($a === $count_agreeds - 1 || $a === $count_agreeds) {
                $all_agreed = true;
            }

            if (!$i_chairman) {
                $show_agreed = true;
                $hidden_end = false;
            } elseif ($i_chairman && !$all_agreed) {
                $hidden_end = false;
            }

            // отрисовываем таблицу с членами комиссии
            $table_teachers = new html_table();
            $table_teachers->id = "tables_teachers";
            $table_teachers->attributes = array('class' => 'table table-bordered table-striped');
            $table_teachers->head = array("Члены комиссии:", "Согласовано");
            $table_teachers->align = array('left', 'center');

            foreach ($sheet->teachers as $teacher) {
                if (!$teacher->chairman) {
                    $chairman = $teacher->chairman ? " (председатель)" : "";
                    $agreed = $teacher->agreed ? "Согласовано" : "Не согласовано";
                    $agreed = $teacher->chairman ? "" : $agreed;
                    $table_teachers->data[] = array($teacher->FIO . $chairman, $agreed);
                } else {
                    $chairman_fio = $teacher->FIO;
                }
            }

            $sheet->teachers_table = "<b>Председатель комиссии:</b> <br> {$chairman_fio} " . html_writer::table($table_teachers);

        }

        //Для каждой ведомости определяем таблицу со студентами и риусем ее
        $table_students = new html_table();
        $table_students->id = $sheet->GUID;
        $table_students->attributes = array('class' => 'grade-table w-100');
        if (json_decode($sheet->have_tema)) {
            $table_students->head = array("ФИО студента", "Зачетная книга", "Отметка", "Поставил отметку", "<div style='color: red'>Темы курсовых работ</div>");
        } else
            $table_students->head = array("ФИО студента", "Зачетная книга", "Отметка", "Поставил отметку");
        $table_students->align = array('left', 'center', 'left', 'center');

        $count_students = count($sheet->students);

        $sheet->end = $hidden_end;
        $sheet->agreed = $show_agreed;

        foreach ($sheet->students as $value) {

            $who = html_writer:: tag('i', $value->teach_fio, array()); //Преподаватель который выставил оценку
            $disabled = 0; // Признак блокирования
            $course_work_disable = ""; // Признак блокирования курсовой


            $k = 0;
            $ij = 0;
            if ($sheet->typeCode !== $CFG->block_buttons_chairman) {
                if (
                (
                    ($USER->id != $value->teach && $value->Grade !== '00000000-0000-0000-0000-000000000000')
                    &&
                    ($USER->lastnamephonetic != $value->teach && $value->Grade !== '00000000-0000-0000-0000-000000000000'))

                ) {
                    $disabled = 1;
                    $course_work_disable = 'd-none';
                }
            } else {
               #var_dump($i_chairman);
                if (!$i_chairman) {
                    $disabled = 1;
                    $course_work_disable = 'd-none';
                }
            }


            //Если GUID оценки совпадает с внесенным в настройки GUIDом оценки "Не допущен" - сообщить об этом преподавателю
            if ($value->Grade === $CFG->block_buttons_not_admitted_GUID) {
                $select = html_writer:: tag('b', 'Не допущен');
                $course_work_disable = 'd-none';
            } else {
                $select = html_writer::select(
                    $options[$sheet->GUID],
                    "grade",
                    $value->Grade,
                    array('' => ''),
                    array(
                        'attr-guid-sheet' => $sheet->GUID,
                        'attr-guid-student' => $value->GUID,
                        'null' => 'es' . $k,
                        'id' => "selects" . $k++,
                        'class' => 'selectjs select-arrows-blue',
                        'disabled' => $disabled
                    )
                );
            }

            //ЕСли ведомость имеет вид контроля курсовые работы - предоставляем возможность вносить названия курсовых
            if (json_decode($sheet->have_tema)) {
                $d = $disabled ? 'disabled' : '';
                $answer_html = "
                     <label class='{$course_work_disable}'>
                        <span>Введите тему курсовой</span>
                        <textarea id='c_{$value->GUID}' {$d} >{$value->coursework}</textarea>
                        <button 
                            id='send_coursework' {$d} 
                            attr-guid-sheet='{$sheet->GUID}' 
                            attr-guid-student='{$value->GUID}'
                            class='btn btn-info w-100 send_coursework' 
                            value='{$value->GUID}'>
                            Отправить тему
                        </button>
                     </label>
                ";
                $textarea = html_writer::tag("input", "", array("id" => $value->GUID, "value" => $value->coursework));
                $table_students->data[] = array($value->FIO, $value->gradebook, $select, $who, $answer_html);
            } else
                $table_students->data[] = array($value->FIO, $value->gradebook, $select, $who);

            $sheet->table_students = html_writer::table($table_students);

        }
    }

    echo $OUTPUT->render_from_template("block_buttons/gradeSheet", array("sheets" => $grade_sheets));
} else {
    \core\notification::error("Открытые ведомости отсутствуют");
}
echo html_writer::end_div();
echo $OUTPUT->footer();
