<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth(true);

include('conf/db_connect.php');
//delete.php

if(isset($_POST["id"]))
{
 
 $query = "
 DELETE from events WHERE id=:id
 ";
 $statement = $connect->prepare($query);
 $statement->execute(
  array(
   ':id' => $_POST['id']
  )
 );
}

?>