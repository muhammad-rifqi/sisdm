<?php
// config/auth.php - Auth helper (token mirip JWT, bukan JWT library)

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $config = require __DIR__ . '/database.php';
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $config['host'],
        $config['port'],
        $config['database'],
        $config['charset']
    );
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function auth_config(): array {
    return [
        'secret' => 'sisdm-hris-secret-change-this-2026', // ganti di production
        'ttl' => 1800,            // masa aktif token (detik) = 30 menit
        'refresh_grace' => 86400, // grace period untuk "Lanjutkan Sesi" setelah expired (detik) = 24 jam
        'cookie_name' => 'hris_token',
        'issuer' => 'sisdm-hris',
    ];
}

function b64url_encode(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function b64url_decode(string $data): string {
    $pad = strlen($data) % 4;
    if ($pad) $data .= str_repeat('=', 4 - $pad);
    return base64_decode(strtr($data, '-_', '+/')) ?: '';
}

function token_sign(array $payload): string {
    $cfg = auth_config();
    $header = ['typ' => 'HTKN', 'alg' => 'HS256']; // HTKN = custom token (mirip JWT)
    $segments = [
        b64url_encode(json_encode($header, JSON_UNESCAPED_SLASHES)),
        b64url_encode(json_encode($payload, JSON_UNESCAPED_SLASHES)),
    ];
    $signingInput = implode('.', $segments);
    $signature = hash_hmac('sha256', $signingInput, $cfg['secret'], true);
    $segments[] = b64url_encode($signature);
    return implode('.', $segments);
}

function token_decode(string $token): ?array {
    $parts = explode('.', $token);
    if (count($parts) !== 3) return null;
    [$h64, $p64, $s64] = $parts;
    $header = json_decode(b64url_decode($h64), true);
    $payload = json_decode(b64url_decode($p64), true);
    $signature = b64url_decode($s64);
    if (!is_array($header) || !is_array($payload) || $signature === '') return null;
    return ['header' => $header, 'payload' => $payload, 'signature' => $signature, 'signing_input' => $h64 . '.' . $p64];
}

function token_verify(string $token, bool $ignoreExpiry = false): ?array {
    $cfg = auth_config();
    $decoded = token_decode($token);
    if (!$decoded) return null;

    $expected = hash_hmac('sha256', $decoded['signing_input'], $cfg['secret'], true);
    if (!hash_equals($expected, $decoded['signature'])) return null;

    $payload = $decoded['payload'];
    if (($payload['iss'] ?? '') !== $cfg['issuer']) return null;
    if (!$ignoreExpiry) {
        $exp = (int)($payload['exp'] ?? 0);
        if ($exp <= 0 || time() >= $exp) return null;
    }
    return $payload;
}

function uuidv4(): string {
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

function issue_session(array $user, ?string $ip, ?string $ua): array {
    $cfg = auth_config();
    $now = time();
    $exp = $now + (int)$cfg['ttl'];
    $jti = uuidv4();

    $payload = [
        'iss' => $cfg['issuer'],
        'sub' => (int)$user['id'],
        'name' => $user['name'],
        'role' => $user['role'],
        'email' => $user['email'],
        'iat' => $now,
        'exp' => $exp,
        'jti' => $jti,
    ];
    $token = token_sign($payload);
    $tokenHash = hash('sha256', $token);

    $stmt = db()->prepare(
        'INSERT INTO user_sessions (user_id, token_id, token_hash, issued_at, expires_at, ip_address, user_agent)
         VALUES (:user_id, :token_id, :token_hash, :issued_at, :expires_at, :ip_address, :user_agent)'
    );
    $stmt->execute([
        ':user_id' => (int)$user['id'],
        ':token_id' => $jti,
        ':token_hash' => $tokenHash,
        ':issued_at' => date('Y-m-d H:i:s', $now),
        ':expires_at' => date('Y-m-d H:i:s', $exp),
        ':ip_address' => $ip ? substr($ip, 0, 45) : null,
        ':user_agent' => $ua ? substr($ua, 0, 255) : null,
    ]);

    return [
        'token' => $token,
        'token_type' => 'Bearer',
        'expires_at' => $exp,
        'expires_in' => (int)$cfg['ttl'],
        'jti' => $jti,
    ];
}

function get_bearer_token(): ?string {
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (is_string($header) && preg_match('/^Bearer\s+(.+)$/i', trim($header), $m)) {
        return trim($m[1]);
    }
    // fallback: cookie (untuk page guard PHP)
    $cfg = auth_config();
    if (!empty($_COOKIE[$cfg['cookie_name']])) return (string)$_COOKIE[$cfg['cookie_name']];
    // fallback: body/query (untuk kasus tertentu)
    if (!empty($_POST['token'])) return (string)$_POST['token'];
    if (!empty($_GET['token'])) return (string)$_GET['token'];
    return null;
}

function find_session_by_jti(string $jti): ?array {
    $stmt = db()->prepare('SELECT s.*, u.name, u.email, u.role, u.is_active
        FROM user_sessions s
        JOIN users u ON u.id = s.user_id
        WHERE s.token_id = :jti LIMIT 1');
    $stmt->execute([':jti' => $jti]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function authenticate_token(string $token, bool $allowExpiredForRefresh = false): array {
    $cfg = auth_config();
    // Verifikasi tanda tangan & issuer tanpa menolak expiry di sini,
    // supaya status expired bisa dibedakan dari token palsu (invalid_token).
    $payload = token_verify($token, true);
    if (!$payload) {
        return ['ok' => false, 'error' => 'invalid_token', 'message' => 'Token tidak valid.'];
    }

    $exp = (int)($payload['exp'] ?? 0);
    $isExpired = $exp > 0 && time() >= $exp;
    if ($isExpired && !$allowExpiredForRefresh) {
        return ['ok' => false, 'error' => 'token_expired', 'message' => 'Sesi telah berakhir.'];
    }
    if ($isExpired && $allowExpiredForRefresh) {
        $graceLimit = $exp + (int)$cfg['refresh_grace'];
        if (time() > $graceLimit) {
            return ['ok' => false, 'error' => 'refresh_window_expired', 'message' => 'Sesi sudah terlalu lama berakhir. Silakan login ulang.'];
        }
    }

    $session = find_session_by_jti((string)$payload['jti']);
    if (!$session) {
        return ['ok' => false, 'error' => 'session_not_found', 'message' => 'Sesi tidak ditemukan.'];
    }
    if (!empty($session['revoked_at'])) {
        return ['ok' => false, 'error' => 'session_revoked', 'message' => 'Sesi sudah dicabut/logout.'];
    }
    if ((int)$session['is_active'] !== 1) {
        return ['ok' => false, 'error' => 'user_inactive', 'message' => 'Akun tidak aktif.'];
    }

    // pastikan token hash cocok dengan record (mendeteksi token lain dengan jti sama / tampering)
    if (!hash_equals((string)$session['token_hash'], hash('sha256', $token))) {
        return ['ok' => false, 'error' => 'token_mismatch', 'message' => 'Token tidak cocok dengan sesi.'];
    }

    return [
        'ok' => true,
        'payload' => $payload,
        'session' => $session,
        'expired' => $isExpired,
        'user' => [
            'id' => (int)$session['user_id'],
            'name' => $session['name'],
            'email' => $session['email'],
            'role' => $session['role'],
        ],
    ];
}

function revoke_session(string $jti): void {
    $stmt = db()->prepare('UPDATE user_sessions SET revoked_at = NOW() WHERE token_id = :jti AND revoked_at IS NULL');
    $stmt->execute([':jti' => $jti]);
}

function set_token_cookie(string $token, int $exp): void {
    $cfg = auth_config();
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    setcookie($cfg['cookie_name'], $token, [
        'expires' => $exp,
        'path' => '/',
        'httponly' => false, // false agar JS bisa baca untuk popup expiry; proteksi utama tetap signature+DB
        'samesite' => 'Lax',
        'secure' => $secure,
    ]);
}

function clear_token_cookie(): void {
    $cfg = auth_config();
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    // Hapus cookie token di path root dan path aplikasi (antisipasi cookie lama)
    foreach (['/', '/sisdm'] as $path) {
        setcookie($cfg['cookie_name'], '', [
            'expires' => time() - 42000,
            'path' => $path,
            'httponly' => false,
            'samesite' => 'Lax',
            'secure' => $secure,
        ]);
    }
    unset($_COOKIE[$cfg['cookie_name']]);
}

function json_response(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function read_json_body(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function require_api_auth(): array {
    $token = get_bearer_token();
    if (!$token) json_response(['ok' => false, 'error' => 'missing_token', 'message' => 'Token tidak ditemukan.'], 401);
    $auth = authenticate_token($token, false);
    if (!$auth['ok']) {
        $status = in_array($auth['error'], ['token_expired'], true) ? 401 : 401;
        json_response(['ok' => false, 'error' => $auth['error'], 'message' => $auth['message']], $status);
    }
    return $auth;
}

function start_auth_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name('hris_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $secure,
    ]);
    session_start();
}

function mark_login_session(array $user): void {
    start_auth_session();
    session_regenerate_id(true);
    $_SESSION['hris_login_verified'] = true;
    $_SESSION['hris_user_id'] = (int)$user['id'];
}

function clear_login_session(): void {
    static $cleared = false;
    if ($cleared) return;
    $cleared = true;

    if (session_status() === PHP_SESSION_ACTIVE) {
        // Hapus seluruh data session PHP
        $_SESSION = [];
    } else {
        // Samakan parameter cookie tanpa memulai session baru
        session_name('hris_session');
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => $secure,
        ]);
    }

    // Hapus cookie session PHP (httponly) agar tidak tersisa di browser
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'] ?: '/',
            'domain' => (string)($params['domain'] ?? ''),
            'secure' => (bool)($params['secure'] ?? false),
            'httponly' => true,
            'samesite' => $params['samesite'] ?: 'Lax',
        ]);
    }

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function require_page_auth(): array {
    $cfg = auth_config();
    // Jangan simpan halaman terproteksi di cache browser (tombol Back setelah logout)
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');

    $token = $_COOKIE[$cfg['cookie_name']] ?? '';
    $auth = $token ? authenticate_token($token, false) : ['ok' => false, 'error' => 'missing_token'];

    // Akses halaman hanya boleh setelah login melalui aplikasi (flag sesi PHP + token aktif)
    start_auth_session();
    $verified = !empty($_SESSION['hris_login_verified'])
        && (int)($_SESSION['hris_user_id'] ?? 0) === (int)($auth['user']['id'] ?? 0);

    if (!$auth['ok'] || !$verified) {
        clear_token_cookie();
        clear_login_session();
        $reason = $auth['ok'] ? 'no_login_session' : $auth['error'];
        header('Location: /sisdm/index.php?auth=required&reason=' . rawurlencode($reason));
        exit;
    }
    return $auth;
}
