<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth(true);

include 'conf/db_connect.php';
//update.php

$connect = new PDO('mysql:host=localhost;dbname=mwwebdev_atc', 'mwwebdev', 'h0YcRTb1rSf7');

if(isset($_POST["id"]))
{
 $query = "
 UPDATE events 
 SET title=:title, start_event=:start_event, end_event=:end_event, type=:type
 WHERE id=:id
 ";
 $statement = $connect->prepare($query);
 $statement->execute(
  array(
   ':title'  => $_POST['title'],
   ':start_event' => $_POST['start'],
   ':end_event' => $_POST['end'],
   ':type' => 'available',
   ':id'   => $_POST['id']
  )
 );
}

?>