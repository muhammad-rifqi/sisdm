<?php
require_once __DIR__ . '/../../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'method_not_allowed', 'message' => 'Gunakan POST.'], 405);
}

$body = read_json_body();
$email = trim((string)($body['email'] ?? $_POST['email'] ?? ''));
$password = (string)($body['password'] ?? $_POST['password'] ?? '');

if ($email === '' || $password === '') {
    json_response(['ok' => false, 'error' => 'validation_error', 'message' => 'Email dan password wajib diisi.'], 422);
}

try {
    $stmt = db()->prepare('SELECT id, name, email, password, role, is_active FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        json_response(['ok' => false, 'error' => 'invalid_credentials', 'message' => 'Email atau password salah.'], 401);
    }
    if ((int)$user['is_active'] !== 1) {
        json_response(['ok' => false, 'error' => 'user_inactive', 'message' => 'Akun tidak aktif.'], 403);
    }

    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;
    $session = issue_session($user, $ip, $ua);
    mark_login_session($user);
    set_token_cookie($session['token'], $session['expires_at']);

    json_response([
        'ok' => true,
        'message' => 'Login berhasil.',
        'data' => [
            'token' => $session['token'],
            'token_type' => $session['token_type'],
            'expires_at' => $session['expires_at'],
            'expires_in' => $session['expires_in'],
            'user' => [
                'id' => (int)$user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ],
        ],
    ]);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => 'server_error', 'message' => 'Terjadi kesalahan server.', 'detail' => $e->getMessage()], 500);
}
