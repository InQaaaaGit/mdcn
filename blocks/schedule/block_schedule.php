<?php

use block_schedule\schedule;
use local_cdo_uuc_integration\utility\helper;

class block_schedule extends block_base
{
    function init()
    {
        global $OUTPUT;
        $date = date('d.m');
        $week = date('W');
        $week = str_replace('0', '', $week);
        $params = new stdClass();
        $params->img = $OUTPUT->image_url('calendar', 'block_schedule');
        $params->date = date('d.m');
        $params->week = $week;
        $this->title = $OUTPUT->render_from_template('block_schedule/title', ['params' => $params]);
    }

    function has_config()
    {
        return true;
    }

    function applicable_formats()
    {
        return array(
            'admin' => true,
            'site-index' => true,
            'course-view' => true,
            'mod' => false,
            'my' => true
        );
    }

    private function get_link_to_attendance()
    {
        global $CFG;
        $output = html_writer::start_tag("a",

            array(
                'href' => $CFG->wwwroot . '/blocks/schedule/download_page.php',
                'class' => 'btn',
                'style' => 'font-size: 16px;  color: #fff; background-color: #377bbe;'
            )
        );
        $output .= "Отчет по посещаемости";
        $output .= html_writer::end_tag("a");
        return $output;
    }

    private function get_link_to_all_schedule()
    {
        global $CFG;
        $output_ = html_writer::start_tag("a",
            array(
                'href' => $CFG->wwwroot . '/blocks/schedule/timetable/timetable.php',
                'class' => 'btn mr-3',
                'style' => 'font-size: 16px;  color: #fff; background-color: #27ae60;'
            )
        );
        $output_ .= "Перейти к полному расписанию";
        $output_ .= html_writer::end_tag("a");
        return $output_;
    }

    public function get_schedule_for_group($period = "week")
    {
        global $USER;
        $gb = helper::getCurrentGradeBook();

        if (!empty($gb)) {
            $group_code = trim($gb->groupcode);
            $markbook = trim($gb->name);
            $param = [
                "id" => $USER->lastnamephonetic,
                "markbook" => $markbook
            ];
            $sub = schedule::getSubGroups($param);
            if (!empty($sub))
                $sub = implode(";", $sub);
            else
                $sub = "";

            $param = [
                "date" => (date("Y-m-d\TH:i:s")),
                "group" => $group_code,
                "period" => $period,
                "subgroup" => $sub
            ];
            return schedule::getSchedule($param);
        }
    }

