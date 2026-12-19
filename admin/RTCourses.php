<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();

date_default_timezone_set('Europe/Amsterdam');
if(empty($_GET['lang'])){
	$_GET['lang'] = 'nl';
}

if(($_GET['action'] ?? '') == 'remove') {


		$sql = "DELETE FROM course_data WHERE id = ?";

		$stmt = $db->prepare($sql);
		$stmt->execute(array($_GET['course'] ?? ''));

		$affected_rows = $stmt->rowCount();


		if($affected_rows == 1){
			echo '<div class="actionMessage goodMessage">Cursus verwijderd</div>';
		}
		unset($_GET['course']);
}


if(isset($_POST['save'])){


	$start_date= mktime(0, 0, 0, $_POST['start_date_month'], $_POST['start_date_day'], $_POST['start_date_year']);


	/**INSERT A NEW ONE**/
	if ($_POST['id'] == 'new') {
		$sql = "INSERT INTO course_data SET
					course_type = ?,
					start_date = ?,
					time = ?";

					$stmt = $db->prepare($sql);
					$stmt->execute(array($_POST['course_type'],$start_date,$_POST['time']));
					$lastId = $db->lastInsertId();
					$_GET['course'] = $lastId;
	}
/**update excisting record**/
	else {
		$sql = "UPDATE course_data SET
					course_type = ?,
					start_date = ?,
					time = ?
					WHERE id = ?";

		$stmt = $db->prepare($sql);
		$stmt->execute(array($_POST['course_type'],$start_date,$_POST['time'],$_POST['id']));
	}




	$affected_rows = $stmt->rowCount();

	if($affected_rows == 1){
		$message = '<div class="actionMessage goodMessage">Cursus opgeslagen</div>';

	}
}
if(isset($_POST['saveMailChimp'])){


	/**update excisting record**/
	$sql = "UPDATE settings SET
				value = ?
				WHERE name = 'mailChimpLinkNL'";

				$stmtNL = $db->prepare($sql);
				$stmtNL->execute(array($_POST['mailChimpLinkNL']));

	/**update excisting record**/
	$sql = "UPDATE settings SET
				value = ?
				WHERE name = 'mailChimpLinkEN'";

				$stmtEN = $db->prepare($sql);
				$stmtEN->execute(array($_POST['mailChimpLinkEN']));
	




	$affected_rowsNL = $stmtNL->rowCount();
	$affected_rowsEN = $stmtEN->rowCount();

	//echo 'asdasd'.$affected_rowsNL;

	//if($affected_rowsNL == 1 OR $affected_rowsNL == 1){
		$message = '<div class="actionMessage goodMessage">Mailchimp link opgeslagen</div>';
		echo $message;
	//}

    //print_r($_POST);
}

