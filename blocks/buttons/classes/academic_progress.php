<?php

namespace block_buttons;

use local_cdo_uuc_integration\integration\uuc;

class academic_progress
{
    const ACADEMIC_PROGRESS_ENDPOINT = "campus/student/academic/progress";

    public static function getAcademicProgressByMarkbook($user_id, $markbook) {
        $progress = (new uuc())->request("GET", self::ACADEMIC_PROGRESS_ENDPOINT,
            [
                'query' => [
                    'id' => $user_id,
                    'markbook' => $markbook

                ]
            ]
        );
        return json_decode($progress->getBody()->getContents());
    }
}