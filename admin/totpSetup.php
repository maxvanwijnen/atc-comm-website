<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();
require_once __DIR__ . '/totp.php';
require_once __DIR__ . '/../conf/db_pdo_connect.php';

$username = $_SESSION['username'] ?? '';
if ($username === '') {
	header('Location: login.php');
	exit;
}

$stmt = $db->prepare('SELECT id, username, firstName, lastName, totp_secret, password FROM users WHERE username = ? LIMIT 1');
$stmt->execute(array($username));
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
	echo '<p>Gebruiker niet gevonden.</p>';
	return;
}

$msg = '';
$msgType = '';
$setupSecret = $_SESSION['totp_setup_secret'] ?? null;

function totpSetupVerifyPassword($user, $password, $db) {
	$stored = $user['password'] ?? '';
	if (preg_match('/^[a-f0-9]{32}$/', $stored)) {
		return hash_equals($stored, md5($password));
	}
	return password_verify($password, $stored);
}

// Uitschakelen (vereist wachtwoord)
if (($_POST['action'] ?? '') === 'disable' && !empty($user['totp_secret'])) {
	if (totpSetupVerifyPassword($user, $_POST['password'] ?? '', $db)) {
		$db->prepare('UPDATE users SET totp_secret = NULL WHERE username = ?')
			->execute(array($user['username']));
		unset($_SESSION['totp_setup_secret']);
		$user['totp_secret'] = null;
		$msg = 'Tweestapsverificatie is uitgeschakeld.';
		$msgType = 'ok';
	} else {
		$msg = 'Wachtwoord incorrect.';
		$msgType = 'error';
	}
}

// Activeren: code uit authenticator verifiëren
if (($_POST['action'] ?? '') === 'enable' && $setupSecret) {
	if (totpVerify($setupSecret, $_POST['totp_code'] ?? '')) {
		$db->prepare('UPDATE users SET totp_secret = ? WHERE username = ?')
			->execute(array($setupSecret, $user['username']));
		unset($_SESSION['totp_setup_secret']);
		$user['totp_secret'] = $setupSecret;
		$setupSecret = null;
		$msg = 'Tweestapsverificatie is ingeschakeld.';
		$msgType = 'ok';
	} else {
		$msg = 'Ongeldige code. Scan de QR code opnieuw en probeer het nogmaals.';
		$msgType = 'error';
	}
}

// Nieuwe setup starten
if (($_POST['action'] ?? '') === 'setup' || (empty($user['totp_secret']) && !$setupSecret)) {
	if (empty($user['totp_secret'])) {
		$setupSecret = totpGenerateSecret();
		$_SESSION['totp_setup_secret'] = $setupSecret;
	}
}

$otpauthUri = $setupSecret ? totpUri($setupSecret, $user['username']) : '';
?>
<div class="totpSetup">
	<a class="totpBackButton" href="<?= isset($base_url) ? $base_url : '' ?>/website/admin/login.php">&larr; Terug naar admin menu</a>
	<h2>Tweestapsverificatie (2FA)</h2>
	<?php if ($msg !== ''): ?>
		<div class="loginMessage" style="color: <?= $msgType === 'ok' ? 'green' : 'red' ?>;"><?= htmlspecialchars($msg) ?></div>
	<?php endif; ?>

	<p><a class="totpBackButton" href="<?= isset($base_url) ? $base_url : '' ?>/website/admin/login.php?page=loginLog">Login logboek bekijken &rarr;</a></p>

	<?php if (!empty($user['totp_secret'])): ?>
		<p>Tweestapsverificatie is <strong>ingeschakeld</strong> voor jouw account.</p>
		<p>Bij elke login wordt eerst je wachtwoord en daarna een code uit je authenticator app gevraagd.</p>
		<form method="POST" onsubmit="return confirm('Weet je zeker dat je 2FA wilt uitschakakelen?');">
			<input type="hidden" name="action" value="disable">
			<p><input type="password" name="password" placeholder="Wachtwoord ter bevestiging" required></p>
			<p><input type="submit" value="2FA uitschakelen"></p>
		</form>
	<?php elseif ($setupSecret): ?>
		<p>Scan onderstaande QR code met je authenticator app (Google Authenticator, Authy, 1Password, enz.), of voer de secret handmatig in.</p>
		<div id="qrcode"></div>
		<p><strong>Secret:</strong> <code><?= htmlspecialchars($setupSecret) ?></code></p>
		<p><strong>URI:</strong> <code style="word-break:break-all;"><?= htmlspecialchars($otpauthUri) ?></code></p>
		<form method="POST">
			<input type="hidden" name="action" value="enable">
			<p><input type="text" name="totp_code" placeholder="6-cijferige code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required></p>
			<p><input type="submit" value="Activeren"></p>
		</form>
		<form method="POST" style="margin-top:10px;">
			<input type="hidden" name="action" value="setup">
			<p><input type="submit" value="Nieuwe QR code genereren"></p>
		</form>
	<?php else: ?>
		<p>Tweestapsverificatie is <strong>uitgeschakeld</strong>. Schakel het in voor extra beveiliging van het admin-gedeelte.</p>
		<form method="POST">
			<input type="hidden" name="action" value="setup">
			<p><input type="submit" value="2FA instellen"></p>
		</form>
	<?php endif; ?>
</div>

<?php if ($setupSecret): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js"></script>
<script>
(function () {
	var qr = qrcode(0, 'M');
	qr.addData(<?= json_encode($otpauthUri) ?>);
	qr.make();
	document.getElementById('qrcode').innerHTML = qr.createImgTag(4);
})();
</script>
<?php endif; ?>
