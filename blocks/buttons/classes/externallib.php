<?php

defined('MOODLE_INTERNAL') || die();



class block_buttons_external extends external_api
{
    public static function get_list_certificate_by_user_id_parameters()
    {
        return new external_function_parameters(
            array(
                'user_id' => new external_value(PARAM_TEXT, 'user_id', VALUE_REQUIRED)
            )
        );
    }

    public static function get_list_certificate_by_user_id($user_id)
    {
        global $DB;


        $params = self::validate_parameters(self::get_list_certificate_by_user_id_parameters(),
            array(
                'user_id' => $user_id
            )
        );
        $curl = new integration_1c_general("/GetUsersFileList", "cdo_eois_Campus");
        $curl->send_to_1c($params);
        return 1;
    }

    public static function get_list_certificate_by_user_id_returns()
    {
        new external_multiple_structure(
            new external_single_structure(
                [
                    'id' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED),
                    'name' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                    'list_type_profile' => new external_multiple_structure(
                        new external_single_structure(
                            [
                                'type' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED)
                            ]
                        )
                    )
                ]
            )
        );
    }
}