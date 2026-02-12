<?php 
require("../../config.php");
if (!isloggedin ()) { exit ('Please, login!'); }

?>

<!DOCTYPE html>
<html>
<head>
   <title>Расписание</title>
   <script src="https://cdn.ravenjs.com/3.10.0/raven.min.js"></script>

<!--    <script src="codebase/dhtmlxscheduler.js" type="text/javascript"></script>
   <link rel="stylesheet" href="codebase/dhtmlxscheduler.css" type="text/css">
 -->
   <script src="codebase/dhxscheduler_mobile.js" type="text/javascript"></script>
  
		<link rel="stylesheet" type="text/css" href="codebase/dhxscheduler_mobile.css">
</head>
<style type="text/css" media="screen">
    html, body{
        margin:0px;
        padding:0px;
        height:100%;
        overflow:hidden;
    }   
</style>
<script src="../codebase/locale/locale_ru.js" type="text/javascript" charset="utf-8"></script>

<script type="text/javascript" charset="utf-8">
		function init() {
			
			scheduler.config.xml_date="%Y-%m-%d %H:%i";
			scheduler.config.prevent_cache = true;
			scheduler.config.readonly = true;
			scheduler.config.lightbox.sections=[	
				{name:"description", height:130, map_to:"text", type:"textarea" , focus:true},
				{name:"location", height:43, type:"textarea", map_to:"details" },
				{name:"time", height:72, type:"time", map_to:"auto"}
			];
			scheduler.config.first_hour = 8;
			scheduler.config.last_hour = 22;
			scheduler.config.limit_time_select = true;
			scheduler.locale.labels.section_location="Location";
			//scheduler.config.details_on_create=true;
			//scheduler.config.details_on_dblclick=true;


			
			scheduler.init('scheduler_here',new Date(),"week");
		//	scheduler.setLoadMode("week");
			scheduler.load("../handler.php", "json");
			
			var dp = new dataProcessor("handler.php");
			dp.init(scheduler);

		}
	</script>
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
			<div class="dhx_cal_tab" name="return_tab" style="right:254px; width:150px;"><a href="http://eos.mgou.ru">Вернуться на eos</a></div>
			
		</div>
		<div class="dhx_cal_header">
		</div>
		<div class="dhx_cal_data">
		</div>		
	</div>
</body>
</html>