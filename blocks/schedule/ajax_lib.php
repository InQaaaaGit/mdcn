<?php
/*ini_set('error_reporting', E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);*/

require __DIR__ . "/../../config.php";
global $USER, $DB, $CFG;
require($CFG->dirroot . '/blocks/schedule/lib.php');
require $CFG->dirroot . "/blocks/questionnaire/service_curl.php";
require $CFG->dirroot . "/blocks/schedule/lib_integration.php";

$services = new services();

$api = optional_param("API", "", PARAM_TEXT);
$ans = $api;

try {
    switch ($api) {
        case "set_attendance":
            #$ans = $services->send_to_1c(http_build_query($_GET, "", "&"), "update_mark/update");
            $attendance = new integration_1c_general("/update", "update_mark");
            $ans = $attendance->send_to_1c(
                http_build_query($_GET, "", "&")
            );
            break;
        case "get_previous_attendance":
            #$ans = $services->send_to_1c(http_build_query($_GET, "", "&"), "list_students/list");
            $attendance = new integration_1c_general("/list", "list_students");
            $ans = $attendance->send_to_1c(
                http_build_query($_GET, "", "&")
            );
            break;
        case 'attendance_student':
            $attendance = new integration_1c_general("/GetStatementAttendance", "attendance");
            $ans = $attendance->send_to_1c_uni4(
                array(
                    "VersionStatement" => "ФормаДляСтудента",
                    # "AcademicYear" => "ba87f14f-15e1-11e7-ba9b-00237dcf6128",
                    "AcademicYear" => required_param("edu_year", PARAM_TEXT),
                    "NumberTrainingBook" => $services->getCurrentGB_()->name,
                    "FileType" => "pdf",
                    "Semester" => optional_param("Semester", "", PARAM_TEXT)
                )
            );
            header('Content-type: application/pdf');
            header('Content-Disposition: attachment; filename="Ваша посещаемость.pdf"');
            break;

        case 'attendance_teacher':
            $attendance = new integration_1c_general("/GetStatementAttendance", "attendance");
            $ans = $attendance->send_to_1c(
                array(
                    "VersionStatement" => required_param("VersionStatement", PARAM_TEXT),
                    "AcademicYear" => required_param("edu_year", PARAM_TEXT),
                    "Semester" => optional_param("Semester", "", PARAM_TEXT),
                    "FileType" => "pdf",
                    "Teacher" => $USER->id
                )
            );
            header('Content-type: application/pdf');
            # header('Content-type: text/html; charset=utf-8');
            # header('Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
            # header('Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8');
            header('Content-Disposition: attachment; filename="Ваша посещаемость.pdf"');

            break;

        case 'attendance_admin':
            $attendance = new integration_1c_general("/GetStatementAttendance", "attendance");
            $ans = $attendance->send_to_1c_uni4(
                array(
                    "VersionStatement" => "ФормаДляАдминистратора",
                    #"VersionStatement" => required_param("VersionStatement", PARAM_TEXT),
                    # "AcademicYear" => "ba87f14f-15e1-11e7-ba9b-00237dcf6128",
                    "AcademicYear" => required_param("edu_year", PARAM_TEXT),
                    "Semester" => optional_param("Semester", "", PARAM_TEXT),
                    # "NumberTrainingBook" => $services->getCurrentGB_()->name,
                    "FileType" => "pdf"

                )
            );
            header('Content-type: application/pdf');
            header('Content-Disposition: attachment; filename="Ваша посещаемость.pdf"');

            break;
        case "att_":

            #$ans = integration_1c::get_attendance_for_schedule(array());
            var_dump(integration_1c::get_attendance_for_schedule(array()));


            break;
        case 'endSheet':
            //$ans = $services->requestServices("EndSheet?", null, null, $_GET);
           # $ans = $services->endSheet($_GET);

            $endSheet = "cdo_eois_Campus/EndSheet?";
            $attendance = new integration_1c_general("/EndSheet", "cdo_eois_Campus");

           /* $ans = json_encode($attendance->send_to_1c_uni4(
                $_GET
            ));*/

            $ans = json_encode($attendance->send_to_1c(
                $_GET
            ));

            break;
        default:
            $ans = "";
            break;
    }
} catch (Exception $e) {
    echo $e->getMessage();
}
echo $ans;
