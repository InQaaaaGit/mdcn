<?php

namespace block_buttons\debts;

use core\notification;
use Exception;
use GuzzleHttp\Exception\GuzzleException;
use local_cdo_uuc_integration\integration\uuc;

defined('MOODLE_INTERNAL') || die();

class academic
{
    const DEBTS_ENDPOINT = "campus/student/academic/debts";

    public static function getAcademicDebts($userId, $gradeBook = "")
    {

        try {
            $params = [
                'id' => $userId,
                'markbook' => $gradeBook
            ];

            $debts_academic = (new uuc())->request(
                'GET',
                self::DEBTS_ENDPOINT,
                [
                    'query' => ($params)
                ]
            );
            return json_decode($debts_academic->getBody()->getContents(), true);
        } catch (Exception $e) {
           # throw new \moodle_exception("500");
            notification::error($e->getMessage());
        }

    }
}