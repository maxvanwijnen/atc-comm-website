<?php
require('../conf/functions.php');
require('../conf/db_pdo_connect.php');

$type = strtoupper($_GET['type'] ?? '');


if (empty($_GET['lang'])) {
	$lang = 'nl';
} else {
	$lang = $_GET['lang'] ?? '';
}

//define months
date_default_timezone_set('Europe/Amsterdam');
$months = array();
$months['en'][1] = 'January';
$months['en'][2] = 'February';
$months['en'][3] = 'March';
$months['en'][4] = 'April';
$months['en'][5] = 'May';
$months['en'][6] = 'June';
$months['en'][7] = 'July';
$months['en'][8] = 'August';
$months['en'][9] = 'September';
$months['en'][10] = 'October';
$months['en'][11] = 'November';
$months['en'][12] = 'December';

$months['nl'][1] = 'Januari';
$months['nl'][2] = 'Februari';
$months['nl'][3] = 'Maart';
$months['nl'][4] = 'April';
$months['nl'][5] = 'Mei';
$months['nl'][6] = 'Juni';
$months['nl'][7] = 'Juli';
$months['nl'][8] = 'Augustus';
$months['nl'][9] = 'September';
$months['nl'][10] = 'Oktober';
$months['nl'][11] = 'November';
$months['nl'][12] = 'December';

$now = new DateTime('now');
$currentDay = $now->format('d');
$currentMonth = $now->format('m');
$currentYear = $now->format('Y');


//Define fields
$form = array();

$form['nl']['firstName'] = 'Voornaam';
$form['nl']['lastName'] = 'Achternaam';
$form['nl']['dob'] = 'Geboortedatum';
$form['nl']['phone'] = 'Telefoon';
$form['nl']['email'] = 'Email';

$form['nl']['address'] = 'Adres';
$form['nl']['zipCode'] = 'Postcode';
$form['nl']['city'] = 'Plaats';
$form['nl']['country'] = 'Land';



$form['nl']['start_date'] = 'Start datum cursus';
$form['nl']['i-accept'] = 'Ik ga akkoord met de';
$form['nl']['terms-of-agreement'] = 'algemene voorwaarden';

$form['en']['firstName'] = 'Firstname';
$form['en']['lastName'] = 'Lastname';
$form['en']['dob'] = 'Date of Birth';
$form['en']['phone'] = 'Phone';
$form['en']['email'] = 'Email';

$form['en']['address'] = 'Address';
$form['en']['zipCode'] = 'Postcode/ZIP code';
$form['en']['city'] = 'City';
$form['en']['country'] = 'Country';


$form['en']['start_date'] = 'Course start date';
$form['en']['i-accept'] = 'I accept the';
$form['en']['terms-of-agreement'] = 'terms of agreement';


$message['nl']['title'] = 'Meld u aan voor de cursus '.$type.' RT';
$message['en']['title'] = 'Enrol yourself in the '.$type.' RT course';

$message['nl']['submit'] = 'Aanmelden';
$message['en']['submit'] = 'Enrol';
//echo '<span class="actionMessage">Dank voor het aanmelden, wij nemen spoedig contact met u op</span>';
$message['nl']['confirm'] = 'Dank voor het aanmelden, wij nemen spoedig contact met u op';
$message['en']['confirm'] = 'Thank you for your subscription, we will contact you as soon as possible';

$message['nl']['greating'] = 'Geachte heer/mevrouw';
$message['en']['greating'] = 'Dear Sir/Madam';

$message['nl']['backButton'] = 'Terug';
$message['en']['backButton'] = 'Back';


$base_url = 'http://booking-test.atc-comm.com';

$end_date = date("Y");


$dobSelect .= '<label>'.$form[$lang]['dob'].'*</label><select name="day">';
	for($i = 1; $i<= 31; $i++){
		if($currentDay == $i){
 			$select = 'SELECTED';
 		}
 		else {
			$select = '';
		}
		$dobSelect .= '<option value="'.$i.'" '.$select.'>'.$i.'</option>';
	}
