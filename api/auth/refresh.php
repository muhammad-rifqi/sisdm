<?php
require_once __DIR__ . '/../../config/auth.php';

// Perpanjang sesi hanya jika token masih dalam grace period setelah expired
$token = get_bearer_token();
if (!$token) json_response(['ok' => false, 'error' => 'missing_token', 'message' => 'Token tidak ditemukan.'], 401);

$auth = authenticate_token($token, true);
if (!$auth['ok']) {
    json_response(['ok' => false, 'error' => $auth['error'], 'message' => $auth['message']], 401);
}

// Kalau belum expired, tetap bisa perpanjang (misal user klik "Lanjutkan" lebih awal)
// Cabut sesi lama, terbitkan token baru
revoke_session((string)$auth['payload']['jti']);

$ip = $_SERVER['REMOTE_ADDR'] ?? null;
$ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
$session = issue_session($auth['user'], $ip, $ua);
set_token_cookie($session['token'], $session['expires_at']);

json_response([
    'ok' => true,
    'message' => 'Sesi berhasil dilanjutkan.',
    'data' => [
        'token' => $session['token'],
        'token_type' => $session['token_type'],
        'expires_at' => $session['expires_at'],
        'expires_in' => $session['expires_in'],
        'user' => $auth['user'],
    ],
]);
