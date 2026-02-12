<?php
require_once("vendor/autoload.php");

$db = new mysqli('mariadb', 'user', '123', 'moodle');
/*var_dump($db);*/

$import = new MySQLImport($db);
$result = $import->load('export.sql.gz');
var_dump($result);
/*$db->load('export.sql.gz');*/