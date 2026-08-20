<?php
    $response['order_id'] = 'VO1324564';
	$response['amount'] = 55;
	$response['response_code'] = 200;

	$json_response = json_encode($response);
	echo $json_response;
	http_response_code(200);
?>