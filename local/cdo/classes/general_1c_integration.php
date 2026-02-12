<?php


/*
defined('MOODLE_INTERNAL') || die();*/

namespace local_cdo;

use phpDocumentor\Reflection\Types\Mixed_;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7;

global $CFG;
require_once($CFG->dirroot . "/local/cdo/lib.php");

class integration_1c_general
{
    public $result_code = 0;

    public function __construct($method, $hs, $return_json = true)
    {

        $this->cfg_cdo = get_config("local_cdo");
        $this->method = $method;
        $this->hs = $hs;
        //  $this->client = new \GuzzleHttp\Client();
        $this->return_json = $return_json;

    }

    public function send_to_1c_ver_vanilla($params)
    {
        if (check_required_integration()) {
            $service_params = "?" . http_build_query($params, "", "&");
            $service_1c = curl_init($this->cfg_cdo->config_1c . $this->hs . $this->method . $service_params);
            curl_setopt($service_1c, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($service_1c, CURLOPT_USERPWD, "{$this->cfg_cdo->config_1c_login}:{$this->cfg_cdo->config_1c_password}");

            $result = json_decode(curl_exec($service_1c));
            $s = curl_getinfo($service_1c);
            #var_dump($s["http_code"]);
            $this->result_code=$s["http_code"];
            /*if ($s["http_code"] != 200) {
                throw new \moodle_exception('Код ответа от сервиса ',
                    'class integration_1c_general', '', null, __FILE__ . '/' . __LINE__);
            }*/
            curl_close($service_1c);
            return $result;
        } else {
            throw new \moodle_exception('Не установлены настройки', 'local_cdo_settings', '', null, __FILE__ . '/' . __LINE__);
        }
    }

    public function send_to_1c_ver1($params)
    {

        try {
            $service_result = $this->client->request(
                'GET',
                $this->cfg_cdo->config_1c . $this->hs . $this->method,
                [
                    'headers' => ['Content-Type' => 'application/json'],
                    'auth' => [
                        $this->cfg_cdo->config_1c_login,
                        $this->cfg_cdo->config_1c_password
                    ],
                    'query' => $params
                ]
            )->getBody()->getContents();

            $result = $this->return_json ? json_decode($service_result) : $service_result;

        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $result = Psr7\Message::toString($e->getResponse());
            }

            $result = Psr7\Message::toString($e->getResponse());

        }

        return $result;
    }


    public function send_to_1c($params)
    {

        global $CFG;
        require_once "$CFG->dirroot/CDO/config.php";
        require_once "$CFG->dirroot/vendor/autoload.php";

        global $CFG_CDO;
        $curl = new Curl();
        $curl->setBasicAuthentication($CFG_CDO->hslogin, $CFG_CDO->hspass);
        $curl->setHeader('Content-Type', 'application/pdf; charset=utf-8;');
        $url = self::url_uni . $this->hs . $this->method;
        #var_dump($this->method);
        $curl->get($url, $params);

        return $curl->response;
    }

    public function send_to_1c_post($params)
    {
        #require_once '../../../config.php';
        global $CFG;
        require_once "$CFG->dirroot/CDO/config.php";
        require_once "$CFG->dirroot/vendor/autoload.php";

        global $CFG_CDO;
        $curl = new Curl();
        $curl->setBasicAuthentication($CFG_CDO->hslogin, $CFG_CDO->hspass);
        $curl->setHeader('Content-Type', 'application/pdf; charset=utf-8;');
        $url = self::url . $this->hs . $this->method;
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

}


