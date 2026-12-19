<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth(true);

include('conf/db_connect.php');
//insert.php



if(isset($_POST["title"]))
{
 $query = "
 INSERT INTO events
 (title, start_event, end_event, type, customer_id, flight_rules, flight_rules_lock) 
 VALUES (:title, :start_event, :end_event, :type, :customer_id, :flight_rules, :flight_rules_lock)
 ";
 $statement = $connect->prepare($query);
 $statement->execute(
  array(
   ':title'  => $_POST['title'],
   ':start_event' => $_POST['start'],
   ':end_event' => $_POST['end'],
   ':type' => $_POST['type'],
   ':customer_id' => $_POST['customer_id'],
   ':flight_rules' => $_POST['flight_rules'] ?? 'IFR/VFR',
   ':flight_rules_lock' => $_POST['flight_rules'] ?? 'IFR/VFR'

  )
 );
}


?>