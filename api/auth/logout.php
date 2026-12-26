<?php
require_once __DIR__ . '/../../config/auth.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'method_not_allowed', 'message' => 'Gunakan POST.'], 405);
}

$cfg = auth_config();
$tokens = array_filter([
    get_bearer_token(),
    $_COOKIE[$cfg['cookie_name']] ?? null,
]);

// Cabut semua sesi yang terkait (header Bearer dan cookie bisa berbeda)
foreach (array_unique($tokens) as $token) {
    $decoded = token_decode((string)$token);
    if ($decoded && !empty($decoded['payload']['jti'])) {
        revoke_session((string)$decoded['payload']['jti']);
    }
}

// Hancurkan session PHP + cookie session & cookie token
clear_login_session();
clear_token_cookie();

json_response(['ok' => true, 'message' => 'Logout berhasil.']);
