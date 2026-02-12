<?php

namespace block_buttons\debts;

use core\notification;
use local_cdo_uuc_integration\integration\uuc;

class ebs
{
    const LAN_AUTHORIZATION_ENDPOINT = "https://openapi.e.lanbook.com/1.0/security/autologinUrl?";

    public static function getLanConnection($userObject)
    {
        global $CFG;
        try {
            $headers = array(
                'accept: application/json',
                'x-auth-token: ' . $CFG->block_buttons_lan_token
            );
            $params = new stdClass();
            $params->uid = $userObject->id;
            $params->time = date('YmdHi');
            $params->fio = fullname($userObject);
            $params->email = $userObject->email;
            $debts_academic = (new uuc())->request(
                'GET',
                self::LAN_AUTHORIZATION_ENDPOINT,
                [
                    'query' => ($params)
                ]
            );
            return json_decode($debts_academic->getBody()->getContents(), true);
        } catch (Exception $e) {
            notification::error($e->getMessage());
        }
    }
}