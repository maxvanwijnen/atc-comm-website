<?php
require('../conf/functions.php');
$base_url = 'http://booking-test.atc-comm.com';
$form = '<div id="lpe-exam-register-window">
		<h3>Register for the LPE EXAM</h3>
		<form class="free_demo_form" action="lpeRegisterEN.php" class="fancybox" method="POST" >
			<label>Firstname*</label>
			<input type="text" placeholder="Firstname" name="firstName" value="'.($_POST['firstName'] ?? '').'">	
			<label>Lastname*</label>
			<input type="text" placeholder="Lastname" name="lastName" value="'.($_POST['lastName'] ?? '').'">
			<label>Email*</label>
			<input type="text" placeholder="Email" name="email" value="'.($_POST['email'] ?? '').'">
			<label>Address*</label>
			<input type="text" placeholder="Address" name="address" value="'.($_POST['address'] ?? '').'">
			<label>Postcode/ZIP code*</label>
			<input type="text" placeholder="Postcode/ZIP code" name="zipCode" value="'.($_POST['zipCode'] ?? '').'">
			<label>City*</label>
			<input type="text" placeholder="City" name="city" value="'.($_POST['city'] ?? '').'">	
			<div style="margin-top:10px;"><input type="checkbox" name="terms-of-agreement" id="terms-of-agreement" value="true">
			<label style="display:inline;font-weight:normal;color:#444;font-size:12px;" for="terms-of-agreement">Ik ga akkoord met de</label><a style="color:#77a0b3;text-decoration:none;font-size:0.8em;" href="https://www.atc-comm.com/website/docs/Algemene-voorwaarden.pdf" target="_BLANK">algemene voorwaarden</a></div>
			<input type="submit"  name="lpe_send" value="Continue">
		</form>
</div>';

echo '<html>
<head>
<title>ATC-COMM | LPE Register Form</title>
<link media="screen" href="'.$base_url.'/styles/styles.css" rel="stylesheet" type="text/css">
<style>
body{
background:#f9f9f9;
}</style>
</head>
<body>';

if(isset($_POST['lpe_send'])){
	if(empty($_POST['firstName'])){
		$msg[] = 'Please fill in your firstname';
	}
	if(empty($_POST['lastName'])){
		$msg[] = 'Please fill in your lastname';
	}
	if(empty($_POST['email'])){
		$msg[] = 'Please fill in your email';
	}
	if(empty($_POST['address'])){
		$msg[] = 'Please fill in your address';
	}
	if(empty($_POST['zipCode'])){
		$msg[] = 'Please fill in your postcode / ZIPCode';
	}
	if(empty($_POST['city'])){
		$msg[] = 'Please fill in your city';
	}
	if(empty($_POST['terms-of-agreement'])){
		$msg[] = 'Please accept our terms of agreement';
	}
	if(!empty($msg)){
		foreach ($msg as $key => $value) {
			echo $value.'<br>';
		}
		echo $form;
	}
	else{
		echo 'submit';
	}
}
else {
echo $form;
}
echo '</body></html>';
?>