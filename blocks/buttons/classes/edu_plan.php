<?php

namespace block_buttons;

use local_cdo_uuc_integration\integration\uuc;

class edu_plan
{
   //const EDU_PLAN_ENDPOINT =  'cdo_eois_Campus/get_eduplan';
    const EDU_PLAN_ENDPOINT =  'campus/student/academic/plan';
    
    public static function getEduPlans($user_id, $markbook) {
        $progress = (new uuc())->request("GET", self::EDU_PLAN_ENDPOINT,
            [
                'query' => [
                    'id' => $user_id,
                    'markbook' => $markbook,
                    'plantype' => true
                ]
            ]
        );
        return json_decode($progress->getBody()->getContents());
    }
}