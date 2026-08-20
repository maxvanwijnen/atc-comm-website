

<?php 

// Include the database config file 
include_once '../../conf/db_pdo_connect.php'; 

function checkoutWallClockTimestamp($dateTimeString) {
    $dateTime = DateTime::createFromFormat('Y-m-d H:i:s', $dateTimeString, new DateTimeZone('UTC'));
    if ($dateTime instanceof DateTime) {
        return $dateTime->getTimestamp();
    }

    return strtotime($dateTimeString);
}

$now = date('Y-m-d H:i:s',time());




if(($_POST['step'] ?? '') == 1){ 
    
    $_SESSION['year'] = $_POST["year_id"] ?? '';

    // Fetch state data based on the specific country 
    //$query = "SELECT count(*) FROM events WHERE type='available' AND start_event LIKE '".$_POST['year_id']."%' AND start_event > '".$now."'"; 
    //$query = "SELECT count(*) FROM events WHERE type='available' AND start_event LIKE '".$_POST['year_id']."%' AND start_event > '".$now."'"; 
    $query = "SELECT count(*)
             FROM events 
             WHERE type='available' AND start_event  like '%".($_POST['year_id'] ?? '')."%' 
            OR type='reservation' 
             AND start_event  like '%".($_POST['year_id'] ?? '')."%' 
            GROUP BY start_event HAVING 
    COUNT(*) < 2
            AND start_event > NOW()
             ORDER BY id";

    $result = $db->prepare($query); 
    $result->execute(); 
    $number_of_rows = $result->fetchColumn(); 
    
    // Generate HTML of state options list 
    if($number_of_rows > 0){ 

       // $query = "SELECT start_event FROM events WHERE type='available' AND start_event LIKE '".$_POST['year_id']."%' AND start_event > '".$now."'"; 

         $query = "SELECT start_event
             FROM events 
             WHERE type='available' AND start_event  like '%".$_POST['year_id']."%' AND start_event > '".$now."'
             OR type='reservation' 
             AND start_event  like '%".$_POST['year_id']."%' 
             AND start_event > '".$now."'
            GROUP BY start_event HAVING 
            COUNT(*) < 2
            AND start_event > NOW()
             ORDER BY id";





        $events = $db->prepare($query); 
        $events->execute(); 
       

        $eventsArray = $events-> fetchAll(PDO::FETCH_ASSOC);

         echo '<option value="">Select month</option>'; 

         $monthsArray = array();
         foreach ($eventsArray as $key => $value) {
            
            $time = checkoutWallClockTimestamp($value['start_event']);
            $monthFull = gmdate("F", $time);
            $monthNumber = gmdate("m",$time);

            if (!in_array($monthNumber, $monthsArray)) {
                echo '<option value="'.$monthNumber.'">'.$monthFull.'</option>';
                $monthsArray[] = $monthNumber;
            }

           
            //$month = $value['start_event'];

             
         }

    }
    else { 
       echo '<option value="">Month not available</option>'; 
    } 
}
elseif(($_POST['step'] ?? '') == 2){ 
    // Fetch state data based on the specific country 
    //echo $_SESSION['year'].'asdasdasd<br><br><br>';
    $query = "SELECT count(*) FROM events WHERE type='available' AND start_event LIKE '".($_POST['year_id'] ?? '')."-".($_POST['month_id'] ?? '')."%'"; 

    $query = "SELECT count(*)
             FROM events 
             WHERE type='available' AND start_event  like '%".($_POST['year_id'] ?? '')."-".($_POST['month_id'] ?? '')."%'
             OR type='reservation' 
             AND start_event  like '%".($_POST['year_id'] ?? '')."-".($_POST['month_id'] ?? '')."%' 
            GROUP BY start_event HAVING 
            COUNT(*) < 2
            AND start_event > NOW()
             ORDER BY id";



    $result = $db->prepare($query); 
    $result->execute(); 
    $number_of_rows = $result->fetchColumn(); 
    
    // Generate HTML of state options list 
   
    if($number_of_rows > 0){ 

        //$query = "SELECT id, start_event, end_event FROM events WHERE type='available' AND start_event LIKE '".$_POST['year_id']."-".$_POST['month_id']."%'"; 

        $query = "SELECT id, start_event, end_event
             FROM events 
             WHERE type='available' AND start_event  like '%".$_POST['year_id']."-".$_POST['month_id']."%'
             OR type='reservation' 
             AND start_event  like '%".$_POST['year_id']."-".$_POST['month_id']."%' 
            GROUP BY start_event HAVING 
            COUNT(*) < 2
            AND start_event > NOW()
             ORDER BY start_event";

        $events = $db->prepare($query); 
        $events->execute(); 
       

        $eventsArray = $events-> fetchAll(PDO::FETCH_ASSOC);

         echo '<option value="">Select day</option>'; 

         foreach ($eventsArray as $key => $value) {
            $starttime = checkoutWallClockTimestamp($value['start_event']);
            $dayFull = gmdate("l M dS - H:i", $starttime);

            $endtime = checkoutWallClockTimestamp($value['end_event']);
            $endDayFull = gmdate("H:i", $endtime);

           

             echo '<option value="'.$value['id'].'">'.$dayFull.'-'.$endDayFull.'</option>'; 
         }

    }
    else { 
       echo '<option value="">day not available</option>'; 
    } 
  
 
} 
elseif ($_POST['step'] == 3) {

    $query = "SELECT id, start_event, end_event,type FROM events WHERE id = ?"; 
    $events = $db->prepare($query); 
    $events->execute(array($_POST['event_id'])); 

    $event= $events-> fetch(PDO::FETCH_ASSOC);

    //set cookie to for form.php, to determine wheter multiple candidates can be selected
    $var = $event['type'];
    setcookie("eventType", $var, time()+60*60*24*30, '/');
    

     $start_timestamp = checkoutWallClockTimestamp($event['start_event']);
     $end_timestamp = checkoutWallClockTimestamp($event['end_event']);

     $availableSeconds = $end_timestamp-$start_timestamp;
     $availableHalfHours = $availableSeconds / 1800;


     echo '<option value="">Select start time</option>'; 

    for ($i=1; $i <= $availableHalfHours; $i++) { 

        echo '<option value="'.$start_timestamp.'">'.gmdate('H:i',$start_timestamp).'</option>'; 
        $start_timestamp = $start_timestamp+1800;
    }
}
elseif ($_POST['step'] == 4) {
$query = "SELECT id, start_event, end_event FROM events WHERE id = ?"; 
    $events = $db->prepare($query); 
    $events->execute(array($_POST['event_id'])); 
   
    $event= $events-> fetch(PDO::FETCH_ASSOC);

     $start_timestamp = $_POST['start_time_id'];
     $end_timestamp = checkoutWallClockTimestamp($event['end_event']);

     $availableSeconds = $end_timestamp-$start_timestamp;
     $availableHalfHours = $availableSeconds / 1800;


     //echo '<option value="">Select amount of exams</option>'; 

    $end_time = $start_timestamp + 1800;
    //echo '<label>End time</label><input type="text" value="'.gmdate('H:i',$end_time).'" name="endTime">';
    echo '<label>End time</label><input type="hidden" value="'.$end_time.'" name="endTime"><div>'.gmdate('H:i',$end_time).'</div>';



    $time = checkoutWallClockTimestamp($event['start_event']);
    $dayFull = gmdate("d - l", $time);

    for ($i=1; $i <= $availableHalfHours; $i++) { 
        
        if (empty($minCandidates)) {
        	$minCandidates = $i;
        }
        else {
        	$minCandidates = $minCandidates + 2;
        }
      	
      	$maxCanditates = $minCandidates+1;
        $fromend = 60 * 30 * $i;
        $end_time = $start_timestamp + $fromend;

        //if ($_COOKIE['eventType'] == 'reservation' ) {
        //    echo '<option value="'.$end_time.'">'.date("H : i", $end_time).' - '.$minCandidates.' exam</option>'; 
        //}
        //else
        //{
        //    echo '<option value="'.$end_time.'">'.date("H : i", $end_time).' - '.$minCandidates.' / '.$maxCanditates.' exams</option>'; 
        //}


        
    }



}

       
/*

*/
    
         

?>
