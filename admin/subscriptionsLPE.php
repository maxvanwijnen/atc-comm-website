<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

require('../modules/PHPMailer/PHPMailerAutoload.php');
include('classes/customer.class.php');

date_default_timezone_set('Europe/Amsterdam');
if(empty($_GET['lang'])){
	$_GET['lang'] = 'nl';
}

$filterInMoneyBird = 'CHECKED';

if ($_GET['action'] == 'sync' AND isset($_GET['id'])) {
	
	$customer = new Customer($db);
	$customer->setType('lpe');
	$customer->setAllFromDB($_GET['id']);
	print_r($customer->syncToMoneyBird());
	//header('Location:'.$thisPage);
}


function sendEmail ($firstName,$lastName,$email,$prepaidCode,$lang){


	require('../conf/db_pdo_connect.php');
	/**GET CV INfO FROM DB**/
	$mailQuery = $db -> prepare('SELECT * FROM mails WHERE type=? AND lang =?');

	//	Run query
	$mailQuery-> execute(array('sendCode',$lang));

	$codeMail = $mailQuery-> fetch(PDO::FETCH_ASSOC);

	if ($lang == 'en') {
		$firstWord = 'Dear';
	} else {
		$firstWord = 'Geachte';
	}

	$prepaidCode = $prepaidCode;
	$emailPreText = '<p>' . $firstWord . ' '.$firstName.' '.$lastName.'</p>';
	//include('mail/sendCode.php');

	$mail = new PHPMailer;
	$mail->CharSet = 'UTF-8';
	$mail->setFrom('info@atc-comm.com', 'Richard Meinders');
	$mail->addAddress($email, $firstName.' '.$lastName);     // Add a recipient

	//Add attachment
	//$mail->AddAttachment("mail/attachments/Steen Sandal.pdf");
	//$mail->AddAttachment("mail/attachments/Nyt LPA cert. ulrik.pdf");
	//$mail->AddAttachment("mail/attachments/LPA Wind Andersen.pdf");
	//$mail->AddAttachment("mail/attachments/LPA Tamsen.pdf");
	//$mail->AddAttachment("mail/attachments/caa approval Aviation eLearning ApS.pdf");


	$mail->Subject = $codeMail['subject'];
	//$mail->Body    = $mailContent;
	$mail->Body = '<div style="background:white;border:1px solid #ededed;border-radius:5px;width:94%;padding:2%;margin-bottom:20px;">'.$emailPreText.''.str_replace("**$**prepaidCode**$**",'<strong>'.$prepaidCode.'</strong>',$codeMail['content']).'</div><div style="width:94%; background-color:#f4f4f4; padding:2%; border-radius:4px;"><p>
<strong>ATC-Comm</strong><br>
Aviation Communication and ICAO aviation language testing<br>
JAR training facility RT NL-RTF-301/1<br>
Dutch Chamber of Commerce Number 0112 1749<br>
info@atc-comm.com<br>
www.atc-comm.com<br>
+31 (0) 514 - 533 755<br>
+31 (0)6 - 549 11905<br>
Straatweg 17 8531 PX<br>
Lemmer The Netherlands<br>
</p></div>


<p style="font-size:0.7em;">
This e-mail and any attachment is intended for the addressee(s) only. If you have received this e-mail by mistake please notify the sender by return e-mail, and delete this e-mail. Unauthorised use, disclosure or copying of this e-mail and any attachment is prohibited. Opinions, conclusions and other information in this message that do not relate to the official business of Air Traffic Control – Communication (ATC-Comm) shall be understood as neither given nor endorsed by it. ATC-Comm shall not be liable for the incorrect or incomplete transmission of this e-mail or any attachment, nor responsible for any delay in receipt.
</p>';
	$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

	if($mail->send()) {
		echo '<div class="actionMessage goodMessage">De email is succesvol verzonden</div>';
	}else {
		echo '<div class="actionMessage errorMessage">Helaas, er ging iets mis</div>';
	}

}


if(isset($_POST['save'])){


	$sql = "UPDATE lpe_customers SET firstName = ?,
				lastName = ?,
				email = ?,
				country = ?,
				address = ?,
				zipCode = ?,
				city = ?,
				code = ?,
				lang = ?

				WHERE id = ?";


	$stmt = $db->prepare($sql);
	$stmt->execute(array($_POST['firstName'] ?? '',$_POST['lastName'] ?? '',$_POST['email'] ?? '',$_POST['country'] ?? '',$_POST['address'] ?? '',$_POST['zipCode'] ?? '',$_POST['city'] ?? '',$_POST['code'] ?? '',$_POST['lang'] ?? '',$_POST['id'] ?? ''));
	$affected_rows = $stmt->rowCount();

	if($affected_rows == 1){
		$message = '<div class="actionMessage goodMessage">Klant opgeslagen</div>';
	}
}

