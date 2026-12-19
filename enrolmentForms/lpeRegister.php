<?php

//old can be removed?
exit;


require('../conf/functions.php');
require('../conf/db_pdo_connect.php');
require('../modules/PHPMailer/PHPMailerAutoload.php');

$type = strtoupper($_GET['type'] ?? '');
/** Checks whether lang is set in the url, if not set default nl, necessary  for the query below in this file**/
if (empty($_GET['lang'])) {
	$lang = 'nl';
} else {
	$lang = $_GET['lang'] ?? '';
}



//Define fields
$form = array();

$form['nl']['firstName'] = 'Voornaam (zoals vermeld op het brevet)';
$form['nl']['lastName'] = 'Achternaam (zoals vermeld op het brevet)';
$form['nl']['email'] = 'Email';
$form['nl']['address'] = 'Adres';
$form['nl']['zipCode'] = 'Postcode';
$form['nl']['city'] = 'Plaats';
$form['nl']['country'] = 'Land';
$form['nl']['i-accept'] = 'Ik ga akkoord met de';
$form['nl']['terms-of-agreement'] = 'algemene voorwaarden';

$form['en']['firstName'] = 'Firstname (as shown on the license)';
$form['en']['lastName'] = 'Lastname (as shown on the license)';
$form['en']['email'] = 'Email';
$form['en']['address'] = 'Address';
$form['en']['zipCode'] = 'Postcode/ZIP code';
$form['en']['city'] = 'City';
$form['en']['country'] = 'Country';
$form['en']['i-accept'] = 'I accept the';
$form['en']['terms-of-agreement'] = 'terms of agreement';

$message['nl']['title'] = 'Meld u aan voor het '.$type.' examen';
$message['en']['title'] = 'Enrol yourself in the '.$type.' exam';

$message['nl']['confirm'] = 'Dank voor het aanmelden, wij nemen spoedig contact met u op';
$message['en']['confirm'] = 'Thank you for the application, we will contact you as soon as possible';

$message ['nl']['greating'] = 'Geachte heer/mevrouw';
$message ['en']['greating'] = 'Dear Sir/Madam';

$message ['nl']['backButton'] = 'Terug';
$message ['en']['backButton'] = 'Back';
//$email['nl']['preText'] = '';


$base_url = 'https://www.atc-comm.com';

//Create form fields based on the set language
foreach ($form as $language => $field) {
	//if the language in the array is the same as the one set on the webpage
	if($language == $lang){
		//Get all the fields for this language
		foreach ($field as $ident => $value) {
			if ($ident == 'i-accept' or $ident=='terms-of-agreement') {
				//do nothing
			}
			else {
				$formFields .= '<label>'.$value.'*</label>
				<input type="text" placeholder="'.$value.'" name="'.$ident.'" value="'.$_POST[$ident].'">';
			}
		}
	}
}




$form = '<div id="lpe-exam-register-window">
		<form class="free_demo_form" action="lpeRegister.php?lang='.$lang.'" class="fancybox" method="POST" id="lpe_register_form">
		'.$formFields.'
			<input type="hidden" name="enrolment-type" value="'.$type.'">
			
			<div style="margin-top:10px;"><input type="checkbox" name="terms-of-agreement" id="terms-of-agreement" value="true">
			<label style="display:inline;font-weight:normal;color:#444;font-size:12px;" for="terms-of-agreement">'.$form[$lang]['i-accept'].'</label><a style="color:#77a0b3;text-decoration:none;font-size:0.8em;" href="https://www.atc-comm.com/website/docs/Algemene-voorwaarden.pdf" target="_BLANK">'.$form[$lang]['terms-of-agreement'].'</a></div>
			<input type="hidden" name="recaptcha_response" id="recaptchaResponse">
			<input type="submit"  name="lpe_send" value="Continue">

		</form>
</div>';

echo '<html>
<head>
<title>ATC-COMM | LPE Register Form</title>
<link media="screen" href="'.$base_url.'/website/styles/styles.css" rel="stylesheet" type="text/css">
<style>
body{
background:#f9f9f9;
}</style>

<script src="https://www.google.com/recaptcha/api.js?render=6LfISbQZAAAAAM54IAT7T1aUQRdJWWVkaxH_s3f9"></script>
<script>
        grecaptcha.ready(function () {
            grecaptcha.execute(\'6LfISbQZAAAAAM54IAT7T1aUQRdJWWVkaxH_s3f9\', { action: \'contact\' }).then(function (token) {
                var recaptchaResponse = document.getElementById(\'recaptchaResponse\');
                recaptchaResponse.value = token;
            });
        });
</script>

</head>
<body><h3>'.$message[$lang]['title'].'</h3>';

