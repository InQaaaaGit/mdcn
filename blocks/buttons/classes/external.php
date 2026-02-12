<?php

namespace block_buttons;
defined('MOODLE_INTERNAL') || die();

require_once("$CFG->libdir/externallib.php");
require_once("$CFG->dirroot/blocks/buttons/lib_integration.php");

use external_api;
use external_function_parameters;
use external_multiple_structure;
use external_single_structure;
use external_value;

class external extends external_api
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
        global $DB, $CFG;

        require_once("$CFG->dirroot/blocks/buttons/lib_integration.php");
        $params = self::validate_parameters(self::get_list_certificate_by_user_id_parameters(),
            array(
                'user_id' => $user_id
            )
        );
        $curl = new \integration_1c_general("/GetUsersFileList", "cdo_eois_Campus");
        $response = $curl->send_to_1c($params);
        if (property_exists($curl, 'error')) {
            throw new \RuntimeException($curl->errorCode . $curl->errorMessage);
        }
        return $response;
    }

    public static function get_list_certificate_by_user_id_returns()
    {
        return new external_multiple_structure(
            new external_single_structure(
                [
                    'id' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED),
                    'description' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                    'extention' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                    'file_type' => new external_single_structure(
                        [
                            'id' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED),
                            'description' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED)
                        ]
                    )
                ]
            )
        );
    }

    public static function get_file_binary_parameters()
    {
        return new external_function_parameters(
            array(
                'file_id' => new external_value(PARAM_TEXT, 'id', VALUE_REQUIRED)
            )
        );
    }

    public static function get_file_binary($id)
    {
        global $CFG;
        $params = self::validate_parameters(self::get_file_binary_parameters(),
            array(
                'file_id' => $id
            )
        );
        require_once("$CFG->dirroot/blocks/buttons/lib_integration.php");
        $curl = new \integration_1c_general("/GetFileBinary", "cdo_eois_Campus");
        $response = $curl->send_to_1c($params);
        if ($curl->error) {
            throw new \RuntimeException($curl->errorCode . $curl->errorMessage);
        }
        return $response;

    }

    public static function get_file_binary_returns()
    {
        #return null;
    }

    public
    static function change_type_profile_parameters()
    {
        return new external_function_parameters(
            [

            ]
        );
    }

    public
    static function change_type_profile()
    {

    }

    public
    static function change_type_profile_returns()
    {
        return null;

    }

}