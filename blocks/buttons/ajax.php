<?php
use local_cdo_uuc_integration\utility\helper;
require('../../config.php');
global $USER, $DB, $CFG;
require_once ("lib.php");

$api = optional_param("API", "", PARAM_TEXT);
$ans = $api;

try {
    switch ($api) {
        case 'changeType_lk':
            try {
                require_once ($CFG->dirroot."/user/profile/lib.php");
                $check = optional_param("lk", "", PARAM_TEXT);
                $tlk = $USER->profile_field_typelk;
                $tlk = json_decode($tlk, 256);
                foreach ($tlk as &$lk) {
                    $lk['choosen']=false;
                    if ($lk['type']===$check) {
                        $lk['choosen'] = true;
                    }
                }
                $tlk = json_encode($tlk, 256);
                $USER->profile_field_typelk = $tlk;
                $ans = true;
            } catch (\Throwable $th) {
                $ans = false;
            }

            break;
      
        default:
            $ans = "";
            break;
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
echo $ans;