$dobSelect .= '</select>
<select name="month">';
foreach($months[$lang] as $key => $value){
	if($currentMonth == $key){
 		$select = 'SELECTED';
 	}
 	else {
		$select = '';
	}
	$dobSelect .= '<option value="'.$key.'" '.$select.'>'.$value.'</option>';
}

$dobSelect .= '</select>
<select name="year">';
 	for($i = date("Y")-100;$i <= $end_date; $i++){
 	if($currentYear == $i){
 		$select = 'SELECTED';
 	}
 	else {
		$select = '';
	}
		$dobSelect .= '<option value="'.$i.'" '.$select.'>'.$i.'</option>';
	}
$dobSelect .= '</select>';

if($type == 'VFR' OR $type == 'IFR' OR $type == 'REFRESHER') {

/** GET start dates>**/
$start_date_Query = $db -> prepare('SELECT * FROM course_data WHERE start_date > ? AND course_type = ? ORDER BY start_date ASC');
 //	Run query
$start_date_Query-> execute(array(mktime()-86400,$type));
$startDates = $start_date_Query-> fetchAll(PDO::FETCH_ASSOC);

$start_date_select = '<label>'.$form[$lang]['start_date'].'*</label><select name="start_date">';
foreach ($startDates as $key => $date) {
	$start_date_select .= '<option value="'.$date['start_date'].'">'.date('d-m-Y',$date['start_date']).' - '.$date['time'].'</option>';
}
$start_date_select .= '</select>';
} else {
	$start_date_select = '<input type="hidden" value="0" name="start_date">';
}


//Create form fields based on the set language
foreach ($form as $language => $field) {
	//if the language in the array is the same as the one set on the webpage
	if($language == $lang){
		//Get all the fields for this language
		foreach ($field as $ident => $value) {

			if ($ident == 'i-accept' or $ident=='terms-of-agreement') {
				//do nothing
			}
			else if($ident == "dob"){
					$formFields .= $dobSelect;
			} elseif ($ident == "start_date") {
				$formFields .= $start_date_select;
			}
			else {
				$formFields .= '<label>'.$value.'*</label>
				<input type="text" placeholder="'.$value.'" name="'.$ident.'" value="'.$_POST[$ident].'">';
			}



		}
	}
}







$form = '<div id="lpe-exam-register-window">
		<form class="free_demo_form" action="rtRegister.php?lang='.$lang.'" class="fancybox" method="POST" >
		'.$formFields.'
			<input type="hidden" name="enrolment-type" value="'.$type.'">
			<div style="margin-top:10px;"><input type="checkbox" name="terms-of-agreement" id="terms-of-agreement" value="true">
			<label style="display:inline;font-weight:normal;color:#444;font-size:12px;" for="terms-of-agreement">'.$form[$lang]['i-accept'].'</label><a style="color:#77a0b3;text-decoration:none;font-size:0.8em;" href="https://www.atc-comm.com/website/docs/Algemene-voorwaarden.pdf" target="_BLANK">'.$form[$lang]['terms-of-agreement'].'</a></div>
			<input type="hidden" name="recaptcha_response" id="recaptchaResponse">
			<input type="submit"  name="lpe_send" value="'.$message[$lang]['submit'].'">
		</form>
</div>';