if(isset($_GET['course'])){
	echo '<div class="row"><a class="blueButton" href="'.$base_url.'/website/admin/login.php?page=rtCourseEditor&lang='.$_GET['lang'].'">Terug</a></div>';

	if($_GET['course'] == 'new' AND $affected_rows != 1){
		//SET default parameters
		$course['start_date'] = mktime();
		$course['course_type'] = 'VFR/IFR';
		$course['time'] = '';
		$course['id'] = 'new';

	}
	else {
			/**GET LPE-ITEMS FROM DB**/
			$courseQuery = $db -> prepare('SELECT id,start_date,course_type,time FROM course_data WHERE id =?');
			//	Run query
			$courseQuery-> execute(array($_GET['course']));
			$course = $courseQuery-> fetch(PDO::FETCH_ASSOC);
	}

	$courseTypes[] = 'VFR';
	$courseTypes[] = 'IFR';
	$courseTypes[] = 'REFRESHER';
	$course_types = ''; // Initialize variable
	$months = ''; // Initialize variable
	$days = ''; // Initialize variable
	$years = ''; // Initialize variable
	foreach ($courseTypes as $key => $value) {
		if ($value == $course['course_type']) {
			$selected = 'SELECTED';
		} else {
			$selected = '';
		}
		$course_types .= '<option '.$selected.' value="'.$value.'">'.$value.'</option>';
	}

	// Initialize customer variable
	$customer = null;
	if (!empty($_GET['course']) && isset($course['start_date'])) {
		/**GET CUSTOMER FROM DB**/
		$customerQuery = $db -> prepare('SELECT * FROM rt_customers WHERE start_date =?');
		//	Run query
		$customerQuery-> execute(array($course['start_date']));
		$customer = $customerQuery-> fetch(PDO::FETCH_ASSOC);
	}

	for ($i=1; $i <= 12; $i++) {
		if ($i == date('n',$course['start_date'])) {
			$selected = 'SELECTED';
		} else {
			$selected = '';
		}
		$months .= '<option '.$selected.' value="'.$i.'">'.$i.'</option>';
	}

	for ($d=1; $d <= 31; $d++) {
		if ($d == date('d',$course['start_date'])) {
			$selected = 'SELECTED';
		} else {
			$selected = '';
		}
		$days .= '<option '.$selected.' value="'.$d.'">'.$d.'</option>';
	}
	$maxYear = date("Y")+10;
	for ($y=date("Y"); $y <= $maxYear; $y++) {
		if ($y == date('Y',$course['start_date'])) {
			$selected = 'SELECTED';
		} else {
			$selected = '';
		}
		$years .= '<option '.$selected.' value="'.$y.'">'.$y.'</option>';
	}

	echo '<div class="editorAreaCenter">';
	//print_r($pageItems);
	if(isset($message)){
		echo $message;
	}

	if ($customer && $customer['courseType'] == 'REFRESHER') {
		$refresherHide = 'class="refresherHide"';
	} else {
		$refresherHide = '';
	}
	echo '<form class="editorForm"  method="POST" action="'.$base_url.'/website/admin/login.php?page=rtCourseEditor&lang='.$_GET['lang'].'&course='.$_GET['course'].'">
	<ul>
		<li>
			<label>Type</label>

			<select name="course_type">'.$course_types.'</select>
			<input type="hidden" name="id" value="'.$course['id'].'">
		</li><li>
			<label>Start Datum</label>
			<select class="dateSelect" name="start_date_day">'.$days.'</select>
			<select class="dateSelect" name="start_date_month">'.$months.'</select>
			<select class="dateSelect" name="start_date_year">'.$years.'</select>

		</li><li>
				<label>Tijden</label>
				<input type="text" name="time" value="'.$course['time'].'">
		</li>
<li>
			<input type="submit" value="Opslaan" name="save">

			<input type="button" value="Verwijderen" name="deleteCourseDate" class="delete" onClick="confirmDeleteCourseDate('.$_GET['course'].',\'rtCourseEditor\')">
		</li>
	</ul>
			</form>
			';
	echo '</div>';

}
else {
	echo '<div class="row"><a class="blueButton" href="'.$base_url.'/website/admin/login.php">Terug</a><a href="'.$base_url.'/website/admin/login.php?page=rtCourseEditor&course=new" class="blueButton">Nieuw</a></div>';

	if(isset($_GET['object'])) {
		$sql = "DELETE FROM rt_customers WHERE id = ?";

		$stmt = $db->prepare($sql);
		$stmt->execute(array($_GET['object']));
		$affected_rows = $stmt->rowCount();

		if($affected_rows == 1){
			echo '<div class="actionMessage goodMessage">Klant succesvol verwijderd</div>';
		}
	}


	/**GET CUSTOMERS FROM DB**/
	$courseDateQuery = $db -> prepare('SELECT id,start_date, course_type,time FROM course_data order by start_date DESC');
	//	Run query
	$courseDateQuery-> execute(array());
	$course_dates = $courseDateQuery-> fetchAll(PDO::FETCH_ASSOC);


	/**GET CUSTOMERS FROM DB**/
	$mailChimpLinkQuery = $db -> prepare('SELECT id,name,label,value FROM settings WHERE name = "mailChimpLinkNL" OR name = "mailChimpLinkEN" ');
	//	Run query
	$mailChimpLinkQuery-> execute(array());
	$mailChimpLinks = $mailChimpLinkQuery-> fetchAll(PDO::FETCH_ASSOC);

	$mailChimpLinksForm = '';

	foreach ($mailChimpLinks as $key => $mailChimpLink) {
		$mailChimpLinksForm .= '
							<div class="label">'.$mailChimpLink['label'].'</div>
							<input type="text" name="'.$mailChimpLink['name'].'" value="'.$mailChimpLink['value'].'" placeholder="http://www...">';
	}

	//print_r($mailChimpLinks);

	echo '<table class="faq">
	<tr><th>VFR/IFR</th><th>Start datum</th><th>Tijden</th></tr>';
	foreach ($course_dates as $key => $course) {
		echo '<tr>
				<td><a href="'.$base_url.'/website/admin/login.php?page=rtCourseEditor&course='.$course['id'].'">'.$course['course_type'].'</a></td><td><a href="'.$base_url.'/website/admin/login.php?page=rtCourseEditor&course='.$course['id'].'">'.date("d-m-Y",$course['start_date']).'</a></td><td><a href="'.$base_url.'/website/admin/login.php?page=rtCourseEditor&course='.$course['id'].'">'.$course['time'].'</a></td>
			</tr>';
	}
	echo '</table>

	<style>
.mailChimpLinkWrapper {

	width:100%;
	margin-top:40px;

}

.mailChimpLinkWrapper .label {
	width: 100%;
    display: inline-block;
    font-size: 0.8em;
    margin-bottom: 4px;
    margin-top:12px;
}
.mailChimpLinkWrapper form input[type=text] {
	padding:10px;
	width:80%;
}
.mailChimpLinkWrapper form input[type=submit] {
	    padding: 12px;
    background: #337AB7;
    color: white;
    border: 0px;
    border-radius: 4px;
    width: auto;
    display:block;
    margin-top:10px;
}
	</style>
	<div class="mailChimpLinkWrapper">
<form action="http://192.168.178.56/website/admin/login.php?page=rtCourseEditor" method="POST">

'.$mailChimpLinksForm.'<input type="submit" value="Opslaan" name="saveMailChimp">
</form></div>
	';
}
echo '';

?>