if(isset($_GET['customer'])){
	echo '<div class="row"><a class="blueButton" href="'.$base_url.'/website/admin/login.php?page=subscriptionsLPE&lang='.$_GET['lang'].'">Terug</a></div>';

	/**GET LPE-ITEMS FROM DB**/
	$customerQuery = $db -> prepare('SELECT id,firstName,lastName,email,country,address,zipCode,city,code,lang,lpeExam,prepCourse,placementTest FROM lpe_customers WHERE id =?');
	//	Run query
	$customerQuery-> execute(array($_GET['customer']));
	$customer = $customerQuery-> fetch(PDO::FETCH_ASSOC);

    $lpeExamPretty = $customer['lpeExam'] == "true" ? "	✔" : "❌";
    $prepCoursePretty = $customer['prepCourse'] == "true" ? "	✔" : "❌";
    $placementTestPretty = $customer['placementTest'] == "true" ? "	✔" : "❌";

	if($_GET['action']=='sendCode' AND !empty($customer['code'])){

		if ($customer['lang'] == 'en') {
			$mailLanguage = 'en';
		} else {
			$mailLanguage = 'nl';
		}

		sendEmail($customer['firstName'],$customer['lastName'],$customer['email'],$customer['code'],$mailLanguage);

	} elseif ($_GET['action']=='sendCode' AND empty($customer['code'])) {
		echo '<div class="actionMessage errorMessage">Er is geen code ingevuld, sla het formulier op, alvorens een code te verzenden.</div>';
	}


	echo '<div class="editorAreaCenter">';
	//print_r($pageItems);
	if(isset($message)){
		echo $message;
	}


	$languages['nl'] = 'Nederlands';
	$languages['en'] = 'Engels';
	$languages['nb'] = 'Niet bekend (standaard NL)';

	echo '<form class="editorForm"  method="POST" action="'.$base_url.'/website/admin/login.php?page=subscriptionsLPE&lang='.$_GET['lang'].'&customer='.$_GET['customer'].'">
	<ul>
		<li>
			<label>VOORNAAM</label>
			<input type="text" name="firstName" value="'.$customer['firstName'].'">
			<input type="hidden" name="id" value="'.$customer['id'].'">
		</li><li>
			<label>ACHTERNAAM</label>
			<input type="text" name="lastName" value="'.$customer['lastName'].'">
		</li><li>
				<label>EMAIL</label>
				<input type="text" name="email" value="'.$customer['email'].'">
		</li><li>
				<label>LAND</label>
				<input type="text" name="country" value="'.$customer['country'].'">
		</li><li>
				<label>ADRES</label>
				<input type="text" name="address" value="'.$customer['address'].'">
		</li><li>
				<label>POSTCODE</label>
<input type="text" name="zipCode" value="'.$customer['zipCode'].'">
		</li><li>
				<label>WOONPLAATS</label>
<input type="text" name="city" value="'.$customer['city'].'">
		</li><li>
<label>TAAL</label>
<select name="lang">';
foreach ($languages as $langIdent => $langName) {
	if ($langIdent == $customer['lang']) {
		$selected = 'SELECTED';
	} elseif ($langIdent == 'nb' AND empty($customer['lang'])) {
		$selected = 'SELECTED';
	}else {
		$selected = '';
	}
	echo '<option ' . $selected . ' value="' . $langIdent . '">' . $langName . '</option>';
}
echo'</select>
		</li><li>
<label>PREPAID CODE</label>
<input type="text" name="code" value="'.$customer['code'].'">
		</li>
		<li style="display: flex;flex-direction: row;margin-top:30px;margin-bottom: 30px;">
		        <div style="margin-right:20px;">
		            <label>LPE Examen</label>
                    <div>'.$lpeExamPretty.'</div>
                </div>
                <div style="margin-right:20px;">
                    <label>Preperation Course</label>
                    <div>'.$prepCoursePretty.'</div>
                </div>
                <div>
                    <label>Placement Test</label>
                    <div>'.$placementTestPretty.'</div>
                </div>
		</li>
<li>
			<input type="submit" value="Opslaan" name="save">
			<input type="button" value="Code Verzenden" name="sendCode"  class="sendCode" onClick="confirmSendCode('.$_GET['customer'].',\'subscriptionsLPE\')">
			<input type="button" value="Verwijderen" name="deleteCustomer" class="delete" onClick="confirmDeleteCustomer('.$_GET['customer'].',\'subscriptionsLPE\')">
		</li>
	</ul>
			</form>
			';
	echo '</div>';

}
else {
	echo '<div class="row"><a class="blueButton" href="'.$base_url.'/website/admin/login.php">Terug</a></div>';

	if(isset($_GET['object'])) {
		if(($_GET['object'])) {
			$sql = "DELETE FROM lpe_customers WHERE id = ?";

			$stmt = $db->prepare($sql);
			$stmt->execute(array($_GET['object']));
			$affected_rows = $stmt->rowCount();

			if($affected_rows == 1){
				echo '<div class="actionMessage goodMessage">Klant succesvol verwijderd</div>';
			}
		}
	}



	//$ch = curl_init();
	//atc-comm 	
	//account: 159091655122617490
	//token: 7c9fbfd0eb5b5fb2483201e5d92ec7c4584ceb2df03bce5e425ab6bfe3f5b3dc

	/*test*/
	//account: 261768800929580259			
	//token:	700e811daedf56661bc18b1efb79ea1f49ae5658eadcb9c8e4658fd710f65314		
		
		/*													
	curl_setopt($ch, CURLOPT_URL, 'https://moneybird.com/api/v2/159091655122617490/contacts.xml?');
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');


	$headers = array();
	$headers[] = 'Content-Type: application/json';
	$headers[] = 'Authorization: Bearer 700e811daedf56661bc18b1efb79ea1f49ae5658eadcb9c8e4658fd710f65314';
	curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

	$result = curl_exec($ch);
	if (curl_errno($ch)) {
	    echo 'Error:' . curl_error($ch);
	}
	curl_close($ch);

	$result = new SimpleXMLElement($result);

*/
	$IdsInMoneyBird = array();

	/**GET lpe customer older than 8-8-19 these were already synced, get the ids and add to inmoneybird array**/
	$customerQuery2 = $db -> prepare('SELECT id FROM lpe_customers WHERE synced = "true"');
	//	Run query
	$customerQuery2-> execute(array());
	$inMoneyBird = $customerQuery2-> fetchAll(PDO::FETCH_ASSOC);

	//print_r($customer2[0]);
	foreach ($inMoneyBird as $customer => $propertie) {
		$IdsInMoneyBird[] = $propertie['id'];
	}
	

	//$xml = simplexml_load_file("file.xml");
	
	/*
	foreach($result->children() as $child) {
	    
	    $role = $child->attributes();

	    foreach($child as $key => $value) {
	        
	        if($key == "customer-id")
	        	//array_push($IdsInMoneyBird,$value);
	        	$IdsInMoneyBird[] = strval($value);
	        }
	}
	*/

	/**GET CUSTOMERS FROM DB**/
	$customerQuery = $db -> prepare('SELECT id,firstName,lastName,email,address,zipCode,city,code,register_time FROM lpe_customers order by register_time DESC');
	//	Run query
	$customerQuery-> execute(array());
	$customer = $customerQuery-> fetchAll(PDO::FETCH_ASSOC);


	$customers = '';
	foreach ($customer as $key => $customerItem) {

		if (in_array($customerItem['id'], $IdsInMoneyBird)) {
			$class = 'synced';
			$moneybirdButton = '<a href="'.$base_url.'/website/admin/login.php?page=subscriptionsLPE&action=sync&id='.$customerItem['id'].'" style="background:#63a963;padding: 10px;color: white;border-radius:4px;width:160px;display:inline-block;">Gesynchroniseerd</a>';
		}
		else {
			$class='';
			$moneybirdButton = '<a href="'.$base_url.'/website/admin/login.php?page=subscriptionsLPE&action=sync&id='.$customerItem['id'].'" style="background:#fda940;padding: 10px;color: white;border-radius:4px;width:160px;display:inline-block;">Synchroniseren</a>';
		}

		$customers .= '<tr class="'.$class.'">
							<td>
								<a href="'.$base_url.'/website/admin/login.php?page=subscriptionsLPE&customer='.$customerItem['id'].'">'.$customerItem['firstName'].'</a>
							</td>
							<td>
								<a href="'.$base_url.'/website/admin/login.php?page=subscriptionsLPE&customer='.$customerItem['id'].'">'.$customerItem['lastName'].'</a>
							</td>
							<td>'.$customerItem['city'].'</td>
							<td>'.$customerItem['code'].'</td>
							<td>'.date("d-m-Y H:i",$customerItem['register_time']).'</td>
							<td>'.$moneybirdButton.'</td>
			</tr>';
	}
	?>
	<script type="text/javascript">
	    function showHideMoneyBird(chkPassport) {
	    	console.log("test");
	        var inMoneyBird = document.getElementById("inMoneyBird");
	        var toDisable = document.getElementsByClassName("synced");
	        //toDisable.style.display = inMoneyBird.checked ? "table-row" : "none";

	         for(var i = 0; i < toDisable.length; i++){
	         	toDisable[i].style.display = inMoneyBird.checked ? "table-row" : "none";
		        //toDisable[i].style.visibility = "hidden"; // or
		        //toDisable[i].style.display = "none"; // depending on what you're doing
		    }
	    }
	</script>
<div class="tableFilter">
		<h3>Filter</h3>
		<input type="checkbox" name="inMoneyBird" id="inMoneyBird" value="" onclick="showHideMoneyBird();" <?=$filterInMoneyBird?>/> <label for="inMoneyBird">Gesynchroniseerd</label>
	</div>
<table class="faq">
	<tr>
		<th>Voornaam</th>
		<th>Achternaam</th>
		<th>Plaats</th>
		<th>Code</th>
		<th>Registratie tijd</th>
		<th>MoneyBird</th>
	</tr>
	<?=$customers?>
	</table>

	<?php

}

?>

