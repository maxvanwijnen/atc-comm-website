<?php
require_once __DIR__ . '/auth.php';
requireAdminAuth();
require_once __DIR__ . '/../conf/db_pdo_connect.php';

$entries = array();
$error = '';
try {
	$stmt = $db->query('SELECT username, ip, result, user_agent, created_at FROM login_admin_log ORDER BY id DESC LIMIT 300');
	$entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
	$error = 'Kon de login_admin_log tabel niet lezen. Controleer of de tabel is aangemaakt.';
}

$resultLabels = array(
	'success' => 'Ingelogd',
	'password_fail' => 'Fout wachtwoord',
	'totp_fail' => 'Foute 2FA-code',
	'locked' => 'Geblokkeerd (te veel pogingen)'
);

function loginLogResultClass($result) {
	if ($result === 'success') {
		return 'ok';
	}
	if ($result === 'locked') {
		return 'locked';
	}
	return 'fail';
}
?>
<div class="totpSetup">
	<a class="totpBackButton" href="<?= isset($base_url) ? $base_url : '' ?>/website/admin/login.php?page=totpSetup">&larr; Terug naar Beveiliging</a>
	<h2>Login logboek</h2>
	<p>Laatste 300 login-pogingen. Groen = geslaagd, rood = mislukt, oranje = geblokkeerd.</p>

	<?php if ($error !== ''): ?>
		<div class="loginMessage" style="color:red;"><?= htmlspecialchars($error) ?></div>
	<?php elseif (empty($entries)): ?>
		<p>Nog geen logregels gevonden.</p>
	<?php else: ?>
		<table class="loginLogTable">
			<thead>
				<tr>
					<th>Tijdstip</th>
					<th>Gebruiker</th>
					<th>IP</th>
					<th>Resultaat</th>
					<th>Browser</th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ($entries as $entry): ?>
				<tr>
					<td><?= htmlspecialchars($entry['created_at']) ?></td>
					<td><?= htmlspecialchars($entry['username'] ?? '-') ?></td>
					<td><?= htmlspecialchars($entry['ip']) ?></td>
					<td class="<?= loginLogResultClass($entry['result']) ?>">
						<?= htmlspecialchars($resultLabels[$entry['result']] ?? $entry['result']) ?>
					</td>
					<td class="userAgent"><?= htmlspecialchars(mb_strimwidth($entry['user_agent'] ?? '', 0, 60, '…')) ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>
