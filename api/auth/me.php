<?php
require_once __DIR__ . '/../../config/auth.php';

$token = get_bearer_token();
if (!$token) json_response(['ok' => false, 'error' => 'missing_token', 'message' => 'Token tidak ditemukan.'], 401);

$auth = authenticate_token($token, false);
if (!$auth['ok']) {
    json_response(['ok' => false, 'error' => $auth['error'], 'message' => $auth['message'], 'expired' => ($auth['error'] === 'token_expired')], 401);
}

json_response([
    'ok' => true,
    'data' => [
        'user' => $auth['user'],
        'expires_at' => (int)$auth['payload']['exp'],
        'expires_in' => max(0, (int)$auth['payload']['exp'] - time()),
        'token_id' => $auth['payload']['jti'],
    ],
]);
