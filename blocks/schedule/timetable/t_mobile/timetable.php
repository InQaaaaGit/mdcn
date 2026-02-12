<?php 

require("../../config.php");

require_once($CFG->dirroot.'/user/profile/lib.php');

if (!isloggedin ()) { exit ('Please, login!'); }

profile_load_data($USER);
if (!empty($USER->profile_field_HaveAnotherGradeBook) || $USER->profile_field_HaveAnotherGradeBook===true ) {
     
    $severalGB = $USER->profile_field_HaveAnotherGradeBook;
    $username = 'Exchange' ;
    $password = 'vwDHGYa2bF' ;
    //###

    $url = "http://217.69.201.114:10000/univerprof/hs/campus/GradesBook?id=".$USER->id;
    // create a new cURL resource
    $myRequest = curl_init($url);
    // do a POST request, using application/x-www-form-urlencoded type
    curl_setopt($myRequest, CURLOPT_HTTPGET, TRUE);
    // credentials
    curl_setopt($myRequest, CURLOPT_USERPWD, "$username:$password");
    // returns the response instead of displaying it
    curl_setopt($myRequest, CURLOPT_RETURNTRANSFER, 1);
    // do request, the response text is available in $response
    $response = curl_exec($myRequest);
    // status code, for example, 200
    $statusCode = curl_getinfo($myRequest, CURLINFO_HTTP_CODE);
    $response = str_replace("\r\n", NULL, $response);
    $response = preg_replace(
        '/
        ^
        [\pZ\p{Cc}\x{feff}]+
        |
        [\pZ\p{Cc}\x{feff}]+$
    /ux',
        '',
        $response
    );
    $json = utf8_encode($response);
    $json = json_decode($response);

    //var_dump($id1c);
    curl_close($myRequest);
 
}

?>
<!DOCTYPE html>
<html>
	<head>
		<meta  name = "viewport" content = "initial-scale = 1.0, maximum-scale = 1.0, user-scalable = no">

		<script src="codebase/dhxscheduler_mobile.js" type="text/javascript"></script>
		<link rel="stylesheet" type="text/css" href="codebase/dhxscheduler_mobile.css">
		<style>
			.dhx_schedulerbar .dhx_el_segmented .segment_0,.dhx_schedulerbar .dhx_el_segmented .segment_N{
				padding:0 6px 0 6px;
			}
			.dhx_schedulerbar .dhx_el_segmented .segment_1{
				 padding: 0 4px;
			}
			.dhx_el_button input{
			   padding: 0 4px;
			}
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
		<title>Initialization</title>
		<script type="text/javascript" charset="utf-8">

			          
			function SeveralBook(id){
            
			//	scheduler.clearAll();
				$$("scheduler").clearAll();
				var handlers = "handler.php?several="+id;
				$$("scheduler").load(handlers,"json");
					

			/* 	var dp = new dataProcessor(handlers);
				dp.init(scheduler); */

			
				return true;
        	}

			scheduler.config.init_date = new Date();
            scheduler.config.readonly = true;

  			dhx.Date.Locale.month_full = ["Январь", "Февраль", "Март", "Апрель", "Maй", "Июнь", "Июль", "Август", "Сентябрь", "Oктябрь", "Ноябрь", "Декабрь"];
			dhx.Date.Locale.day_full   = ["Воскресенье","Понедельник","Вторник","Среда","Четверг","Пятница","Суббота"];
			var labels = {
				icon_back:"Назад",
				icon_today:"Сегодня",
				list_tab:"Список",
				day_tab:"День",
				month_tab:"Meсяц",
				icon_cancel : "Отмена",
				icon_close : "Закрытие формы",
				icon_delete : "Удалить событие",
				icon_edit : "Изменить",
				icon_save : "Сохранить",
				icon_yes : "Да",
				icon_no : "Нет",
				icon_done : "Готово",
				confirm_deleting: "Событие будет удалено. Желаете продолжить?",
				confirm_closing : "Измения не будут сохранены. Желаете продолжить?",
				/*form*/
				label_event:"Событие",
				label_start:"Начало",
				label_end:"Конец",
				label_details:"Заметки",
				label_from:"c",
				label_to:"до",
				label_allday:"День",
				label_time:"Время"
				
			};
			/*add values to the existed locale (defined in locale_ru.js)*/
			dhx.extend(scheduler.locale.labels,labels,true);
			/* new button sizes */
			scheduler.xy.icon_today = 80;
			scheduler.xy.list_tab = 80;
			scheduler.xy.day_tab = 62;
			scheduler.xy.month_tab = 80;
			
            //scheduler.load("../data.php", "json");
			dhx.ready(function(){
		        dhx.ui.fullScreen();
    			dhx.ui({
    			   		view: "scheduler",
						id: "scheduler"
				});

				dhx.i18n.fullDateFormat="%Y-%m-%d %H:%i"; 
				dhx.i18n.setLocale();

				$$("scheduler").load("handler.php","json");
               

			});
		</script>
	</head>
	<body>

	<?php   $k=0;
			echo ' <div  name="'.$gradesbook->Name.'" style="left:5%; top:85%; z-index:3; position:absolute;" >'; 
                foreach ($json as $gradesbook) {
                 
                   echo ' <button class="button" id="s'.$k++.'" onclick="SeveralBook(this.value)" value="'.$gradesbook->Name.'">'.$gradesbook->Name.'</button>'; 
                  
                } 
             echo '</div>'; 
            
            ?>
        
	</body>
</html>