echo '<html>
<head>
<title>ATC-COMM | RT Register Form</title>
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
	$dob = $_POST['day'].'-'.$_POST['month'].'-'.$_POST['year'];
	$dob = strtotime($dob);


	
	$now = strtotime(date("d")."-".date("m")."-".date("Y"));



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
	if($dob == $now){
		$msg['nl'][] = 'Gelieve uw geboortedatum in te vullen';
		$msg['en'][] = 'Please fill in your date of birth';
	}
	if(empty($_POST['terms-of-agreement'])){
		$msg['nl'][] = 'Gelieve akkoord te gaan met de algemene voorwaarden';
		$msg['en'][] = 'Please accept our terms of agreement';
	}
	
	if(!empty($msg[$lang])){
		foreach ($msg[$lang] as $key => $value) {
			echo $value.'<br>';
		}
		echo $form;
	}
	else{
		//echo $dob
		//print_r($_POST);
			$sql = "INSERT INTO rt_customers SET firstName = ?,
						lastName = ?,
						email = ?,
						country = ?,
						address = ?,
						zipCode = ?,
						city = ?,
						dob = ?,
						phoneNumber = ?,
						courseType = ?,
						start_date = ?,
						register_time = ?
						";


			$stmt = $db->prepare($sql);
			$stmt->execute(array($_POST['firstName'],$_POST['lastName'],$_POST['email'],$_POST['country'],$_POST['address'],$_POST['zipCode'],$_POST['city'],$dob,$_POST['phone'],$_POST['enrolment-type'],$_POST['start_date'],time()));
			$affected_rows = $stmt->rowCount();

			if($affected_rows == 1){
				require('../conf/db_pdo_connect.php');
				require('../modules/PHPMailer/PHPMailerAutoload.php');

				//include('mails/lpeMailNL.php');
				/**GET CV INfO FROM DB**/
				$mailQuery = $db -> prepare('SELECT * FROM mails WHERE type=? AND lang = ?');

				 //	Run query
				$mailQuery-> execute(array('rtInfo',$lang));

				$rtMail = $mailQuery-> fetch(PDO::FETCH_ASSOC);



				/** GET start dates>**/
				$start_date_Query = $db -> prepare('SELECT * FROM course_data WHERE start_date = '.$_POST['start_date'].'');
				 //	Run query
				$start_date_Query-> execute(array());
				$startDateFromDB = $start_date_Query-> fetch(PDO::FETCH_ASSOC);

				
				//MailchimpLink

				$MailchimpLinkQuery = $db -> prepare('SELECT name,value FROM settings WHERE name = "mailChimpLink'.strtoupper($lang).'"');

				 //	Run query
				$MailchimpLinkQuery -> execute(array());

				$MailchimpLink = $MailchimpLinkQuery -> fetch(PDO::FETCH_ASSOC);




				$mail = new PHPMailer;
				$mail->CharSet = 'UTF-8';
				$mail->setFrom('info@atc-comm.com', 'Richard Meinders');
				$mail->addAddress($_POST['email'], $_POST['firstName'].' '.$_POST['lastName']);     // Add a recipient
				$mail->AddBCC("info@atc-comm.com", "Richard Meinders");
				//$mail->AddBCC("maxvanwijnen@gmail.com", "Max van Wijnen");
				//$mail->Subject = 'Uw aanvraag voor het LPE examen';
				$mail->Subject = $rtMail['subject'];
				//$mail->Body    = $mailContent;


				date_default_timezone_set('Europe/Amsterdam');
				$startDateFormatted = date("F j, Y", $_POST['start_date']);
				$start_date_info['en'] = '<strong>Your starting date:</strong> '.$startDateFormatted.'<br><strong>Your starting time:</strong> '.$startDateFromDB['time'].'<br><strong>Full course date list:</strong> <a href="https://www.atc-comm.com/en/rt-training/#rt-course-data">click here</a>';
				$start_date_info['nl'] = '<strong>Uw start datum:</strong> '.$startDateFormatted.'<br><strong>Uw start tijd:</strong> '.$startDateFromDB['time'].'<br><strong>Volledige lijst met cursusdata:</strong> <a href="https://www.atc-comm.com/nl/rt-training/#rt-course-data">Klik hier</a>';

				$rtMail['content'] = str_replace('[booking-details]', $start_date_info[$lang] , $rtMail['content']);


				$mail->Body    = '<div style="background:white;border:1px solid #ededed;border-radius:5px;width:94%;padding:2%;margin-bottom:20px;"><p>'.$message[$lang]['greating'].' '.$_POST['lastName'].'</p>'.$rtMail['content'].'</div><div style="width:94%; background-color:#f4f4f4; padding:2%; border-radius:4px;"><p>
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

                if ($recaptcha->score >= 0.5) {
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