if(isset($_POST['lpe_send'])){
	if(empty($_POST['firstName'])){
		$msg['nl'][] = 'Gelieve uw voornaam in te vullen';
		$msg['en'][] = 'Please fill in your firstname';
	}
	if(empty($_POST['lastName'])){
		$msg['nl'][] = 'Gelieve uw achternaam in te vullen';
		$msg['en'][] = 'Please fill in your lastname';
	}
	if(empty($_POST['email'])){
		$msg['nl'][] = 'Gelieve uw email in te vullen';
		$msg['en'][] = 'Please fill in your email';
	}
	if(empty($_POST['country'])){
		$msg['nl'][] = 'Gelieve uw land in te vullen';
		$msg['en'][] = 'Please fill in your country';
	}
	if(empty($_POST['address'])){
		$msg['nl'][] = 'Gelieve uw adres in te vullen';
		$msg['en'][] = 'Please fill in your address';
	}
	if(empty($_POST['zipCode'])){
		$msg['nl'][] = 'Gelieve uw postcode in te vullen';
		$msg['en'][] = 'Please fill in your Postcode/ZIP code';
	}
	if(empty($_POST['city'])){
		$msg['nl'][] = 'Gelieve uw plaats in te vullen';
		$msg['en'][] = 'Please fill in your city';
	}
	if(empty($_POST['terms-of-agreement'])){
		$msg['nl'][] = 'U dient akkoord te gaan met de algemene voorwaarden';
		$msg['en'][] = 'Please accept our terms of agreement';
	}


	if(!empty($msg[$lang])){
		foreach ($msg[$lang] as $key => $value) {
			echo $value.'<br>';
		}
		echo $form;
	}
	else{

		$sql = "INSERT INTO lpe_customers SET firstName = ?,
						lastName = ?,
						email = ?,
						country = ?,
						address = ?,
						zipCode = ?,
						city = ?,
						register_time = ?,
						lang = ?
						";


			$stmt = $db->prepare($sql);
			$stmt->execute(array($_POST['firstName'],$_POST['lastName'],$_POST['email'],$_POST['country'],$_POST['address'],$_POST['zipCode'],$_POST['city'].'enrolment',time(),$lang));
			$affected_rows = $stmt->rowCount();

			if($affected_rows == 1){
				//include('mails/lpeMailNL.php');
				/**GET CV INfO FROM DB**/
				$mailQuery = $db -> prepare('SELECT * FROM mails WHERE type=? AND lang = ?');

				 //	Run query
				$mailQuery-> execute(array('lpeRegister',$lang));

				$lpeMail = $mailQuery-> fetch(PDO::FETCH_ASSOC);


				$mail = new PHPMailer;
				$mail->CharSet = 'UTF-8';
				$mail->setFrom('info@atc-comm.com', 'Richard Meinders');
				$mail->addAddress($_POST['email'], $_POST['firstName'].' '.$_POST['lastName']);     // Add a recipient
				//$mail->Subject = 'Uw aanvraag voor het LPE examen';
				$mail->AddBCC("info@atc-comm.com", "Richard Meinders");
				$mail->AddBCC("maxvanwijnen@gmail.com", "Max van Wijnen");
				$mail->Subject = $lpeMail['subject'];
				//$mail->Body    = $mailContent;
				$mail->Body    = '<div style="background:white;border:1px solid #ededed;border-radius:5px;width:94%;padding:2%;margin-bottom:20px;"><p>'.$message[$lang]['greating'].' '.$_POST['lastName'].'</p>'.$lpeMail['content'].'</div><div style="width:94%; background-color:#f4f4f4; padding:2%; border-radius:4px;"><p>
<strong>ATC-Comm</strong><br>
Aviation Communication and ICAO aviation language testing<br>
JAR training facility RT NL-RTF-301/1<br>
Dutch Chamber of Commerce Number 0112 1749<br>
info@atc-comm.com<br>
www.atc-comm.com<br>
+31 (0)6 - 549 11905<br>
Straatweg 17 8531 PX<br>
Lemmer The Netherlands<br>
</p></div>


<p style="font-size:0.7em;">
This e-mail and any attachment is intended for the addressee(s) only. If you have received this e-mail by mistake please notify the sender by return e-mail, and delete this e-mail. Unauthorised use, disclosure or copying of this e-mail and any attachment is prohibited. Opinions, conclusions and other information in this message that do not relate to the official business of Air Traffic Control – Communication (ATC-Comm) shall be understood as neither given nor endorsed by it. ATC-Comm shall not be liable for the incorrect or incomplete transmission of this e-mail or any attachment, nor responsible for any delay in receipt.
</p>';
				/**$mail->Body    = '<div style="color:black;"><h1>Gratis DEMO aangevraagd</h1>
				<hr>
									<h2>Klant gegegevens</h2>

									<ul style="padding:0px;list-style:none;color:black;">
										<li><strong>Voornaam</strong> '.$_POST['firstname'].'</li>
										<li><strong>Achternaam</strong> '.$_POST['lastname'].'</li>
										<li><strong>Email</strong> '.$_POST['email'].'</li></ul></div>';
										**/
				$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
				//$mail->addReplyTo('info@example.com', 'Information');

				//$mail->addCC('cc@example.com');
				//$mail->addBCC('bcc@example.com');$mail->setFrom('from@example.com', 'Mailer');





				// Build POST request:
                $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
                $recaptcha_secret = '6LfISbQZAAAAACMDJytnF9RRVeevslJVKGM-R0eu';
                $recaptcha_response = $_POST['recaptcha_response'];

                // Make and decode POST request:
                $recaptcha = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
                $recaptcha = json_decode($recaptcha);



                if ($recaptcha->score >= 0.5 or empty($recaptcha->score)) {
					if($mail->send()) {
						echo '<span class="actionMessage">'.$message[$lang]['confirm'].'</span>';
						echo '<input type="button" value="'.$message[$lang]['backButton'].'" class="fancyBoxCloseButton" onclick="javascript:parent.jQuery.fancybox.close();">';
					}
				}
				else {
					 echo 'Recaptcha Error';


                    $finalMessage = 'Robot op het aanmeld formulier met score '.$recaptcha->score;
                    echo $finalMessage;







				}

			}
	}
}
else {
echo $form;
}
echo '</body></html>';
?>
