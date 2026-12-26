<?php
// pages/data-karyawan/data.php
// Endpoint server-side DataTables: proteksi sesi halaman + delegasi penuh ke API karyawan
require_once __DIR__ . '/../../config/auth.php';

// Akses langsung tanpa sesi login aplikasi tidak diizinkan (401 JSON)
$auth = require_api_auth();
start_auth_session();
if (empty($_SESSION['hris_login_verified'])
    || (int)($_SESSION['hris_user_id'] ?? 0) !== (int)($auth['user']['id'] ?? 0)) {
    json_response([
        'ok' => false,
        'error' => 'no_login_session',
        'message' => 'Akses langsung tidak diizinkan. Silakan login terlebih dahulu.',
    ], 401);
}

// Seluruh query/pencarian/sorting/paging diproses oleh API karyawan
require __DIR__ . '/../../api/karyawan.php';
