<?php
require("../../config.php");

require_once($CFG->dirroot.'/user/profile/lib.php');
global $USER;
$username = 'Exchange' ;
$password = 'vwDHGYa2bF' ; 	
//echo user_has_role_assignment ($USER->id, 3);
//ob_start();
//###
$severalGB = false;
profile_load_data($USER);
if (!empty($USER->profile_field_HaveAnotherGradeBook) || $USER->profile_field_HaveAnotherGradeBook===true ) {
     $severalGB = $USER->profile_field_HaveAnotherGradeBook; 
} 

$url = "http://217.69.201.114:10000/univerprof/hs/campus/personal_code_by_moodle?id=".$USER->id;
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
$id1c=$json->id;

curl_close($myRequest);

$url = "http://217.69.201.114:10000/univerprof/hs/campus/student_info?id=$id1c"; 
//$url = "http://217.69.201.114:10000/univerprof/hs/campus/student_info?id=115004612";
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
// close cURL resource, and free up system resources
curl_close($myRequest);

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
//var_dump($response);

if (!user_has_role_assignment ($USER->id, 3)) {

	if ($severalGB==="1") {  
        foreach ($json->student_record_books as $severalGradesbook) {
            if ($severalGradesbook->name === $_GET['several']) {
                $group = $severalGradesbook->groups;   
            }   
        }

    } else $group = $json->student_record_books[0]->groups;// var_dump( $severalGB);
	//var_dump($json->student_record_books);

   /*  $object1 =$json->student_record_books['0'];
    //$group = $object1->groups[0]->identifiers;
    $group = $object1->groups;
	//echo "22"; */
} else { 
    //$object1 =$json->items;
    //$group = $object1->groups[0]->identifiers;
    foreach ($json as $itemarr){

        foreach ($itemarr as $gr) {
            $group[] = $gr->groups;
        }

    }

}
//var_dump($group);
$today = date("Ymd"); // 01/01/2018 01/02/2018
$today = "20180301";
//$datearr[] = "20180101";
//$datearr[] = "20180201";
//$datearr[] = "20180301";
//$datearr[] = "20180401";
//$datearr[] = "20180501";
//$datearr[] = "20180601";



function defineSemester()
{
    $date = date("Ymd");
    $year = substr(strval($date), 0, 4);
    $month = substr(strval($date), 4, -2);
    if (intval($month) > 6 && intval($month) <= 12) {
        return $year . '_1';
    } elseif (intval($month) >= 1 && intval($month) < 6) {
        return $year . '_2';
    }
}

