<?php


/*defined('MOODLE_INTERNAL') || die();
*/
/*ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);*/

use Curl\Curl;


class integration_1c_general_
{

    const url_uni = "http://server-1c-01.ssla.ru/test/hs/";
    const url_schedule = "http://server-1c-01.ssla.ru/asr_work/hs/";
    const url_uni4 = "";
    const asr_hslogin = 'online_asr';
    const asr_hspass = 'bag3zi1Vug4pi5';

    public function __construct($method, $hs)
    {
        $this->method = $method;
        $this->hs = $hs;
    }

    public function send_to_1c($params)
    {
        #require_once '../../../config.php';
        global $CFG;
        require_once "$CFG->dirroot/CDO/config.php";
        require_once "$CFG->dirroot/blocks/schedule/vendor/autoload.php";

        global $CFG_CDO;
        $curl = new Curl();
        $curl->setBasicAuthentication(self::asr_hslogin, self::asr_hspass);
        $curl->setHeader('Content-Type', 'application/json; charset=utf-8;');
        $url = self::url_uni . $this->hs . $this->method;
        #var_dump($this->method);
        $curl->get($url, $params);

        return $curl->response;
    }

    public function send_to_1c_schedule($params)
    {
        #require_once '../../../config.php';
        global $CFG;
        require_once "$CFG->dirroot/CDO/config.php";
        require_once "$CFG->dirroot/blocks/schedule/vendor/autoload.php";

        global $CFG_CDO;
        $curl = new Curl();
        #$curl->
        $curl->setBasicAuthentication($CFG_CDO->asr_hslogin, $CFG_CDO->asr_hspass);
        $curl->setHeader('Content-Type', 'application/json; charset=utf-8;');
        $url = self::url_schedule . $this->hs . $this->method;
        #var_dump($this->method);
        $curl->get($url, $params);
        #var_dump($curl->curlErrorMessage);
        if ($curl->errorCode) {

        }
        return $curl->response;
    }

    public function send_to_1c_post($params)
    {
        #require_once '../../../config.php';
        global $CFG;
        require_once "$CFG->dirroot/CDO/config.php";
        require_once "$CFG->dirroot/blocks/schedule/vendor/autoload.php";

        global $CFG_CDO;
        $curl = new Curl();
        $curl->setBasicAuthentication($CFG_CDO->hslogin, $CFG_CDO->hspass);
        #$curl->setHeader('Content-Type', 'application/pdf; charset=utf-8;');
        $url = self::url_uni . $this->hs . $this->method;
        #var_dump($this->method);
        $curl->post($url, $params);

        return $curl->response;
    }

    public function send_to_1c_uni4($params)
    {
        #require_once '../../../config.php';
        global $CFG;
        require_once "$CFG->dirroot/CDO/config.php";
        require_once "$CFG->dirroot/vendor/autoload.php";

        global $CFG_CDO;
        $curl = new Curl();
        $curl->setBasicAuthentication($CFG_CDO->hslogin, $CFG_CDO->hspass);
       # $curl->setHeader('Content-Type', 'application/pdf; charset=utf-8;');
        $url = self::url_uni4 . $this->hs . $this->method;


        $curl->get($url, $params);

        return $curl->response;
    }
    public function send_to_1c_uni4_post($params)
    {
        #require_once '../../../config.php';
        global $CFG;
        require_once "$CFG->dirroot/CDO/config.php";
        require_once "$CFG->dirroot/vendor/autoload.php";

        global $CFG_CDO;
        $curl = new Curl();
        $curl->setTimeout(600);
        $curl->setBasicAuthentication($CFG_CDO->hslogin, $CFG_CDO->hspass);
       # $curl->setHeader('Content-Type', 'application/pdf; charset=utf-8;');
        $url = self::url_uni4 . $this->hs . $this->method;


        $curl->post($url, $params);
        $curl->error;

        if ($curl->error) {
            return json_encode($curl->errorMessage);
        }
        return $curl->response;
    }

    
    public static function InsertFilters($params)
    {

        require_once '../../config.php';
        global $CFG;
        require_once "$CFG->dirroot/CDO/config.php";
        require_once '../../vendor/autoload.php';

        global $CFG_CDO;
        $curl = new Curl();
        $curl->setBasicAuthentication($CFG_CDO->hslogin, $CFG_CDO->hspass);
        $curl->setHeader('Content-Type', 'application/json; charset=utf-8;');
        $url = self::url_uni  . self::InsertFilters;
        $curl->post($url, $params);
        $response = str_replace("\r\n", NULL, json_encode($curl->response, 256));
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

}


