
<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

include('classes/customer.class.php');
date_default_timezone_set('Europe/Amsterdam');
$thisPage = $base_url.'/website/admin/login.php?page=moneybirdtest';
$filterInMoneyBird = 'CHECKED';

if(empty($_GET['lang'])){
	$_GET['lang'] = 'nl';
}

if ($_GET['action'] == 'sync' AND isset($_GET['id'])) {
	
	$customer = new Customer($db);
	$customer->setType('rt');
	$customer->setAllFromDB($_GET['id']);
	print_r($customer->syncToMoneyBird());
	//header('Location:'.$thisPage);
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
				courseType = ?,
				start_date = ?
				WHERE id = ?";


	$stmt = $db->prepare($sql);
	$stmt->execute(array($_POST['firstName'],$_POST['lastName'],$_POST['email'],$_POST['country'],$_POST['address'],$_POST['zipCode'],$_POST['city'],$_POST['phoneNumber'],$_POST['courseType'],$_POST['start_date'],$_POST['id']));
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
	$start_date_Query = $db -> prepare('SELECT * FROM course_data WHERE course_type = ?');
	 //	Run query
	$start_date_Query-> execute(array($customer['courseType']));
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

	/**

	**/
//$ch = curl_init();

//atc-comm 	
//account: 159091655122617490
//token: d3fb470123c7125553a2436cd31304cf7ef435603e5fc95a6311ea99ddca34ff

/*test*/
//account: 261768800929580259			
//token:	700e811daedf56661bc18b1efb79ea1f49ae5658eadcb9c8e4658fd710f65314		
	
/*														
curl_setopt($ch, CURLOPT_URL, 'https://moneybird.com/api/v2/159091655122617490/contacts.xml?');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');


$headers = array();
$headers[] = 'Content-Type: application/json';
$headers[] = 'Authorization: Bearer d3fb470123c7125553a2436cd31304cf7ef435603e5fc95a6311ea99ddca34ff';
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$result = curl_exec($ch);
if (curl_errno($ch)) {
    echo 'Error:' . curl_error($ch);
}
curl_close($ch);

$result = new SimpleXMLElement($result);
*/
//print_r($result);

//$IdsInMoneyBird = array();

	/**GET lpe customer older than 8-8-19 these were already synced, get the ids and add to inmoneybird array**/
	$customerQuery2 = $db->prepare('SELECT id FROM rt_customers WHERE synced = "true"');
	//	Run query
	$customerQuery2-> execute(array());
	$customerInMoneyBird = $customerQuery2-> fetchAll(PDO::FETCH_ASSOC);

	//print_r($customer2[0]);
	foreach ($customerInMoneyBird as $customer => $propertie) {
		$IdsInMoneyBird[] = $propertie['id'];
	}
	
	/*

foreach($result->children() as $child) {
    
        $role = $child->attributes();

        foreach($child as $key => $value) {
            
            if($key == "customer-id")
            //array_push($IdsInMoneyBird,$value);
            $IdsInMoneyBird[] = strval($value);
       // echo strval($value).'<br>';
            
        
}
}
*/



	/**GET CUSTOMERS FROM DB**/
	$customerQuery = $db -> prepare('SELECT id,firstName,lastName,email,country,address,zipCode,dob,courseType,register_time FROM rt_customers order by register_time DESC');
	//	Run query
	$customerQuery-> execute(array());
	$customer = $customerQuery-> fetchAll(PDO::FETCH_ASSOC);

	foreach ($customer as $key => $customerItem) {

		if (in_array($customerItem['id'], $IdsInMoneyBird)) {
			$class = 'synced';
			$moneybirdButton = '<a href="'.$base_url.'/website/admin/login.php?page=subscriptionsRT&action=sync&id='.$customerItem['id'].'" style="background:#63a963;padding: 10px;color: white;border-radius:4px;width:160px;display:inline-block;">Gesynchroniseerd</a>';
		}
		else {
			$class='';
			$moneybirdButton = '<a href="'.$base_url.'/website/admin/login.php?page=subscriptionsRT&action=sync&id='.$customerItem['id'].'" style="background:#fda940;padding: 10px;color: white;border-radius:4px;width:160px;display:inline-block;">Synchroniseren</a>';
		}
		$CustomerRows .= '<tr class="'.$class.'">
				<td><a href="'.$base_url.'/website/admin/login.php?page=subscriptionsRT&customer='.$customerItem['id'].'">'.$customerItem['firstName'].'</a></td>
				<td><a href="'.$base_url.'/website/admin/login.php?page=subscriptionsRT&customer='.$customerItem['id'].'">'.$customerItem['lastName'].'</a></td>
				<td>'.date("d-m-Y",$customerItem['dob']).'</td>
				<td>'.$customerItem['courseType'].'</td>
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
	<tr><th>Voornaam</th><th>Achternaam</th><th>Geboorte datum</th><th>Cursus</th><th>Registratie tijd</th><th>MoneyBird</th></tr>
	<?=$CustomerRows?>
	</table>

<?php	
}
?>
