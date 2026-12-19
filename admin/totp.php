<?php
// Minimale RFC 6238 TOTP implementatie (geen externe libs).

function base32Encode($data) {
	$alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
	$bits = '';
	foreach (str_split($data) as $char) {
		$bits .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
	}
	$encoded = '';
	foreach (str_split($bits, 5) as $chunk) {
		$encoded .= $alphabet[bindec(str_pad($chunk, 5, '0'))];
	}
	return $encoded;
}

function base32Decode($data) {
	$alphabet = array_flip(str_split('ABCDEFGHIJKLMNOPQRSTUVWXYZ234567'));
	$data = strtoupper(rtrim($data, '='));
	$bits = '';
	foreach (str_split($data) as $char) {
		if (!isset($alphabet[$char])) {
			return false;
		}
		$bits .= str_pad(decbin($alphabet[$char]), 5, '0', STR_PAD_LEFT);
	}
	$decoded = '';
	foreach (str_split($bits, 8) as $chunk) {
		if (strlen($chunk) === 8) {
			$decoded .= chr(bindec($chunk));
		}
	}
	return $decoded;
}

function totpGenerateSecret($length = 20) {
	return base32Encode(random_bytes($length));
}

function totpCode($secret, $timestamp = null) {
	$timestamp = $timestamp ?? time();
	$counter = intdiv($timestamp, 30);

	// 64-bit big-endian counter
	$bin = pack('N', 0) . pack('N', $counter);
	$key = base32Decode($secret);
	if ($key === false) {
		return null;
	}
	$hash = hash_hmac('sha1', $bin, $key, true);
	$offset = ord($hash[19]) & 0x0f;
	$code = (unpack('N', substr($hash, $offset, 4))[1] & 0x7fffffff) % 1000000;
	return str_pad((string) $code, 6, '0', STR_PAD_LEFT);
}

function totpVerify($secret, $code, $window = 1) {
	$code = preg_replace('/\s+/', '', (string) $code);
	if (!preg_match('/^\d{6}$/', $code)) {
		return false;
	}
	$now = time();
	for ($i = -$window; $i <= $window; $i++) {
		$expected = totpCode($secret, $now + ($i * 30));
		if ($expected !== null && hash_equals($expected, $code)) {
			return true;
		}
	}
	return false;
}

function totpUri($secret, $accountName, $issuer = 'ATC-COMM Admin') {
	return 'otpauth://totp/' . rawurlencode($issuer) . ':' . rawurlencode($accountName)
		. '?secret=' . $secret . '&issuer=' . rawurlencode($issuer) . '&digits=6&period=30';
}
?>
