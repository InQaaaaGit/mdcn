<?php


require_once(__DIR__ . '/../../config.php');

global $DB;

if (is_site_admin()) {

} else {
    die('denied');
}