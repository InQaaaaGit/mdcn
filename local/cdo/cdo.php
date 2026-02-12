<?php

use \local_cdo\integration_1c_general;
require_once("../../config.php");
require_once("classes/general_1c_integration.php");
opcache_reset();
require_once("vendor/autoload.php");
global $PAGE, $OUTPUT, $CFG, $USER;

$cfg_cdo = get_config("local_cdo");




$fs = get_file_storage();

$systemcontext = context_system::instance();
$file = $fs->get_file($systemcontext->id, 'mod_mymodule', 'myarea', 1, '/', '5.docx');


$file = $fs->get_file_by_id(3917);

///---- front
$PAGE->set_context(context_system::instance());
$title = "ЦДО";

$PAGE->set_title($title);
$PAGE->set_url('/local/cdo/cdo.php');
$PAGE->set_heading($title);
$PAGE->set_pagelayout('base');
$PAGE->navbar->add($title, '/local/cdo/cdo.php');
echo $OUTPUT->header();
/*$db = new mysqli($CFG->dbhost, $CFG->dbuser, $CFG->dbpass, $CFG->dbname);
$dump = new MySQLDump($db);
$dump->save('moodla_shaninka.sql.gz');*/
//send_stored_file($file, 86400, 0, 1);

/*echo moodle_url::make_pluginfile_url(
    $systemcontext->id,
    $file->get_component(),
    $file->get_filearea(),
    $file->get_itemid(),
    $file->get_filepath(),
    $file->get_filename(),
    1);*/

//require_once ($CFG->libdir."filelib.php");

/*$files = $DB->get_records_sql("
            SELECT cf.*, f.userid, f.filename filename, cf.description, cf.name, f.mimetype, f.id, f.filearea, f.filepath 
            FROM mdl_cdo_files_status cf INNER JOIN mdl_files f ON f.id = cf.file_id
            WHERE cf.type = ? and f.userid = ?
        ", ['NIR', 2893]);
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
        )->out(true);
    var_dump($file->downloadlink);
}*/



echo $OUTPUT->footer();