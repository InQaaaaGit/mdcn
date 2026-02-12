<?php

namespace block_schedule;

use local_cdo_uuc_integration\integration\uuc;

class schedule
{
    const SCHEDULE_ENDPOINT = 'campus/timetable/custom';
    const SCHEDULE_SUBGORUP_ENDPOINT = 'campus/plan/process/subgroups';

    private static function getConfigSchedule() {
        global $CFG;
        return [
            'base_uri' => $CFG->block_schedule_url,
            'auth' => [$CFG->block_schedule_login, $CFG->block_schedule_password],
            'defaults' => [
                'headers' => ['Content-type' => 'application/json'],
            ]
        ];
    }

    public static function getSchedule( $param ) {

        $schedule = (new uuc(self::getConfigSchedule()))->request("GET", self::SCHEDULE_ENDPOINT,
            [
                'query' => $param
            ]
        );
        return json_decode($schedule->getBody()->getContents());
    }

    public static function getSubGroups($param ) {
        $schedule = (new uuc())->request("GET", self::SCHEDULE_SUBGORUP_ENDPOINT,
            [
                'query' => $param
            ]
        );
        return json_decode($schedule->getBody()->getContents());
    }
}