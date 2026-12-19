<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);

$forwardedProto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ($_SERVER['REQUEST_SCHEME'] ?? (((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')) ? 'https' : 'http'));
$forwardedHost = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? ($_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost'));

if (strpos($forwardedProto, ',') !== false) {
	$forwardedProto = trim(explode(',', $forwardedProto)[0]);
}

if (strpos($forwardedHost, ',') !== false) {
	$forwardedHost = trim(explode(',', $forwardedHost)[0]);
}

$base_url = $forwardedProto . '://' . $forwardedHost;

if ($forwardedProto === 'https') {
	ini_set('session.cookie_secure', '1');
}
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
session_start();
ob_start();
require('../conf/db_pdo_connect.php');

if(($_POST['logOut'] ?? '') == 'Uitloggen') {
	unset($_SESSION['sessionId']);
	header('Location:'.$base_url.'/website/admin/login.php');
}

$loginForm = '<div class="row">
	<div class="col-4"></div>
	<div class="col-4 loginForm">
	<h2>Admin</h2>
	<form action="'.$base_url.'/website/admin/login.php" method="POST">
	<ul>
	<li><input type="text" name="username" placeholder="Gebruikersnaam"></li>
	<li><input type="password" name="password" placeholder="Wachtwoord"></li>
	<li><input type="submit" value="Aanmelden" name="login"></li>
	</form>
	</div>
	<div class="col-4"></div>
</div>';

function loginAttemptsFile() {
	return sys_get_temp_dir() . '/atc_comm_login_attempts.json';
}

function loginAttemptsLoad() {
	$file = loginAttemptsFile();
	if (!is_file($file)) {
		return array();
	}
	$raw = @file_get_contents($file);
	$data = $raw === false ? array() : json_decode($raw, true);
	return is_array($data) ? $data : array();
}

function loginAttemptsSave($data) {
	$file = loginAttemptsFile();
	$tmp = $file . '.tmp';
	if (@file_put_contents($tmp, json_encode($data)) !== false) {
		@rename($tmp, $file);
	}
}

function loginIsLocked($ip) {
	$attempts = loginAttemptsLoad();
	$entry = $attempts[$ip] ?? null;
	if (!$entry) {
		return false;
	}
	// Opruimen van oude data
	if (($entry['locked_until'] ?? 0) > time()) {
		return true;
	}
	if ((time() - ($entry['first'] ?? 0)) > 600) {
		unset($attempts[$ip]);
		loginAttemptsSave($attempts);
	}
	return false;
}

function loginRecordFail($ip) {
	$attempts = loginAttemptsLoad();
	$now = time();
	$entry = $attempts[$ip] ?? array('count' => 0, 'first' => $now, 'locked_until' => 0);

	if (($now - $entry['first']) > 600) {
		$entry = array('count' => 0, 'first' => $now, 'locked_until' => 0);
	}

	$entry['count']++;
	if ($entry['count'] >= 5) {
		$entry['locked_until'] = $now + 900; // 15 minuten blokkade
		$entry['count'] = 0;
		$entry['first'] = $now;
	}
	$attempts[$ip] = $entry;
	loginAttemptsSave($attempts);
}

function loginClearFails($ip) {
	$attempts = loginAttemptsLoad();
	if (isset($attempts[$ip])) {
		unset($attempts[$ip]);
		loginAttemptsSave($attempts);
	}
}

function logIn($username,$password){
	global $base_url;
	require('../conf/db_pdo_connect.php');

	$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
	if (loginIsLocked($ip)) {
		$msg = 'Te veel mislukte pogingen. Probeer het later opnieuw.';
		return '<div class="loginMessage">'.$msg.'</div>';
	}

	$sql = "SELECT firstName,lastName,username FROM users WHERE username = ? AND password = ?";
	//$sql = "SELECT * FROM users";


	$stmt = $db->prepare($sql);
	$stmt->execute(array($username,md5($password)));
	//$stmt->execute();

//$result = $stmt->fetchAll();
//print_r($result);

//echo 'asda';
	$affected_rows = $stmt->rowCount();

	if($affected_rows == 1){
		$msg = '';
		loginClearFails($ip);
		session_regenerate_id(true);
		$_SESSION['sessionId'] = bin2hex(random_bytes(16));
		$user = $stmt-> fetch(PDO::FETCH_ASSOC);


		$_SESSION['name'] = $user['firstName'].' '.$user['lastName'];
		header('Location:'.$base_url.'/website/admin/login.php');
	}
	else {
		loginRecordFail($ip);
		$msg = 'Gebruikersnaam / wachtwoord ongeldig';
	}

	return '<div class="loginMessage">'.$msg.'</div>';
}


echo '<html>
<head>
<title>ATC-COMM | Administrator</title>
<link media="screen" href="'.$base_url.'/website/admin/css/styles.css" rel="stylesheet" type="text/css">
 <meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
 <script src="../modules/ckeditor/ckeditor.js"></script>
 <script type="text/javascript">

  function printMe() {

    window.print()
  }
   function confirmDeleteCustomer(customerId,page){


	     if(confirm(\'De klant wordt verwijderd \nWeet u het zeker ?\'))
	     {
	     	 window.location.href=\''.$base_url.'/website/admin/login.php?page=\'+page+\'&object=\'+customerId;
	     }

      }
			function confirmDeleteFaq(faqId,page){


		     if(confirm(\'De vraag wordt verwijderd \nWeet u het zeker ?\'))
		     {
		     	 window.location.href=\''.$base_url.'/website/admin/login.php?page=\'+page+\'&object=\'+faqId;
		     }

	      }
			function confirmDeleteHeaderImage(imageId,page){


			    if(confirm(\'De afbeelding wordt verwijderd \nWeet u het zeker ?\'))
			    {
			     	 window.location.href=\''.$base_url.'/website/admin/login.php?page=\'+page+\'&object=\'+imageId;
			    }

		   }
function confirmSendCode(customerId,page){


	     if(confirm(\'De PrepaidCode wordt verzonden \nWeet u het zeker ?\'))
	     {
	     	 window.location.href=\''.$base_url.'/website/admin/login.php?page=\'+page+\'&customer=\'+customerId+\'&action=sendCode\';
	     }

      }

function confirmDeleteCourseDate(courseId,page){


	     if(confirm(\'De cursus datum wordt verzonden \nWeet u het zeker ?\'))
	     {
	     	 window.location.href=\''.$base_url.'/website/admin/login.php?page=\'+page+\'&course=\'+courseId+\'&action=remove\';
	     }

      }


</script>
</head><body>';

if(isset($_SESSION['sessionId'])){

	echo '<form class="logoutButtonForm" action="'.$base_url.'/website/admin/login.php" method="POST">
	<span class="userInfo">Welkom, '.$_SESSION['name'].'</span>	<input type="submit" value="Uitloggen" name="logOut"></form>';

	echo '<div class="content">';
	if(empty($_GET['page'])){
		include('mainMenu.php');
	}
	else if($_GET['page'] == 'pageEditorLPE'){
		include('pageEditorLPE.php');
	}
	else if($_GET['page'] == 'pageEditorRT'){
		include('pageEditorRT.php');
	}
	else if($_GET['page'] == 'faqEditor'){
		include('faqEditor.php');
	}
	else if($_GET['page'] == 'subscriptionsRT'){
		include('subscriptionsRT.php');
	}
	else if($_GET['page'] == 'prepCourseLPE'){
		include('lpePrepCourse.php');
	}
	else if($_GET['page'] == 'subscriptionsLPE'){
		include('subscriptionsLPE.php');
	}
	else if($_GET['page'] == 'emails'){
		include('emailEditor.php');
	}
	else if($_GET['page'] == 'playlist'){
		include('playlist.php');
	}
	else if($_GET['page'] == 'rtCourseEditor'){
		include('RTCourses.php');
	}
	else if ($_GET['page'] == 'subscriptionsRT-new') {
		include('subscriptionsRT_new.php');
	}
	else if ($_GET['page'] == 'subscriptionsLPE-new') {
		include('subscriptionsLPE_new.php');
	}
	else if ($_GET['page'] == 'calendar') {
		include('calendar.php');
	}
	else if ($_GET['page'] == 'calendarTimeline') {
		include('calendarTimeline.php');
	}
	else if ($_GET['page'] == 'rt-training-files') {
		include('rtTraining.php');
	}
	
	echo '</div>';












}
else {
	if(($_POST['login'] ?? '') == 'Aanmelden'){
	echo logIn($_POST['username'] ?? '',$_POST['password'] ?? '');
	}
	echo $loginForm;
}










echo '</body>
</html>';
?>
