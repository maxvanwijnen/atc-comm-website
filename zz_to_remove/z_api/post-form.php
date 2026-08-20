<?php
function cors() {

    // Allow from any origin
    if (isset($_SERVER['HTTP_ORIGIN'])) {
        // Decide if the origin in $_SERVER['HTTP_ORIGIN'] is one
        // you want to allow, and if so:
        header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Max-Age: 86400');    // cache for 1 day
    }

    // Access-Control headers are received during OPTIONS requests
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {

        if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD']))
            // may also be using PUT, PATCH, HEAD etc
            header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

        if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))
            header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");

        exit(0);
    }

    echo "You have CORS!";
}
cors();

header('Content-Type: application/json');


// prepare data to return
$dataToReturn = [];

// populate the data as you need
$dataToReturn = json_decode(file_get_contents('php://input'));

// Output the JSON string with appropriate header

$test = json_encode($dataToReturn);


$clientData[] = '';
$testString = 'bladiebla';

$testString = print_r($test,true);

// foreach ($dataToReturn[0]->columns[0]->fields as $field => $value) {
// 	$clientData[$value->name] = $value->savedValue;


// }
// foreach ($dataToReturn[0]->columns[1]->fields as $field => $value) {
// 	$clientData[$value->name] = $value->savedValue;
// }

// foreach ($clientData as $key => $value) {
// 	$testString .= $key.' : '.$value .',';
// }




$myfile = fopen("newfile3.txt", "w") or die("Unable to open file!");
$txt = $test;
/*fwrite($myfile, $dataToReturn[0]->columns[0]->fields[0]->prettyName. ' '.$dataToReturn[0]->columns[0]->fields[0]->savedValue);*/
fwrite($myfile, $testString);
fclose($myfile);
?>