// здесь цикл начинается
//foreach ($datearr as $dates) {


	$lessonObj = new stdClass();
	$semester = defineSemester();
	// ЗДесь ППС обрабатывается
	
	if (user_has_role_assignment ($USER->id, 3)) { 
		
	$url = "http://217.69.201.114:10000/timetable/hs/campus/v1/timetable/semester_teacher/$id1c/$semester";

	$myRequest = curl_init($url);
		// do a POST request, using application/x-www-form-urlencoded type
		curl_setopt($myRequest, CURLOPT_HTTPGET, TRUE);
		// credentials
		curl_setopt($myRequest, CURLOPT_USERPWD, "$username:$password");
		// returns the response instead of displaying it
		curl_setopt($myRequest, CURLOPT_RETURNTRANSFER, true);
		// do request, the response text is available in $response
		$response = curl_exec($myRequest);
		//var_dump($response);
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
		curl_close($myRequest);
		foreach ($json as $datearray)
		{
			$lessonarray = $datearray->items;
			foreach($lessonarray as $value){
				$start = $value->date . ' ' . $value->start_time;
				$end   = $value->date . ' ' . $value->end_time;
				
				$lessonText = "Каб. ".$value->classrooms[0]->room->name." ". $value->lesson_type->name ." " .$value->discipline->name." ".$value->groups[0]->name;
			
				$lessonmas['id'] 		 = rand();
				if ($value->start_time == NULL) { 

					$date = $value->date;
					$d1 = strtotime($date); 
					$d1 = $d1 + 86400;
					$date2 = date("Y-m-d", $d1);
				   
					$lessonText = $value->classrooms[0]->room->name." ". $value->lesson_type->name ." " .$value->discipline->name." ".$value->teachers[0]->name;    
					$lessonmas['start_date'] =  $value->date.' 00:00:00';
					$lessonmas['end_date'] 	 = $date2.' 00:00:00';
				   // var_dump($lessonmas);
				} else {
					$lessonmas['start_date'] = $start;
					$lessonmas['end_date'] 	 = $end;
				}
				$lessonmas['text'] 		 = $lessonText;
				//$lessonmas['subject'] 	 = "practice";
				
				$lessonmas_all[] = $lessonmas;
			}
		}
	
	
	} else {
	
		foreach($group as $value){
			
			$groupid = $value->identifiers->id;
			$catalog_type = $value->identifiers->catalog_type;
			$granrtype = $groupid.'_'.$catalog_type;
		
			if ($catalog_type==1) {
				
				$groupid_f = $groupid; 
			}  

		//$url = "http://217.69.201.114:10000/cdo_timing_tuicyn2/hs/campus/timetable/week/group/$groupid/1/$today";
		//$url = "http://217.69.201.114:10000/timetable/hs/campus/timetable/week/group/$groupid/1/$today";
		//$url = "http://217.69.201.114:10000/cdo_timing_tuicyn2/hs/campus/timetable/week/group/1000001/$id1c/$today";
			if ($USER->alternatename === "teacher")
			{
				//$url = "http://217.69.201.114:10000/timetable/hs/campus/v1/timetable/month/teacher/$id1c/$today";
			
				$url = "http://217.69.201.114:10000/timetable/hs/campus/v1/timetable/semester_teacher/$id1c/$semester";
				
			}
			else
			{
				//$url = "http://217.69.201.114:10000/timetable/hs/campus/v1/timetable/month/group/$granrtype/$dates";
				$url = "http://217.69.201.114:10000/timetable/hs/campus/v1/timetable/semester_group/$granrtype/$semester?include_e_courses=true"; 
				var_dump($url);
			}
		
			//echo $granrtype; 
			//echo $semester;
			// create a new cURL resource
			$myRequest = curl_init($url);
			// do a POST request, using application/x-www-form-urlencoded type
			curl_setopt($myRequest, CURLOPT_HTTPGET, TRUE);
			// credentials
			curl_setopt($myRequest, CURLOPT_USERPWD, "$username:$password");
			// returns the response instead of displaying it
			curl_setopt($myRequest, CURLOPT_RETURNTRANSFER, true);
			// do request, the response text is available in $response
			$response = curl_exec($myRequest);
			//var_dump($response);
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
			curl_close($myRequest);
			foreach ($json as $datearray)
			{
				$lessonarray = $datearray->items;
				foreach($lessonarray as $value){
					$start = $value->date . ' ' . $value->start_time;
					$end   = $value->date . ' ' . $value->end_time;
					if (user_has_role_assignment ($USER->id, 3)){
						$lessonText = "Каб. ".$value->classrooms[0]->room->name." ". $value->lesson_type->name ." " .$value->discipline->name." ".$value->groups[0]->name;
					} else
					{$lessonText = "Каб. ".$value->classrooms[0]->room->name." ". $value->lesson_type->name ." " .$value->discipline->name." ".$value->teachers[0]->name;}
					$lessonmas['id'] 		 = rand();
					
					$lessonmas['start_date'] = $start;
					$lessonmas['end_date'] 	 = $end;
					$lessonmas['text'] 		 = $lessonText;
					//$lessonmas['subject'] 	 = "practice";
					
					$lessonmas_all[] = $lessonmas;
				}
			}
	}
//}
// вот зздесь он заканчивается 

 //Добавляем практики

			$url = "http://217.69.201.114:10000/timetable/hs/campus/v1/educational_process_graph/group/real/month/$groupid_f/$today";

			// create a new cURL resource
			$myRequest = curl_init($url);
			// do a POST request, using application/x-www-form-urlencoded type
			curl_setopt($myRequest, CURLOPT_HTTPGET, TRUE);
			// credentials
			curl_setopt($myRequest, CURLOPT_USERPWD, "$username:$password");
			// returns the response instead of displaying it
			curl_setopt($myRequest, CURLOPT_RETURNTRANSFER, 1);
			// do request, the response text is available in $response
			$response_practice = curl_exec($myRequest);
			// status code, for example, 200
			$statusCode = curl_getinfo($myRequest, CURLINFO_HTTP_CODE);
			// close cURL resource, and free up system resources
			curl_close($myRequest);
			//var_dump($response_practice);
			$response_practice = str_replace("\r\n", NULL, $response_practice);
			$response_practice = preg_replace(
				'/
				^
				[\pZ\p{Cc}\x{feff}]+
				|
				[\pZ\p{Cc}\x{feff}]+$
			   /ux',
				'',
				$response_practice
			);
			$json = utf8_encode($response_practice);
			$json = json_decode($response_practice);

			foreach ($json as $datearray) {
				
				$start = $datearray->date . ' ' . '08:00:00';
				$end   = $datearray->date . ' ' . '22:00:00';
				//$start = $datearray->date . ' ' . '';
				//$end   = $datearray->date . ' ' . '';
				
				$practice['id'] 		= rand();
				$practice['start_date'] = $start;
				$practice['end_date'] 	= $end;
				$practice['text'] 		= $datearray->description;
				$practice['subject'] 	= 'practice';
				$lessonmas_all[] 		= $practice;
				//var_dump($datearray);
			}

//var_dump($lessonmas_all);






}



$query = 'SELECT * FROM `mdl_assign_submission` as a1 inner join mdl_assign as a2 on a1.assignment = a2.id where a1.userid = :id';
$userid=$USER->id; 
$results = $DB->get_records_sql($query, array('id' => $userid));

//$sd = date('dd/M/yyyy', $results->allowsubmissionsfromdate);
foreach ($results as $value) {
   
    $ed = date('Y-m-d', $value->duedate). ' 00:00:00'; // до какой даты
    $sd = date('Y-m-d', $value->allowsubmissionsfromdate). ' 00:00:00'; // ot какой даты
    $name = $value->name;
   
    $assigns['id'] 		    = rand();
    $assigns['start_date']  = $sd;
    $assigns['end_date'] 	= $ed;
	$assigns['text'] 		= $name;
	$assigns['subject'] 	= 'practice';
	
	$lessonmas_all[] 		= $assigns;
}


$lessonObj->data = $lessonmas_all;

$output = json_encode($lessonmas_all, JSON_UNESCAPED_UNICODE);

$output = str_replace("\r\n", NULL, $output);
$output = preg_replace(
    '/
    ^
    [\pZ\p{Cc}\x{feff}]+
    |
    [\pZ\p{Cc}\x{feff}]+$
   /ux',
    '',
    $output
);
//ob_end_clean();

echo $output;
?>