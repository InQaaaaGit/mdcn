<?php

// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * External Web Service Template
 *
 * @package    localwstemplate
 * @copyright  2011 Moodle Pty Ltd (http://moodle.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die;

use \local_cdo\integration_1c_general;

require_once("$CFG->libdir/externallib.php");
require_once("$CFG->libdir/filelib.php");


class local_cdo_external extends external_api
{


    public static function enrol_cohort_parameters()
    {
        return new external_function_parameters(
            array(
                'courseid' => new external_value(PARAM_TEXT, 'courseid', VALUE_REQUIRED),
                'cohortid' => new external_value(PARAM_TEXT, 'cohortid', VALUE_REQUIRED)
            )
        );
    }

    public static function enrol_cohort_returns()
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

    public static function enrol_cohort($courseid, $cohortid, $namecohort = "")
    {

        /*$courseid = optional_param("courseid", "", PARAM_INT);
        $cohortid = optional_param("cohortid", "", PARAM_INT);
        $namecoho = optional_param("namecohort", "cohort", PARAM_TEXT);*/

        global $DB;

        $params = self::validate_parameters(self::enrol_cohort_parameters(),
            array(
                'courseid' => $courseid,
                'cohortid' => $cohortid
            )
        );

        if (!enrol_is_enabled('cohort')) {
            // Not enabled.
            return false;
        }

        /* if ($DB->record_exists('enrol', array('courseid' => $courseid, 'enrol' => 'cohort'))) {
         // The course already has a cohort enrol method.
         return false;
         }
         */

        // Get the cohort enrol plugin
        $enrol = enrol_get_plugin('cohort');
        $groupid = 0;
        // Get the course record.
        $course = $DB->get_record('course', array('id' => $params['courseid']));
        //  $course = $DB->get_record('course', array('id' =>4));
        // $groupid = enrol_cohort_create_new_group($courseid, $cohortid);
        // Add a cohort instance to the course.
        $instance = array();
        //$instance['name'] = $namecoho;
        $instance['status'] = ENROL_INSTANCE_ENABLED; // Enable it.
        //$instance['customint1'] = $params['cohortid']; // Used to store the cohort id.
        $instance['customint1'] = $params['cohortid']; // Used to store the cohort id.
        $instance['roleid'] = $enrol->get_config('roleid'); // Default role for cohort enrol which is usually student.
        $instance['customint2'] = $groupid; // Optional group id.
        //$enrol->add_instance($course, $instance);
        $ret = $enrol->add_instance($course, $instance);
        //echo $ret;
        // Sync the existing cohort members.
        $trace = new null_progress_trace();
        enrol_cohort_sync($trace, $course->id);
        $trace->finished();
        return $ret;
    }

    public static function get_user_info_1с_parameters()
    {
        return new external_function_parameters(
            array(
                'user_id' => new external_value(PARAM_INT, 'id user', VALUE_REQUIRED),
                'type' => new external_value(PARAM_TEXT, 'type', VALUE_DEFAULT, "")
            )
        );
    }

    /**
     * Returns description of method result value
     * @return external_description
     */
    public static function get_user_info_1с_returns()
    {
        return new external_single_structure(
            [
                'FIO' => new external_value(PARAM_TEXT, 'FIO', VALUE_REQUIRED),
                'photo' => new external_value(PARAM_TEXT, 'photo', VALUE_OPTIONAL),
                'educations' => new external_multiple_structure(
                    new external_single_structure(
                        [
                            'view' => new external_value(PARAM_TEXT, 'VIEW', VALUE_REQUIRED),
                            'type' => new external_value(PARAM_TEXT, 'type', VALUE_REQUIRED),
                            'serial' => new external_value(PARAM_TEXT, 'serial', VALUE_REQUIRED),
                            'number' => new external_value(PARAM_TEXT, 'number', VALUE_REQUIRED),
                            'date' => new external_value(PARAM_TEXT, 'date', VALUE_REQUIRED),
                            'organization' => new external_value(PARAM_TEXT, 'organization', VALUE_REQUIRED),

                        ]
                    )
                ),
                'edu_info' => new external_multiple_structure(
                    new external_single_structure(
                        [
                            'course_study' => new external_value(PARAM_TEXT, 'course_study', VALUE_REQUIRED),
                            'level_edu' => new external_value(PARAM_TEXT, 'level_edu', VALUE_REQUIRED),
                            'specialization' => new external_value(PARAM_TEXT, 'specialization', VALUE_REQUIRED),
                            'gb' => new external_value(PARAM_TEXT, 'gb', VALUE_REQUIRED),
                            'form_edu' => new external_value(PARAM_TEXT, 'form_edu', VALUE_REQUIRED),
                            'faculty' => new external_value(PARAM_TEXT, 'faculty', VALUE_REQUIRED),
                        ]
                    )
                ),
                'edu_progress' => new external_single_structure(
                    [
                        'russian' => new external_multiple_structure(
                            new external_single_structure(
                                [
                                    'semester' => new external_value(PARAM_TEXT, 'semester', VALUE_REQUIRED),
                                    'semester_name' => new external_value(PARAM_TEXT, 'semester_name', VALUE_REQUIRED),
                                    'order' => new external_value(PARAM_TEXT, 'order', VALUE_REQUIRED),
                                    'average' => new external_value(PARAM_TEXT, 'average', VALUE_REQUIRED),
                                    'academic_year' =>
                                        new external_single_structure(
                                            [
                                                'id' => new external_value(PARAM_TEXT, 'id', VALUE_REQUIRED),
                                                'name' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                                            ]
                                        ),
                                    'attestation' =>
                                        new external_multiple_structure(
                                            new external_single_structure(
                                                [
                                                    'semester' => new external_value(PARAM_TEXT, 'semester', VALUE_REQUIRED),
                                                    'date' => new external_value(PARAM_TEXT, 'date', VALUE_REQUIRED),
                                                    'discipline' =>
                                                        new external_single_structure(
                                                            [
                                                                'id' => new external_value(PARAM_TEXT, 'id', VALUE_REQUIRED),
                                                                'name' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                                                            ]
                                                        ),
                                                    'type_control' => new external_value(PARAM_TEXT, 'type_control', VALUE_REQUIRED),
                                                    'type_control_short' => new external_value(PARAM_TEXT, 'type_control_short', VALUE_REQUIRED),
                                                    'mark' => new external_value(PARAM_TEXT, 'mark', VALUE_REQUIRED),
                                                    'mark_short' => new external_value(PARAM_TEXT, 'mark_short', VALUE_REQUIRED),
                                                    'score' => new external_value(PARAM_TEXT, 'score', VALUE_REQUIRED),
                                                    'retake' => new external_value(PARAM_BOOL, 'retake', VALUE_REQUIRED),
                                                    'teacher' => new external_multiple_structure(
                                                        new external_single_structure(
                                                            [
                                                                'id' => new external_value(PARAM_TEXT, 'id', VALUE_REQUIRED),
                                                                'name' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                                                            ]
                                                        )
                                                    )
                                                ]
                                            )
                                        ),


                                ]
                            )
                        ),
                        'british' => new external_multiple_structure(
                            new external_single_structure(
                                [
                                    'code' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                    'name' => new external_value(PARAM_TEXT, 'name', VALUE_OPTIONAL),
                                    'list' => new external_multiple_structure(
                                        new external_single_structure(
                                            [
                                                'discipline' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'disciplineCode' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'base1' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'doublemark1' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'externalExaminer1' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'end1' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'base2' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'doublemark2' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'externalExaminer2' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'end2' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'base3' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'doublemark3' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'externalExaminer3' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'end3' => new external_value(PARAM_TEXT, 'code', VALUE_OPTIONAL),
                                                'tutorials' => new external_value(PARAM_TEXT, 'tutorials', VALUE_OPTIONAL),
                                                'value' => new external_value(PARAM_TEXT, 'value', VALUE_OPTIONAL),
                                                'report1' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'report2' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'report3' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'themeReport1' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'themeReport2' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'themeReport3' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'dateReport1' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'dateReport2' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'dateReport3' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'commentary1' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'commentary2' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'commentary3' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'commentary_d1' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'commentary_d2' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'commentary_d3' => new external_value(PARAM_TEXT, 'report1', VALUE_OPTIONAL),
                                                'credit' => new external_value(PARAM_TEXT, 'credit', VALUE_OPTIONAL),
                                                'status1' => new external_value(PARAM_TEXT, 'credit', VALUE_OPTIONAL),
                                                'status2' => new external_value(PARAM_TEXT, 'credit', VALUE_OPTIONAL),
                                                'status3' => new external_value(PARAM_TEXT, 'credit', VALUE_OPTIONAL),
                                                'file1' => new external_value(PARAM_TEXT, 'file1', VALUE_OPTIONAL),
                                                'file2' => new external_value(PARAM_TEXT, 'file1', VALUE_OPTIONAL),
                                                'file3' => new external_value(PARAM_TEXT, 'file1', VALUE_OPTIONAL)

                                            ]
                                        )
                                    )
                                ]
                            )
                        ),
                    ]
                )
            ]
        );
        // return new external_value(PARAM_TEXT, 'ANS', VALUE_REQUIRED);
    }

    public static function get_user_info_1с($user_id)
    {
        global $USER, $DB, $CFG;
        $user_id = empty($user_id) ? $USER->id : $user_id;
        $params = self::validate_parameters(self::get_user_info_1с_parameters(),
            array(
                'user_id' => $user_id,
            ));
        require_once("$CFG->dirroot/local/cdo/classes/general_1c_integration.php");

        $info = new integration_1c_general("/get_user_info", "cdo_eois_general");
        $user_info = $info->send_to_1c_ver_vanilla(
            [
                'id' => $params['user_id'],
            ]
        );

        #var_dump($user_info->result_code);


        return $user_info;
    }

    public static function get_list_students_from_1c($typelk = "")
    {
        global $USER, $DB, $CFG;
        require_once("$CFG->dirroot/local/cdo/classes/general_1c_integration.php");
        $params = self::validate_parameters(self::get_list_students_from_1c_parameters(),
            array(
                'typelk' => $typelk
            ));
        $info = new integration_1c_general("/get_list_users_profiles", "cdo_eois_general");
        $users = $info->send_to_1c_ver_vanilla(['typelk' => $params['typelk']]);

        return $users;
    }

    public static function get_list_students_from_1c_returns()
    {
        return new external_multiple_structure(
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

    public static function get_list_students_from_1c_parameters()
    {
        return new external_function_parameters(
            array(
                'typelk' => new external_value(PARAM_TEXT, 'type lk', VALUE_DEFAULT, "")
            )
        );
    }

    public static function send_file($filebase64, $filename, $name, $description, $type, $user_id = null)
    {

        global $USER, $DB, $CFG, $OUTPUT;

        $params = self::validate_parameters(self::send_file_parameters(),
            array(
                'filebase64' => $filebase64,
                'filename' => $filename,
                'name' => $name,
                'description' => $description,
                'type' => $type,
                'user_id' => $user_id
            ));

        $fs = get_file_storage();
        $systemcontext = context_system::instance();

        $fileinfo = array(
            'userid' => $params['user_id'],
            'contextid' => $systemcontext->id, // ID of context
            'component' => 'local_cdo',     // usually = table name
            'filearea' => 'portfolio',     // usually = table name
            'itemid' => 0,               // usually = ID of row in table
            'filepath' => '/portfolio/',           // any path beginning and ending in /
            'filename' => $params['filename']
        );

        $str = substr(explode(";", $params['filebase64'])[1], 7);

        $f_inst = $fs->create_file_from_string($fileinfo, base64_decode($str));

        $status_record = new stdClass();
        $status_record->usermodified = $params['user_id'];
        $status_record->timecreated = time();
        $status_record->timemodified = time();
        $status_record->file_id = $f_inst->get_id();
        $status_record->status = 0; // 0 - загружен
        $status_record->name = $params['name']; // 0 - загружен
        $status_record->description = $params['description']; // 0 - загружен
        $status_record->type = $params['type']; // 0 - загружен

        $result = $DB->insert_record('cdo_files_status', $status_record);

        $return_object = new stdClass();
        $return_object->name = $status_record->name;
        $return_object->description = $status_record->description;
        $return_object->filehash = $str;
        $fileicon = file_file_icon($fileinfo, 256);
        $return_object->link = ($CFG->wwwroot . '/pix/' . $fileicon . '.png');
        return $return_object;

    }

    public static function send_file_parameters()
    {
        return new external_function_parameters(
            array(
                'filebase64' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED),
                'filename' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED),
                'name' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED),
                'description' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED),
                'type' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED),
                'user_id' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED)
        )
        );
    }

    public static function send_file_returns()
    {
        return new external_single_structure(
            [
                'name' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                'description' => new external_value(PARAM_TEXT, 'description', VALUE_REQUIRED),
                'filehash' => new external_value(PARAM_TEXT, 'filehash', VALUE_REQUIRED),
                'link' => new external_value(PARAM_RAW, 'filehash', VALUE_OPTIONAL)

            ]
        );
    }

    public static function get_files_by_type_and_user_id_parameters()
    {
        return new external_function_parameters(
            array(
                'type' => new external_value(PARAM_TEXT, 'type', VALUE_DEFAULT, ""),
                'user_id' => new external_value(PARAM_TEXT, 'type', VALUE_DEFAULT, ""),
                'getall' => new external_value(PARAM_TEXT, 'type', VALUE_DEFAULT, false),

            )
        );
    }

    public static function get_files_by_type_and_user_id($type = "", $user_id = "", $getall)
    {
        global $DB, $OUTPUT, $CFG;

        $params = self::validate_parameters(self::get_files_by_type_and_user_id_parameters(),
            array(
                'type' => $type,
                'user_id' => $user_id,
                'getall' => $getall,

            ));
        //  $getall = true;
        if ($getall) {
            $files = $DB->get_records_sql("
                SELECT cf.*, cf.type type, cf.id id,
                       f.mimetype, f.id id_f, f.filearea, f.filepath, f.filename filename, f.userid, 
                       u.firstname, u.lastname 
                FROM mdl_cdo_files_status cf INNER JOIN mdl_files f ON f.id = cf.file_id LEFT JOIN mdl_user u ON u.id = f.userid
            ");
        } else {
            $files = $DB->get_records_sql("
                SELECT cf.*, f.userid, f.filename filename, cf.description, cf.name, f.mimetype, f.id, f.filearea, f.filepath
                FROM mdl_cdo_files_status cf INNER JOIN mdl_files f ON f.id = cf.file_id 
                WHERE f.userid = ?
            ", [$user_id]);
        }

        $fs = get_file_storage();
        foreach ($files as $file) {
            $fileicon = file_file_icon($file, 256);
            $file->link = ($CFG->wwwroot . '/pix/' . $fileicon . '.png');
            $file_stored = $fs->get_file_by_id($file->file_id);
            $file->downloadlink =
                moodle_url::make_pluginfile_url(
                    $file_stored->get_contextid(), $file_stored->get_component(),
                    'portfolio', $file_stored->get_itemid(),
                    '/portfolio/', $file->filename,
                    true
                )->out();
            $file->fullname = $file->firstname . $file->lastname;

            //$file->type = get_string($file->type, 'local_cdo');
            $file->type_language = get_string($file->type, 'local_cdo');
            //$file->fullname = fullname(get_complete_user_data('id', $file->userid));
        }

        return $files;
    }

    public static function get_files_by_type_and_user_id_returns()
    {
        return new external_multiple_structure(
            new external_single_structure(
                [
                    'id' => new external_value(PARAM_TEXT, 'type lk', VALUE_REQUIRED),
                    'file_id' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                    'status' => new external_value(PARAM_INT, 'name', VALUE_REQUIRED),
                    'filename' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                    'description' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                    'name' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                    'link' => new external_value(PARAM_TEXT, 'name', VALUE_REQUIRED),
                    'downloadlink' => new external_value(PARAM_RAW, 'name', VALUE_REQUIRED),
                    'userid' => new external_value(PARAM_RAW, 'name', VALUE_OPTIONAL),
                    'fullname' => new external_value(PARAM_RAW, 'name', VALUE_OPTIONAL),
                    'type' => new external_value(PARAM_RAW, 'name', VALUE_OPTIONAL),
                    'type_language' => new external_value(PARAM_RAW, 'name', VALUE_OPTIONAL),

                ]
            )
        );
    }

    public static function change_status_file_parameters()
    {
        return new external_function_parameters(
            array(
                'status' => new external_value(PARAM_INT, 'type', VALUE_DEFAULT, 0),
                'file_id' => new external_value(PARAM_TEXT, 'type', VALUE_DEFAULT, 0),
            )
        );
    }

    public static function change_status_file($status, $id)
    {
        global $DB;
        $record = new stdClass();
        $record->status = $status;
        $record->id = $id;
        $result = $DB->update_record("cdo_files_status", $record);
        return $result;
    }

    public static function change_status_file_returns()
    {
        return new external_value(PARAM_BOOL, 'result', VALUE_REQUIRED);
    }

    public static function get_user_info_1с_workers_parameters()
    {
        return new external_function_parameters(
            array(
                'user_id' => new external_value(PARAM_INT, 'id user', VALUE_REQUIRED),
                'type' => new external_value(PARAM_TEXT, 'type', VALUE_DEFAULT, "")
            )
        );
    }

    public static function get_user_info_1с_workers($user_id)
    {
        global $USER, $DB, $CFG;
        $params = self::validate_parameters(self::get_user_info_1с_workers_parameters(),
            array(
                'user_id' => $user_id,
            ));
        require_once("$CFG->dirroot/local/cdo/classes/general_1c_integration.php");

        $info = new integration_1c_general("/get_user_info_workers", "cdo_eois_general");
        $user_info = $info->send_to_1c_ver_vanilla(
            [
                'id' => $params['user_id']
            ]
        );
        return $user_info;
    }

    public static function get_user_info_1с_workers_returns()
    {
        return new external_single_structure(
            [
                'fullname' => new external_value(PARAM_TEXT, 'fullname', VALUE_REQUIRED),
                'work_experience_m' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                'work_experience_y' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                'photo' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                'academic_rank' =>
                    new external_single_structure(
                        [
                            'academic_rank' => new external_value(PARAM_TEXT, 'type lk', VALUE_OPTIONAL),
                            'object' => new external_value(PARAM_TEXT, 'type lk', VALUE_OPTIONAL),
                        ],
                        "rank",
                        false
                    ),
                'academic_degree' =>
                    new external_single_structure(
                        [
                            'academic_degree' => new external_value(PARAM_TEXT, 'type lk', VALUE_OPTIONAL),
                            'number_diplom' => new external_value(PARAM_TEXT, 'type lk', VALUE_OPTIONAL),
                            'specialty' => new external_value(PARAM_TEXT, 'type lk', VALUE_OPTIONAL)
                        ],
                        "academic_degree",
                        false
                    ),
                'work_progress' => new external_multiple_structure(
                    new external_single_structure(
                        [
                            'specialty' => new external_value(PARAM_TEXT, 'type lk', VALUE_OPTIONAL),
                            'forms' => new external_value(PARAM_TEXT, 'type lk', VALUE_OPTIONAL),
                            'discipline' => new external_value(PARAM_TEXT, 'type lk', VALUE_OPTIONAL)
                        ],
                        "disicpline",
                        false
                    ),
                    "d",
                    false
                )

            ]
        );

    }

    public static function get_tree_thesis_parameters()
    {
        return new external_function_parameters(
            array(
                'type' => new external_value(PARAM_TEXT, 'type', VALUE_DEFAULT, "1")
            )
        );
    }

    public static function get_tree_thesis()
    {
        global $USER, $DB, $CFG;

        require_once("$CFG->dirroot/local/cdo/classes/general_1c_integration.php");
        /* $params = self::validate_parameters(self::get_tree_thesis_parameters(),
             array(
                 'type' => '',
             ));*/
        $info = new integration_1c_general("/get_tree_thesis", "cdo_eois_grading");
        $trees = $info->send_to_1c_ver_vanilla(
            [
            ]
        );
        $fs = get_file_storage();
        foreach ($trees as $tree) {
            foreach ($tree->children as $child1) {
                foreach ($child1->children as $child2) {
                    foreach ($child2->children as $child3) {
                        foreach ($child3->users as $child4) {
                            $child4->fullname = fullname(get_complete_user_data("id", $child4->user));
                            $file_record = $fs->get_file_by_id($child4->file_id);
                            if (!is_bool($file_record)) {
                                $fileicon = file_file_icon($file_record, 32);
                                $fileicon = ($CFG->wwwroot . '/pix/' . $fileicon . '.png');
                                $child4->icon = $fileicon;
                                $child4->file_link = $CFG->wwwroot . '/CDO/lib_ver1.php?API=download_control_file_by_id&file_id=' . $child4->file_id;
                            }

                        }
                    }
                }
            }
        }
        return $trees;
    }

    public static function get_tree_thesis_returns()
    {
        return new external_multiple_structure(
            new external_single_structure(
                [
                    'id' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                    'name' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                    'children' => new external_multiple_structure(
                        new external_single_structure(
                            [
                                'id' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                'name' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                'children' => new external_multiple_structure(
                                    new external_single_structure(
                                        [
                                            'id' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                            'name' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                            'children' => new external_multiple_structure(
                                                new external_single_structure(
                                                    [
                                                        'id' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                                        'name' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                                        'users' => new external_multiple_structure(
                                                            new external_single_structure(
                                                                [
                                                                    'fullname' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                                                    'file_id' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                                                    'user' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                                                    'icon' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                                                    'file_link' => new external_value(PARAM_TEXT, 'fullname', VALUE_OPTIONAL),
                                                                ],
                                                                "",
                                                                false
                                                            ))
                                                    ],
                                                    "",
                                                    false
                                                ))
                                        ]
                                    )
                                )
                            ]
                        )
                    )
                ]
            )
        );

    }

    public static function add_files_to_thesis_parameters()
    {
        return new external_function_parameters(
            array(
                'files' => new external_multiple_structure(
                    new external_single_structure(
                        [
                            'filebase64' => new external_value(PARAM_TEXT, 'type lk', VALUE_OPTIONAL),
                            'filename' => new external_value(PARAM_TEXT, 'type lk', VALUE_OPTIONAL),
                        ],
                        ""
                    ),
                    "d"
                ),
                'file_id' => new external_value(PARAM_INT, 't1', VALUE_DEFAULT, 0),
            )
        );
    }

    public static function add_files_to_thesis($files, $file_id)
    {
        global $USER, $DB, $CFG;

        $params = self::validate_parameters(self::add_files_to_thesis_parameters(),
            array(
                'files' => $files,
                'file_id' => $file_id,
            ));

        $fs = get_file_storage();
        $system_context = context_system::instance();
        $records_files_add = [];
        foreach ($params["files"] as $file) {

            $file_info = array(
                'userid' => $USER->id,
                'contextid' => $system_context->id, // ID of context
                'component' => 'local_cdo',     // usually = table name
                'filearea' => 'thesis',     // usually = table name
                'itemid' => 0,               // usually = ID of row in table
                'filepath' => '/thesis/',           // any path beginning and ending in /
                'filename' => $file['filename']
            );

            $str = substr(explode(";", $file['filebase64'])[1], 7);

            $new_file = $fs->create_file_from_string($file_info, base64_decode($str));

            $status_record = new stdClass();
            $status_record->usermodified = $USER->id;
            $status_record->timecreated = time();
            $status_record->timemodified = time();
            $status_record->file_id_added = $new_file->get_id();
            $status_record->file_id = $params["file_id"];

            $records_files_add[] = $status_record;

        }

        $result = $DB->insert_records('cdo_files_added_to_thesis', $records_files_add);

        return $result;
    }

    public static function add_files_to_thesis_returns()
    {
        return null;

    }

    public static function get_files_added_to_thesis_parameters()
    {
        return new external_function_parameters(
            array(
                'file_id' => new external_value(PARAM_INT, 't1', VALUE_DEFAULT, 0),
            )
        );
    }

    public static function get_files_added_to_thesis($file_id)
    {
        global $DB, $CFG;

        $params = self::validate_parameters(self::get_files_added_to_thesis_parameters(),
            array(
                'file_id' => $file_id
            ));

        $results = $DB->get_records("cdo_files_added_to_thesis",
            ["file_id" => $params['file_id']]
        );
        $fs = get_file_storage();
        $arr_to_result = [];
        foreach ($results as $result) {
            $file_stored = $fs->get_file_by_id($result->file_id_added);
            if (is_bool($file_stored)) {
                break;
            }
            # var_dump($file_stored); die();
            $result->link = moodle_url::make_pluginfile_url(
                $file_stored->get_contextid(), $file_stored->get_component(),
                'thesis', $file_stored->get_itemid(),
                '/thesis/', $file_stored->get_filename(),
                true
            )->out();
            $fileicon = file_file_icon($file_stored, 32);
            $result->icon = ($CFG->wwwroot . '/pix/' . $fileicon . '.png');
            $result->filename = $file_stored->get_filename();
            $arr_to_result[] = $result;
        }
        return $arr_to_result;

    }


    public static function get_files_added_to_thesis_returns()
    {
        /* return null;*/

    }

    public static function delete_file_from_plugin_parameters()
    {
        return new external_function_parameters(
            array(
                'file_id' => new external_value(PARAM_INT, 't1', VALUE_DEFAULT, 0),
            )
        );
    }

    public static function delete_file_from_plugin($file_id)
    {
        global $DB, $CFG;

        $params = self::validate_parameters(self::delete_file_from_plugin_parameters(),
            array(
                'file_id' => $file_id
            ));

        $fs = get_file_storage();
        $file_to_delete = $fs->get_file_by_id($file_id);
        if (is_bool($file_to_delete)) {
            return false;
        }
        $result = $file_to_delete->delete();
        $DB->delete_records("cdo_files_added_to_thesis",
            ["file_id_added" => $file_id]);
        return $result;

    }

    public static function delete_file_from_plugin_returns()
    {
        return new external_value(PARAM_BOOL, 'b', VALUE_OPTIONAL);
    }

}