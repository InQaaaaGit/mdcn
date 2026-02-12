<?php

namespace local_cdo_uuc_integration\utility;

use core\notification;
use DateTime;
use Exception;

class helper
{

    public static function parseDateToOutput($date, $format = "d-m-Y H:i:s")
    {
        return (new DateTime($date))->format($format);
    }

    /**
     * @throws Exception
     */
    public static function getCurrentType()
    {
        global $USER;
        profile_load_data($USER);
        if (!property_exists($USER, "profile_field_typelk")) {
            throw new Exception("Дополнительное поле \"Тип личного кабинета\" не создан в системе");
        }
        $type = json_decode($USER->profile_field_typelk);
        $chosenType = "";
        if (!is_array($type)) {
            throw new Exception("Не установлен вид личного кабинета");
            #notification::warning("Не установлен вид личного кабинета");
        } else {

            foreach ($type as $key => $value) {

                $optionsLK[$value->type] = $value->name;

                if ($value->choosen) {
                    $chosenType = $value;
                }
            }

        }
        $chosenType->listType = $optionsLK;
        return $chosenType;
    }

    public static function getCurrentGradeBook()
    {
        global $USER;
        profile_load_data($USER);
        if (!property_exists($USER, "profile_field_gradebook")) {
            throw new Exception("Дополнительное поле \"Зачетные книги\" не создан в системе");
        }
        $chosen = "";
        $gb = json_decode($USER->profile_field_gradebook);
        if (!is_array($gb)) {
            throw new Exception("Не установлен вид личного кабинета");
        } else {
            foreach ($gb as $value) {
                if ($value->priority === 1) {
                    $chosen = $value;
                }
            }
        }
        return $chosen;
    }

    public static function getListTypes()
    {
        foreach ($typelk as $key => $value) {


            if ($value->choosen) {
                $choosenLK = $value;
            }
        }
    }

}