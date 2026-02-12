<?php
/*ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);*/
#namespace attendance;
#var_dump(__DIR__);
// подключение сторонней бибилотеки - через composer
use Curl\Curl;

class services {

    const hs = "attendance/students";
    const login = "cdo";
    const pass = "bdmRhyrLz43w";
    const ht=1;

    public function get_list_attendance($params) {
        global $CFG_CDO, $CFG;
        require_once $CFG->dirroot.'/CDO/config.php';
       // require_once 'config.php';
        require_once $CFG->dirroot.'/vendor/autoload.php';

        $curl = new Curl();
        #$curl->setBasicAuthentication(self::login, self::pass);
        $curl->setBasicAuthentication($CFG_CDO->hslogin, $CFG_CDO->hspass);
        $curl->setHeader('Content-Type', 'application/json; charset=utf-8;');
        $url = self::url . self::hs . "?" . $params;
        $curl->get($url);

        #  if ($curl->httpStatusCode )
        $response = str_replace("\r\n", NULL, $curl->response);
        $response = preg_replace(
            '/
            ^
            [\pZ\p{Cc}\x{feff}]+
            |
            [\pZ\p{Cc}\x{feff}]+$
            /ux',
            '',
            $response
        );

        return $response;
    }

    public function send_to_1c($params, $service) {
        /*require_once '../../config.php';*/

        global $CFG_CDO, $CFG;
        require_once $CFG->dirroot.'/blocks/schedule/vendor/autoload.php';
        require_once $CFG->dirroot.'/CDO/config.php';
        $curl = new Curl();
        #$curl->setBasicAuthentication(self::login, self::pass);
        $curl->setBasicAuthentication($CFG_CDO->hslogin, $CFG_CDO->hspass);
        $curl->setHeader('Content-Type', 'application/json; charset=utf-8;');
        $url = self::url . $service . "?" . $params;
        $curl->get($url);

        #  if ($curl->httpStatusCode )
        $response = str_replace("\r\n", NULL, $curl->response);
        $response = preg_replace(
            '/
            ^
            [\pZ\p{Cc}\x{feff}]+
            |
            [\pZ\p{Cc}\x{feff}]+$
            /ux',
            '',
            $response
        );

        return $response;
    }

    public function includeProfileData()
    {
        global $CFG, $USER;
        require_once($CFG->dirroot . '/user/profile/lib.php');
        profile_load_data($USER);
    }

    public function getCurrentType()
    {
        global $USER;
        $this->includeProfileData();
        $typelk = json_decode($USER->profile_field_typelk);

        foreach ($typelk as $key => $value) {
            $optionsLK[$value->type] = $value->name;
            if ($value->choosen) {
                $choosenLK = $value;
            }
        }

        return $choosenLK;
    }

    public function getCurrentGB_() {
        global $USER;
        $this->includeProfileData();
        if (empty($USER->profile_field_gradebook)) return null;
        $gb = json_decode($USER->profile_field_gradebook);
        foreach ($gb as $key => $value) {
            $options[$value->code] = $value->name;
            if ($value->priority === 1) {
                return $value;
            }
        }


    }

}