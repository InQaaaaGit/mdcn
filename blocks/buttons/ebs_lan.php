<?php

use core\output\notification;
use Lan\Ebs\Sdk\Client;
use Lan\Ebs\Sdk\Security;
use local_cdo_uuc_integration\integration\uuc;
use const local_cdo_uuc_integration\integration\uuc;

require_once(__DIR__ . '/../../config.php');
require_login();
$ebs = required_param("ebs", PARAM_TEXT);
global $USER, $CFG;

switch ($ebs) {
    case "lan":
        //we need this for from instructions
        // https://github.com/spb-lan/ebs-sdk#%D0%90%D0%B2%D1%82%D0%BE%D1%80%D0%B8%D0%B7%D0%B0%D1%86%D0%B8%D1%8F-%D0%BF%D0%BE-%D0%BA%D0%BE%D0%B4%D1%83
        require_once($CFG->dirroot . '/blocks/buttons/vendor/autoload.php');
        $token = $CFG->block_buttons_lan_token;
        $client = new Client($token);
        $security = new Security($client);
        try {
            $link = $security->getAutologinUrl(
                $USER->id,
                fullname($USER),
                $USER->email
            );
            redirect($link,
                "Вы будете перенаправлены в ЭБС ЛАНЬ",
                0,
                notification::NOTIFY_INFO
            );
        } catch (Exception $e) {
            $redirectMessage = "Сгенерировать ссылку для автологина в ЭБС Лань не удалось (' . $e->getMessage() . ')";
            redirect("/my", $redirectMessage, 0, notification::NOTIFY_ERROR);
        }
        break;
    case "consult_student":
        $lname = base64_encode($USER->lastname);
        $fmname = base64_encode($USER->firstname . " " . $USER->middlename);
        $url = "http://www.studentlibrary.ru/";
        $uri = "cgi-bin/mb4x?usr_data=gdaccessdata(shell,seamless_access($USER->id,$CFG->block_buttons_consultingstudent_org,$CFG->block_buttons_consultingstudent_agr,ru,$lname,$fmname,,$USER->email))";
        $link = (new uuc
        (
            [
                'base_uri' => $url,
                'defaults' => [
                    'headers' => ['Content-type' => 'application/xml'],
                ]
            ]
        ))->get($uri);
        $xml_body = ($link->getBody()->getContents());
        $xml_link = new SimpleXMLElement($xml_body);
        redirect(trim($xml_link->url), "Перенаправление на консультант студента", 0, notification::NOTIFY_INFO);
        break;
    default:
        redirect("/my",
            "Вы были переадресованы т.к. не можете напрямую вызывать эту страницу",
            0,
            notification::NOTIFY_ERROR
        );
        break;
}
