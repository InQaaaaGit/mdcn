<?php

require("../../../config.php");
global $CFG, $PAGE;

$PAGE->requires->js(new moodle_url("script.js"));
if (!isloggedin ()) { exit ('Please, login!'); }
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="shortcut icon" href="favicon.png" type="image/png">
    <title>Расписание</title>
    <script src="https://cdn.ravenjs.com/3.10.0/raven.min.js"></script>
    <script src="codebase/dhtmlxscheduler.js" type="text/javascript"></script>
    
    <script src="codebase/ext/dhtmlxscheduler_limit.js" type="text/javascript" charset="utf-8"></script>
    <script src="codebase/locale/locale_ru.js" type="text/javascript" charset="utf-8"></script>
    <script src="script.js" type="text/javascript" charset="utf-8">
    
            
    
    </script>
    <link rel="stylesheet" href="codebase/dhtmlxscheduler.css" type="text/css">
    <link rel="stylesheet" href="codebase/dhtmlxscheduler_flat.css" type="text/css">
    <link rel="stylesheet" href="style.css" type="text/css">

</head>
<style>
.button {
    background-color: #ffffff; /* Green */
    border: none;
    color: black;
   
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    -webkit-transition-duration: 0.4s; /* Safari */
    transition-duration: 0.4s;
    cursor: pointer;
}
</style>
<body onload="init();">
<div id="scheduler_here" class="dhx_cal_container" style='width:100%; height:100%;'>
    <div class="dhx_cal_navline">
        <div class="dhx_cal_prev_button">&nbsp;</div>
        <div class="dhx_cal_next_button">&nbsp;</div>
        <div class="dhx_cal_today_button"></div>
        <div class="dhx_cal_date"></div>
        <div class="dhx_cal_tab" name="day_tab" style="right:204px;"></div>
        <div class="dhx_cal_tab" name="week_tab" style="right:140px;"></div>
        <div class="dhx_cal_tab" name="month_tab" style="right:76px;"></div>
        <div class="dhx_cal_tab" name="return_tab" style="right:254px; width:150px;"><a href="<?php echo $CFG->wwwroot;?>">Вернуться в личный кабинет</a></div>

        

    </div>
    <div class="dhx_cal_header">
    </div>
    <div class="dhx_cal_data">
    </div>
</div>

</body>
</html>