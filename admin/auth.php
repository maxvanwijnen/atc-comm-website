<?php
// Gecentraliseerde admin authenticatie-check.
// Beschermt alle direct toegankelijke admin/*.php endpoints.

if (session_status() === PHP_SESSION_NONE) {
	$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
		|| (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

	ini_set('session.cookie_httponly', '1');
	ini_set('session.cookie_samesite', 'Lax');
	if ($secure) {
		ini_set('session.cookie_secure', '1');
	}
	session_start();
}

function requireAdminAuth($asJson = false) {
	if (!empty($_SESSION['sessionId'])) {
		return;
	}

	if ($asJson) {
		http_response_code(403);
		header('Content-Type: application/json');
		echo json_encode(array('error' => true, 'message' => 'Niet geautoriseerd.'));
	} else {
		// Bepaal het URL-pad van de admin-map, ook vanuit submappen (bv. prullenbakje/)
		$adminFs = str_replace('\\', '/', __DIR__);
		$scriptFs = str_replace('\\', '/', dirname($_SERVER['SCRIPT_FILENAME'] ?? __DIR__));
		$fsRel = (strpos($scriptFs, $adminFs) === 0) ? substr($scriptFs, strlen($adminFs)) : '';
		$urlDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/admin/x.php'));
		$adminUrl = substr($urlDir, 0, strlen($urlDir) - strlen($fsRel));
		header('Location: ' . $adminUrl . '/login.php');
	}
	exit;
}
?>
