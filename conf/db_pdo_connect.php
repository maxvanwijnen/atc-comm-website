<?php

ob_start();
  // Database
    $db_host = 'localhost';
    $db_user = 'mwwebdev';
    $db_pass = 'h0YcRTb1rSf7';
    $db_dbname = 'mwwebdev_atc';

    $db = new PDO('mysql:host='.$db_host.';dbname='.$db_dbname.';charset=utf8mb4', $db_user, $db_pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
$db->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");

?>