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
require_once __DIR__ . '/totp.php';

if(($_POST['logOut'] ?? '') == 'Uitloggen') {
	$_SESSION = array();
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

$totpForm = '<div class="row">
	<div class="col-4"></div>
	<div class="col-4 loginForm">
	<h2>Admin - Tweestapsverificatie</h2>
	<p>Voer de 6-cijferige code in uit je authenticator app.</p>
	<div class="loginMessage">%s</div>
	<form action="'.$base_url.'/website/admin/login.php" method="POST">
	<ul>
	<li><input type="text" name="totp_code" placeholder="Code" inputmode="numeric" autocomplete="one-time-code" maxlength="6"></li>
	<li><input type="submit" value="Verifiëren" name="totp_verify"></li>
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

function loginLogAttempt($username, $result) {
	global $db;
	try {
		$db->prepare('INSERT INTO login_admin_log (username, ip, result, user_agent, created_at) VALUES (?, ?, ?, ?, NOW())')
			->execute(array(
				($username !== '' && $username !== null) ? substr($username, 0, 190) : null,
				substr($_SERVER['REMOTE_ADDR'] ?? 'unknown', 0, 45),
				substr($result, 0, 30),
				substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)
			));
	} catch (Exception $e) {
		// Logging mag de login nooit breken
	}
}

function completeLogin($user){
	global $base_url;
	loginClearFails($_SERVER['REMOTE_ADDR'] ?? 'unknown');
	session_regenerate_id(true);
	$_SESSION = array(
		'sessionId' => bin2hex(random_bytes(16)),
		'name' => $user['firstName'].' '.$user['lastName'],
		'username' => $user['username']
	);
	if (isset($user['id'])) {
		$_SESSION['user_id'] = $user['id'];
	}
	loginLogAttempt($user['username'] ?? '', 'success');
	header('Location:'.$base_url.'/website/admin/login.php');
}

function verifyUserPassword($user, $password, $db) {
	$stored = $user['password'] ?? '';

	// Legacy MD5 hashes automatisch upgraden naar bcrypt
	if (preg_match('/^[a-f0-9]{32}$/', $stored)) {
		if (!hash_equals($stored, md5($password))) {
			return false;
		}
		$newHash = password_hash($password, PASSWORD_DEFAULT);
		try {
			$db->prepare('UPDATE users SET password = ? WHERE username = ?')
				->execute(array($newHash, $user['username']));
		} catch (Exception $e) {
			// Hash upgrade is nice-to-have; login mag niet falen hierom
		}
		return true;
	}

	return password_verify($password, $stored);
}

function verifyTwoFactor() {
	global $db;
	$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
	if (loginIsLocked($ip)) {
		loginLogAttempt($_SESSION['pending2fa_user'] ?? '', 'locked');
		return 'Te veel mislukte pogingen. Probeer het later opnieuw.';
	}

	$stmt = $db->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
	$stmt->execute(array($_SESSION['pending2fa_user']));
	$user = $stmt->fetch(PDO::FETCH_ASSOC);

	if ($user && totpVerify($user['totp_secret'] ?? '', $_POST['totp_code'] ?? '')) {
		completeLogin($user);
		return '';
	}

	loginRecordFail($ip);
	loginLogAttempt($_SESSION['pending2fa_user'] ?? '', 'totp_fail');
	return 'Ongeldige authenticator code';
}

function logIn($username,$password){
	global $db;

	$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
	if (loginIsLocked($ip)) {
		loginLogAttempt($username, 'locked');
		$msg = 'Te veel mislukte pogingen. Probeer het later opnieuw.';
		return '<div class="loginMessage">'.$msg.'</div>';
	}

	$stmt = $db->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
	$stmt->execute(array($username));
	$user = $stmt->fetch(PDO::FETCH_ASSOC);

	if (!$user || !verifyUserPassword($user, $password, $db)) {
		loginRecordFail($ip);
		loginLogAttempt($username, 'password_fail');
		$msg = 'Gebruikersnaam / wachtwoord ongeldig';
		return '<div class="loginMessage">'.$msg.'</div>';
	}

	// 2FA ingeschakeld? Eerst de authenticator code vragen
	if (!empty($user['totp_secret'])) {
		session_regenerate_id(true);
		$_SESSION['pending2fa_user'] = $user['username'];
		return '';
	}

	completeLogin($user);
	return '';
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
	<span class="userInfo">Welkom, '.$_SESSION['name'].'</span>
	<a class="totpSettingsLink" href="'.$base_url.'/website/admin/login.php?page=totpSetup">Beveiliging</a>
	<input type="submit" value="Uitloggen" name="logOut"></form>';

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
	else if ($_GET['page'] == 'totpSetup') {
		include('totpSetup.php');
	}
	else if ($_GET['page'] == 'loginLog') {
		include('loginLog.php');
	}
	
	echo '</div>';












}
else {
	$totpMsg = '';
	if (!empty($_SESSION['pending2fa_user']) && ($_POST['totp_verify'] ?? '') == 'Verifiëren') {
		$totpMsg = verifyTwoFactor();
	}
	if (empty($_SESSION['pending2fa_user']) && ($_POST['login'] ?? '') == 'Aanmelden') {
		echo logIn($_POST['username'] ?? '',$_POST['password'] ?? '');
	}

	if (!empty($_SESSION['pending2fa_user'])) {
		echo sprintf($totpForm, htmlspecialchars($totpMsg));
	} else {
		echo $loginForm;
	}
}










echo '</body>
</html>';
?>
