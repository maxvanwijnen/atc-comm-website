<?php
require_once __DIR__ . '/../auth.php';
requireAdminAuth();

date_default_timezone_set('Europe/Amsterdam');
if(empty($_GET['lang'])){
	$_GET['lang'] = 'nl';
}



if(isset($_POST['save'])){
	$sql = "UPDATE rt_customers SET firstName = ?,
				lastName = ?,
				email = ?,
				country = ?,
				address = ?,
				zipCode = ?,
				city = ?,
				phoneNumber = ?,
				dob = ?,
				courseType = ?,
				start_date = ?
				WHERE id = ?";


	$stmt = $db->prepare($sql);
	$stmt->execute(array($_POST['firstName'],$_POST['lastName'],$_POST['email'],$_POST['country'],$_POST['address'],$_POST['zipCode'],$_POST['city'],$_POST['phoneNumber'],$_POST['dob'],$_POST['courseType'],$_POST['start_date'],$_POST['id']));
	$affected_rows = $stmt->rowCount();

	if($affected_rows == 1){
		$message = '<div class="actionMessage goodMessage">Klant opgeslagen</div>';
	}
}

if(isset($_GET['customer'])){
	echo '<div class="row"><a class="blueButton" href="'.$base_url.'/website/admin/login.php?page=subscriptionsRT&lang='.$_GET['lang'].'">Terug</a></div>';

	/**GET LPE-ITEMS FROM DB**/
	$customerQuery = $db -> prepare('SELECT id,firstName,lastName,email,country,address,zipCode,city,phoneNumber,dob,courseType,start_date FROM rt_customers WHERE id =?');
	//	Run query
	$customerQuery-> execute(array($_GET['customer']));
	$customer = $customerQuery-> fetch(PDO::FETCH_ASSOC);


	/** GET start dates>**/
	$start_date_Query = $db -> prepare('SELECT * FROM course_data WHERE start_date > ?');
	 //	Run query
	$start_date_Query-> execute(array(mktime()));
	$startDates = $start_date_Query-> fetchAll(PDO::FETCH_ASSOC);


	echo '<div class="editorAreaCenter">';
	//print_r($pageItems);
	if(isset($message)){
		echo $message;
	}

	if ($customer['courseType'] == 'REFRESHER') {
		$refresherHide = 'class="refresherHide"';
	} else {
		$refresherHide = '';
	}
	echo '<form class="editorForm"  method="POST" action="'.$base_url.'/website/admin/login.php?page=subscriptionsRT&lang='.$_GET['lang'].'&customer='.$_GET['customer'].'">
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
<label>TELEFOON</label>
<input type="text" name="phoneNumber" value="'.$customer['phoneNumber'].'">
		</li><li><label>GEBOORTEDATUM</label>
<input type="text" name="dob" value="'.date("d.m.Y",$customer['dob']).'" disabled>
		</li><li>
<label>CURSUS</label>
<input type="text" name="courseType" value="'.$customer['courseType'].'">
		</li><li '.$refresherHide.'>
<label>GEWENSTE START DATUM</label>
<select name="start_date">';
foreach ($startDates as $key => $date) {
	if ($date['start_date'] == $customer['start_date']) {
		$selected = 'SELECTED';
	}
	else {
		$selected = '';
	}
	echo '<option '.$selected.' value="'.$date['start_date'].'">'.date('d - m - Y',$date['start_date']).'</option>';
}
echo '</select>
		</li>

<li>
			<input type="submit" value="Opslaan" name="save">

			<input type="button" value="Verwijderen" name="deleteCustomer" class="delete" onClick="confirmDeleteCustomer('.$_GET['customer'].',\'subscriptionsRT\')">
		</li>
	</ul>
			</form>
			';
	echo '</div>';

}
else {
	echo '<div class="row"><a class="blueButton" href="'.$base_url.'/website/admin/login.php">Terug</a></div>';

	if(($_GET['object'])) {
		$sql = "DELETE FROM rt_customers WHERE id = ?";

		$stmt = $db->prepare($sql);
		$stmt->execute(array($_GET['object']));
		$affected_rows = $stmt->rowCount();

		if($affected_rows == 1){
			echo '<div class="actionMessage goodMessage">Klant succesvol verwijderd</div>';
		}
	}


	/**GET CUSTOMERS FROM DB**/
	$customerQuery = $db -> prepare('SELECT id,firstName,lastName,email,country,address,zipCode,dob,courseType,register_time FROM rt_customers order by register_time DESC');
	//	Run query
	$customerQuery-> execute(array());
	$customer = $customerQuery-> fetchAll(PDO::FETCH_ASSOC);


	echo '<table class="faq">
	<tr><th>Voornaam</th><th>Achternaam</th><th>Geboorte datum</th><th>Cursus</th><th>Registratie tijd</th></tr>';
	foreach ($customer as $key => $customerItem) {
		echo '<tr>
				<td><a href="'.$base_url.'/website/admin/login.php?page=subscriptionsRT&customer='.$customerItem['id'].'">'.$customerItem['firstName'].'</a></td><td><a href="'.$base_url.'/website/admin/login.php?page=subscriptionsRT&customer='.$customerItem['id'].'">'.$customerItem['lastName'].'</a></td><td>'.date("d-m-Y",$customerItem['dob']).'</td><td>'.$customerItem['courseType'].'</td><td>'.date("d-m-Y H:i",$customerItem['register_time']).'</td>
			</tr>';
	}
	echo '</table>';
}
echo '';

?>
