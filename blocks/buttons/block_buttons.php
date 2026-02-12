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
use block_buttons\ebs;
use core\notification;
use Lan\Ebs\Sdk\Client;
use Lan\Ebs\Sdk\Security;
use local_cdo_uuc_integration\integration\uuc;
use local_cdo_uuc_integration\utility\helper;

/**
 * Login block
 *
 * @package   block_login
 * @copyright 1999 onwards Martin Dougiamas  {@link http://moodle.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_buttons extends block_base
{

    function init()
    {
        $this->title = 'Личный кабинет';
    }

    function has_config()
    {
        return true;
    }

    function applicable_formats()
    {
        return array(
            'admin' => false,
            'site-index' => false,
            'course-view' => false,
            'mod' => false,
            'my' => true
        );
    }

    private function get_MARQSQL()
    {

        #  return html_writer::tag("a", "Электронная библиотека", array('id' => 'megapro', 'href' => 'http://lib.ulsu.ru/MegaPro/Web/', 'class' => 'btn btn-success', 'style' => 'width:100%; background-color: #7fc5c5;', 'target' => '_blank'));
        return null;
    }

    private function get_uright()
    {

        global $USER, $CFG;
        if (!$CFG->block_buttons_uright_visible) {
            return "";
        }
        $pid = $CFG->block_buttons_uright_pid;
        $token = $CFG->block_buttons_uright_token;
        $time = time();
        $sign = md5($pid . ":" . $USER->email . ":" . $token . ":" . $time);
        # $url = "https://biblio-online.ru/login/partner?pid=$pid&email=$USER->email&fname=$USER->firstname&lname=$USER->lastname&time=$time&sign=$sign";
        $moodle_url = new moodle_url('https://biblio-online.ru/login/partner',
            [
                'pid' => $pid,
                'email' => $USER->email,
                'fname' => $USER->firstname,
                'lname' => $USER->lastname,
                'time' => $time,
                'sign' => $sign
            ]
        );
        return html_writer::tag("a", get_string("uright", "block_buttons"),
            array(
                'href' => $moodle_url->out(false),
                'class' => 'btn btn-success w-100 mb-1',
                'style' => 'background: ' . $CFG->block_buttons_uright_color,
                'target' => '_blank'
            )
        );
    }

    private function get_ebsLan()
    {
        global $USER, $CFG;
        if (!$CFG->block_buttons_lan_visible) {
            return "";
        }
        //check required files: vendor/install composer dependencies
        if (file_exists(__DIR__ . "/ebs_lan.php" || is_dir(__DIR__ . "/vendor"))) {
            notification::error("Не найден файл переадресации, обновите плагин");
        } else {
            $link = (new moodle_url("/blocks/buttons/ebs_lan.php", ['ebs' => 'lan']))->out();
            return html_writer::tag("a", get_string("uright", "block_buttons"),
                array('href' => $link, 'class' => 'btn btn-success w-100 mb-1', 'target' => '_blank'));
        }
    }

    private function get_consultStud()
    {
        global $USER, $CFG;

        if (!$CFG->block_buttons_consultingstudent_visible) {
            return "";
        }

        if (file_exists(__DIR__ . "/ebs_lan.php" || is_dir(__DIR__ . "/vendor"))) {
            notification::error("Не найден файл переадресации, обновите плагин");
        } else {
            $link = (new moodle_url("/blocks/buttons/ebs_lan.php", ['ebs' => 'consult_student']))->out();
            return html_writer::tag("a", "ЭБС КОНСУЛЬТАНТ СТУДЕНТА",
                array('href' => $link, 'class' => 'btn btn-success w-100 mb-1', 'target' => '_blank'));
        }

        return null;
    }

    private function get_IPRBooks($ut = 4)
    {
        global $USER, $CFG;

        if ($CFG->block_buttons_IPR_visible) {
            return "";
        }

        $time = date('YmdHis');
        $secret_key = $CFG->block_buttons_IPR_token;
        $domain = $CFG->block_buttons_IPR_domain;
        $sign = md5($USER->id . $secret_key . $time);

        $url = "http://www.iprbookshop.ru/autologin?domain=$domain&uid=$USER->id&time=$time&sign=$sign&name=$USER->firstname&lastname=$USER->lastname&email=$USER->email&mname=$USER->middlename&ut=$ut";

        return html_writer::tag("a", "ЭБС IPR BOOKS",
            array('href' => $url, 'class' => 'btn btn-success w-100 mb-1', 'target' => '_blank'));


    }

    private function get_znanium()
    {
        global $USER, $CFG;
        if ($CFG->block_buttons_Znanium_visible) {
            return "";
        }
        $time = date('YmdHis');
        $token = $CFG->block_buttons_Znanium_token;
        $domain = $CFG->block_buttons_Znanium_domain;
        $tokenmd5 = md5($domain . $USER->id . $time . $token);
        $url = "https://new.znanium.com/site/sso?domain=$domain&username=$USER->id&gmt=$time&token=$tokenmd5&email=$USER->email&lname=$USER->lastname&fname=$USER->firstname";
        return html_writer::tag("a", "ЭБС Znanium.com",
            array('href' => $url, 'class' => 'btn btn-success w-100 mb-1', 'target' => '_blank'));

    }

    private function get_biblioclub($userType = 5)
    {
        global $USER, $CFG;

        if (!$CFG->block_buttons_biblioclub_visible) {
            return "";
        }
        $domain = $CFG->block_buttons_biblioclub_domain;
        $user_id = $USER->id;
        $time = time();
        $sign = md5($user_id . trim($CFG->block_buttons_biblioclub_secret_key) . $time);
        $moodle_url = new moodle_url("https://biblioclub.ru/index.php",
            [
                'page' => 'main_ub',
                'action' => 'auth_for_org',
                'domain' => $domain,
                'user_id' => $user_id,
                'login' => $USER->username,
                'time' => $time,
                'sign' => $sign,
                'first_name' => $USER->firstname,
                'last_name' => $USER->lastname,
                'type' => $userType
            ]
        );
        return html_writer::tag("a", "ЭБС Университетская библиотека",
            array('href' => $moodle_url->out(false), 'class' => 'btn btn-success w-100 mb-1', 'target' => '_blank'));
    }

    public function get_content()
    {

        global $CFG, $USER, $PAGE, $OUTPUT;

        if ($this->content !== NULL) {
            return $this->content;
        }

        $typelk = helper::getCurrentType(); //get type user profile (pos. student, teacher, etc.)
        $PAGE->requires->js(new moodle_url($CFG->wwwroot . '/blocks/buttons/js/changeGB.js'));
        $uright["ebs_item"] = $this->get_uright();
        $lan["ebs_item"] = $this->get_ebsLan();
        $consultStudent["ebs_item"] = $this->get_consultStud();
        $IPR["ebs_item"] = $this->get_IPRBooks($typelk->type === "teacher" ? 3 : 1);
        $znanium["ebs_item"] = $this->get_znanium();
        $marq["ebs_item"] = $this->get_MARQSQL();
        $biblioclub["ebs_item"] = $this->get_biblioclub($typelk->type === "teacher" ? 5 : 6);
        $ebs = [
            $uright, $lan, $consultStudent, $IPR, $znanium, $biblioclub
        ];
        #$typelk->type = "student"; //TODO replace
        $selectLK = "";
        $services = [];
        if (count($typelk->listType) > 1) {
            $selectLK = html_writer::select(
                $typelk->listType,
                "lk",
                $typelk->type,
                null,
                array('id' => 'typelk', 'style' => 'background-color:#bce8b3', 'class' => 'w-100 mb-1'));
            $selectLK = $selectLK . "<br>";
        }

        $spanLK['service'] = html_writer::div("Тип личного кабинета:<br> " . $typelk->name,
                "text-center",
                array("style" => "font-style: italic; font-weight: 700;")) . $selectLK;

        $services[] = $spanLK;
        $debtsLink = html_writer::tag("a", "Задолженности",
            array(
                'href' => '/blocks/buttons/debts.php',
                'class' => 'btn btn-danger w-100 mb-1'
            ));
        $debts['service'] = $debtsLink;


        switch ($typelk->type) {
            case "student":
                $eduPlanLink = html_writer::tag("a", "Учебный план",
                    array(
                        'href' => '/blocks/buttons/eduplan.php',
                        'class' => 'btn btn-success w-100 mb-1'
                    ));
                $academicProgressLink = html_writer::tag("a", "Успеваемость",
                    array(
                        'href' => '/blocks/buttons/academic_progress.php',
                        'class' => 'btn btn-success w-100 mb-1'
                    ));
                $progress['service'] = $academicProgressLink;
                $plan['service'] = $eduPlanLink;
                $services[] = $debts;
                $services[] = $progress;
                $services[] = $plan;

                break;
            case "teacher":
                $services[] = $debts;
                break;
            default:
                # $services = [];
                break;
        }

        $output = $OUTPUT->render_from_template("block_buttons/main",
            [
                "ebs" => $ebs,
                "services" => $services
            ]
        );

        $user_id = new stdClass();
        $user_id->user_id = $USER->id;

        $this->content = new stdClass;
        $this->content->text = $output;

        return $this->content;

    }
}