    public function get_content()
    {

        global $CFG, $USER, $PAGE, $OUTPUT;

        if ($this->content !== NULL) {
            return $this->content;
        }
        if (is_siteadmin()) {
            $this->content = new stdClass;
            $this->content->text = "";
            return $this->content;
        }
        $output_ = "";
        $PAGE->requires->js(new moodle_url("$CFG->wwwroot/blocks/schedule/js/schedule.js"));
        $PAGE->requires->css(new moodle_url("$CFG->wwwroot/blocks/schedule/css/schedule.css"));
        $tlk = helper::getCurrentType();
        $output_ .= $this->get_link_to_all_schedule();
        if ($CFG->block_schedule_use_attendance)
            $output_ .= $this->get_link_to_attendance($output_);
        switch ($tlk->type) {
            case 'student':
                $schedules = $this->get_schedule_for_group();
                break;
            case 'teacher':
                $param = [
                    "date" => (date("Y-m-d\TH:i:s")), // production
                    #"date" => "2021-09-06T08:00:00",
                    #"teacher" => "000074424",
                    "teacher" => $USER->lastnamephonetic,
                    "period" => "week"
                ];
                $schedules = schedule::getSchedule($param);
                break;
            default:
                $this->content = new stdClass;
                $this->content->text = "";

                return $this->content;
        }
        if ($schedules === "error" || empty($schedules) || key_exists("status", $schedules)) {
            $output_ .= html_writer::tag(
                "h3",
                "Расписание на текущую неделю отсутствует! ",
                array('style' => 'width: 100%; font-weight: 700; text-align: left;')
            );
        } else {
            $todayDay = date('w');
            $week_array = array();
            $content_array = array();
            foreach ($schedules as $schedule) {
                if ($CFG->block_schedule_weekortoday ? true : $schedule->order >= $todayDay) {

                    switch ($schedule->order) {
                        case '1':
                            $day = "Понедельник";
                            break;
                        case '2':
                            $day = "Вторник";
                            break;
                        case '3':
                            $day = "Среда";
                            break;
                        case '4':
                            $day = "Четверг";
                            break;
                        case '5':
                            $day = "Пятница";
                            break;
                        case '6':
                            $day = "Суббота";
                            break;
                        case '7':
                            $day = "Воскресенье";
                            break;
                        default:
                            echo "Error";
                            break;
                    }

                    $schedule_week_params = new stdClass();
                    $schedule_week_params->active = '';
                    $schedule_week_params->order = $schedule->order;
                    $schedule_week_params->week = date("d.m.Y", strtotime($schedule->date));
                    $schedule_week_params->day = $day;
                    $schedule_week_params->counter = count($schedule->items);
                    if ((int)$todayDay === (int)$schedule->order) {
                        $schedule_week_params->active = 'active';
                    }
                    $week_array[] = $schedule_week_params;

                    $content = new stdClass();
                    $content->show = '';
                    $content->order = $schedule->order;
                    $content->schedule_table = array();
                    if ((int)$todayDay === (int)$schedule->order) {
                        $content->show = 'show active';
                    }

                    foreach ($schedule->items as $schedule_lessons) {

                        if ($tlk->type === "teacher") {
                            $table_content = new stdClass();
                            $groups_name = join('; ', array_map(function ($g) {
                                return $g->name;
                            }, $schedule_lessons->groups));
                            $groups_str = join('; ', array_map(function ($g) {
                                return $g->id;
                            }, $schedule_lessons->groups));

                            $params_attendance =
                                array(
                                    "discipline" => $schedule_lessons->lesson->discipline->id,
                                    "discipline_name" => $schedule_lessons->lesson->discipline->name,
                                    "control" => $schedule_lessons->lesson->lesson_type->uid,
                                    "date_attendance" => $schedule_lessons->date,
                                    "date_start_attendance" => $schedule_lessons->start_time,
                                    "date_end_attendance" => $schedule_lessons->end_time,
                                    "group_code" => $groups_str,
                                    "order" => $schedule_lessons->order,
                                    "year" => $schedule_lessons->lesson->period_of_study->id,
                                    "start_year" => $schedule_lessons->lesson->period_of_study->start_year,
                                    "end_year" => $schedule_lessons->lesson->period_of_study->end_year,
                                    "semestr_number" => $schedule_lessons->lesson->period_of_study->semestr_number,
                                    "lesson_key" => $schedule_lessons->lesson->lesson_key,
                                    "lesson_replacement_key" => $schedule_lessons->lesson->lesson_replacement_key
                                );

                            if ($CFG->block_schedule_use_attendance) {
                                $a = html_writer::link(
                                    new moodle_url('/blocks/schedule/attendance.php', $params_attendance),
                                    get_string('attendance', 'block_schedule'),
                                    array("class" => "attendance_link")
                                );
                                $table_content->link = $a;
                            }

                            $table_content->schedule_table_time = substr($schedule_lessons->start_time, 0, -3) . ' - ' . substr($schedule_lessons->end_time, 0, -3);
                            $table_content->schedule_table_adress = $schedule_lessons->classrooms[0]->room->name;
                            $table_content->schedule_table_type = $schedule_lessons->lesson->lesson_type->name;
                            $table_content->schedule_table_name = $schedule_lessons->lesson->discipline->name;
                            $table_content->schedule_table_category = "Группа: " . $groups_name;

                            $content->schedule_table[] = $table_content;

                        }
                        else {
                            $table_content = new stdClass();
                            $status = "";
                            if (!empty($res)) {
                                $status = $res[0]->student_attedances->attendance ? '<i class="fas fa-3x fa-check-double" style="color: darkgreen"></i>' : '<i class="fas fa-3x fa-ban" style="color: darkred"></i>';
                            }
                            $sub_names = "";
                            $sub_names .= join('; ', array_map(function ($g) {
                                //if (property_exists($g, "subgroup")) {
                                return $g->subgroup;
                                //  }
                                return "";
                            }, $schedule_lessons->groups));

                            $teachers_name = join('; ', array_map(function ($g) {
                                return $g->name;
                            }, $schedule_lessons->teachers));
                            $gr = join('; ', array_map(function ($g) {
                                return $g->name;
                            }, $schedule_lessons->groups));
                            $table_content->schedule_table_time = substr($schedule_lessons->start_time, 0, -3) . ' - ' . substr($schedule_lessons->end_time, 0, -3);
                            $table_content->schedule_table_adress = $schedule_lessons->classrooms[0]->room->name;
                            $table_content->schedule_table_type = $schedule_lessons->lesson->lesson_type->name;
                            if (!empty ($sub_names)) {
                                $table_content->schedule_table_type = $schedule_lessons->lesson->lesson_type->name . "/Подгруппа " . $sub_names;
                            }
                            $table_content->schedule_table_name = $schedule_lessons->lesson->discipline->name;
                            $table_content->schedule_table_category = $teachers_name;
                            $table_content->schedule_table_att = $status;
                            $table_content->link = $status;
                            $content->schedule_table[] = $table_content;
                        }

                    }

                    $content_array[] = $content;

                }
            }
            $output_ .= $OUTPUT->render_from_template('block_schedule/schedule_week', ['week' => $week_array]);
            $output_ .= $OUTPUT->render_from_template('block_schedule/schedule_content', ['schedule_content' => $content_array]);

        }

        $this->content = new stdClass;
        $this->content->text = $output_;
        return $this->content;
    }
}

