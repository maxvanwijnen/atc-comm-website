<?php


ob_start();
// Database
$db_host = 'localhost';
$db_user = 'mwwebdev';
$db_pass = 'h0YcRTb1rSf7';
$db_dbname = 'mwwebdev_atc';

$db = new PDO('mysql:host='.$db_host.';dbname='.$db_dbname.';charset=utf8', $db_user, $db_pass);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);




$type = "VFR";

if($type == 'VFR' OR $type == 'IFR' OR $type == 'REFRESHER') {

    /** GET start dates>**/
    $start_date_Query = $db->prepare('SELECT * FROM course_data WHERE start_date > ? AND course_type = ? ORDER BY start_date ASC');
    //	Run query
    $start_date_Query->execute(array(mktime() - 86400, $type));
    $startDates = $start_date_Query->fetchAll(PDO::FETCH_ASSOC);


    echo 'startDates';
    print_r($startDates);
}

echo 'hallo';


?>