<?php
// api/karyawan.php - API Data Karyawan
// GET  : daftar karyawan (atau detail bila ?id= diberikan; format DataTables bila ?draw= ada)
// POST : tambah karyawan
// PUT / PATCH : ubah karyawan
require_once __DIR__ . '/../config/auth.php';

$auth = require_api_auth(); // token HTKN (Bearer / cookie); akses langsung tanpa login ditolak
$method = $_SERVER['REQUEST_METHOD'] ?? '';

/** Field yang dapat diisi dari request. */
function karyawan_input_fields(): array {
    return [
        'nip', 'nama', 'email', 'telepon', 'jenis_kelamin', 'tempat_lahir',
        'tanggal_lahir', 'alamat', 'perusahaan', 'departemen', 'jabatan',
        'kota', 'tanggal_masuk', 'status',
    ];
}

/** Ambil satu baris karyawan berdasarkan id. */
function karyawan_row(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT * FROM karyawan WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** Validasi data karyawan, kembalikan pesan error atau null bila valid. */
function karyawan_validate(array $d): ?string {
    if (trim((string)($d['nama'] ?? '')) === '') return 'Nama wajib diisi.';
    if (trim((string)($d['email'] ?? '')) === '') return 'Email wajib diisi.';
    if (!filter_var(trim((string)$d['email']), FILTER_VALIDATE_EMAIL)) return 'Format email tidak valid.';
    if (!in_array(strtoupper(trim((string)($d['jenis_kelamin'] ?? 'L'))), ['L', 'P'], true)) {
        return 'jenis_kelamin harus L atau P.';
    }
    if (!in_array(trim((string)($d['status'] ?? 'Aktif')), ['Aktif', 'Kontrak', 'Probation', 'Nonaktif'], true)) {
        return 'Status tidak dikenal.';
    }
    foreach (['tanggal_lahir', 'tanggal_masuk'] as $dateField) {
        $val = trim((string)($d[$dateField] ?? ''));
        if ($val !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $val)) {
            return "Format $dateField harus YYYY-MM-DD.";
        }
    }
    return null;
}

/** Bangun nilai bersih untuk INSERT/UPDATE dari array data. */
function karyawan_values(array $d, string $nip): array {
    $str = function ($key) use ($d) {
        $v = trim((string)($d[$key] ?? ''));
        return $v === '' ? null : $v;
    };
    return [
        ':nip'           => $nip,
        ':nama'          => trim((string)$d['nama']),
        ':email'         => trim((string)$d['email']),
        ':telepon'       => $str('telepon'),
        ':jenis_kelamin' => strtoupper(trim((string)($d['jenis_kelamin'] ?? 'L'))),
        ':tempat_lahir'  => $str('tempat_lahir'),
        ':tanggal_lahir' => $str('tanggal_lahir'),
        ':alamat'        => $str('alamat'),
        ':perusahaan'    => $str('perusahaan') ?: 'Daya Medika',
        ':departemen'    => $str('departemen'),
        ':jabatan'       => $str('jabatan'),
        ':kota'          => $str('kota'),
        ':tanggal_masuk' => $str('tanggal_masuk'),
        ':status'        => trim((string)($d['status'] ?? 'Aktif')),
    ];
}

try {
    $pdo = db();

    // ---------------------------------------------------------
    // GET: detail (?id=), DataTables (?draw=), atau daftar biasa
    // ---------------------------------------------------------
    if ($method === 'GET') {
        if (isset($_GET['id']) && $_GET['id'] !== '') {
            $id = (int)$_GET['id'];
            $row = $id > 0 ? karyawan_row($pdo, $id) : null;
            if (!$row) {
                json_response(['ok' => false, 'error' => 'not_found', 'message' => 'Karyawan tidak ditemukan.'], 404);
            }
            json_response(['ok' => true, 'data' => $row]);
        }

        $columns = [
            'id'            => 'k.id',
            'nip'           => 'k.nip',
            'nama'          => 'k.nama',
            'email'         => 'k.email',
            'telepon'       => 'k.telepon',
            'perusahaan'    => 'k.perusahaan',
            'departemen'    => 'k.departemen',
            'jabatan'       => 'k.jabatan',
            'kota'          => 'k.kota',
            'tanggal_masuk' => 'k.tanggal_masuk',
            'status'        => 'k.status',
        ];
        $columnKeys = array_keys($columns);
        $where = [];
        $params = [];

        $escapeLike = function (string $s): string {
            return '%' . str_replace(['%', '_'], ['\\%', '\\_'], $s) . '%';
        };

        $q = trim((string)($_GET['q'] ?? ''));
        $search = trim((string)($_GET['search']['value'] ?? ''));
        if ($search !== '') $q = $search;

        if ($q !== '') {
            $or = [];
            $i = 0;
            foreach ($columns as $expr) {
                $param = ':q_' . $i++; // placeholder unik (PDO native prepare tidak izinkan nama duplikat)
                $or[] = $expr . ' LIKE ' . $param;
                $params[$param] = $escapeLike($q);
            }
            $where[] = '(' . implode(' OR ', $or) . ')';
        }
        $status = trim((string)($_GET['status'] ?? ''));
        if ($status !== '') {
            $where[] = 'k.status = :status';
            $params[':status'] = $status;
        }
        if (!empty($_GET['columns']) && is_array($_GET['columns'])) {
            foreach ($_GET['columns'] as $i => $col) {
                $val = trim((string)($col['search']['value'] ?? ''));
                if ($val === '' || !isset($columnKeys[$i])) continue;
                $param = ':col_' . $i;
                $where[] = $columns[$columnKeys[$i]] . ' LIKE ' . $param;
                $params[$param] = $escapeLike($val);
            }
        }
        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM karyawan k $whereSql");
        $countStmt->execute($params);
        $filtered = (int)$countStmt->fetchColumn();
        $total = (int)$pdo->query('SELECT COUNT(*) FROM karyawan')->fetchColumn();

        $orderColIndex = isset($_GET['order'][0]['column']) ? (int)$_GET['order'][0]['column'] : 0;
        $orderKey = $columnKeys[$orderColIndex] ?? 'id';
        $orderDir = (isset($_GET['order'][0]['dir']) && strtolower($_GET['order'][0]['dir']) === 'desc') ? 'DESC' : 'ASC';

        $isDataTables = isset($_GET['draw']);
        $fields = $isDataTables
            ? 'k.id, k.nip, k.nama, k.email, k.telepon, k.perusahaan, k.departemen, k.jabatan, k.kota, k.tanggal_masuk, k.status'
            : 'k.*';
        $sql = "SELECT $fields FROM karyawan k $whereSql ORDER BY {$columns[$orderKey]} $orderDir";

        if ($isDataTables && (int)($_GET['length'] ?? -1) !== -1) {
            $length = max(1, min(100, (int)$_GET['length']));
            $start = max(0, (int)$_GET['start']);
            $sql .= ' LIMIT :limit OFFSET :offset';
        } elseif (!$isDataTables) {
            $limit = isset($_GET['limit']) ? max(1, min(500, (int)$_GET['limit'])) : 100;
            $offset = isset($_GET['offset']) ? max(0, (int)$_GET['offset']) : 0;
            $sql .= ' LIMIT :limit OFFSET :offset';
        }

        $stmt = $pdo->prepare($sql);
        foreach ($params as $key => $value) $stmt->bindValue($key, $value, PDO::PARAM_STR);
        if (strpos($sql, ':limit') !== false) {
            $stmt->bindValue(':limit', $isDataTables ? $length : $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $isDataTables ? $start : $offset, PDO::PARAM_INT);
        }
        $stmt->execute();
        $rows = $stmt->fetchAll();

        if ($isDataTables) {
            json_response([
                'draw' => (int)$_GET['draw'],
                'recordsTotal' => $total,
                'recordsFiltered' => $filtered,
                'data' => $rows,
            ]);
        }
        json_response(['ok' => true, 'total' => $filtered, 'data' => $rows]);
    }

    // ---------------------------------------------------------
    // POST: tambah karyawan
    // ---------------------------------------------------------
    if ($method === 'POST') {
        $body = read_json_body();
        if (!$body) $body = $_POST;

        $err = karyawan_validate($body);
        if ($err) json_response(['ok' => false, 'error' => 'validation_error', 'message' => $err], 422);

        $nip = trim((string)($body['nip'] ?? ''));
        if ($nip === '') {
            $nip = 'DM-' . date('Y') . '-' . str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        }
        $email = trim((string)$body['email']);

        $check = $pdo->prepare('SELECT id FROM karyawan WHERE email = :email OR nip = :nip LIMIT 1');
        $check->execute([':email' => $email, ':nip' => $nip]);
        if ($check->fetch()) {
            json_response(['ok' => false, 'error' => 'duplicate_entry', 'message' => 'Email atau NIP sudah terdaftar.'], 409);
        }

        $stmt = $pdo->prepare(
            'INSERT INTO karyawan
                (nip, nama, email, telepon, jenis_kelamin, tempat_lahir, tanggal_lahir,
                 alamat, perusahaan, departemen, jabatan, kota, tanggal_masuk, status)
             VALUES
                (:nip, :nama, :email, :telepon, :jenis_kelamin, :tempat_lahir, :tanggal_lahir,
                 :alamat, :perusahaan, :departemen, :jabatan, :kota, :tanggal_masuk, :status)'
        );
        $stmt->execute(karyawan_values($body, $nip));
        $id = (int)$pdo->lastInsertId();

        json_response([
            'ok' => true,
            'message' => 'Karyawan berhasil ditambah.',
            'data' => karyawan_row($pdo, $id),
        ], 201);
    }

    // ---------------------------------------------------------
    // PUT / PATCH: ubah karyawan
    // ---------------------------------------------------------
    if ($method === 'PUT' || $method === 'PATCH') {
        $body = read_json_body();
        if (!$body) parse_str(file_get_contents('php://input') ?: '', $body);
        $id = (int)($body['id'] ?? $_GET['id'] ?? 0);
        if ($id <= 0) {
            json_response(['ok' => false, 'error' => 'validation_error', 'message' => 'ID karyawan wajib diisi.'], 422);
        }
        $existing = karyawan_row($pdo, $id);
        if (!$existing) {
            json_response(['ok' => false, 'error' => 'not_found', 'message' => 'Karyawan tidak ditemukan.'], 404);
        }

        // Gabungkan data lama dengan field yang dikirim (mendukung update sebagian)
        $merged = $existing;
        foreach (karyawan_input_fields() as $field) {
            if (array_key_exists($field, $body)) $merged[$field] = $body[$field];
        }
        $err = karyawan_validate($merged);
        if ($err) json_response(['ok' => false, 'error' => 'validation_error', 'message' => $err], 422);

        $nip = trim((string)$merged['nip']);
        $email = trim((string)$merged['email']);
        $check = $pdo->prepare('SELECT id FROM karyawan WHERE (email = :email OR nip = :nip) AND id <> :id LIMIT 1');
        $check->execute([':email' => $email, ':nip' => $nip, ':id' => $id]);
        if ($check->fetch()) {
            json_response(['ok' => false, 'error' => 'duplicate_entry', 'message' => 'Email atau NIP sudah dipakai karyawan lain.'], 409);
        }

        $stmt = $pdo->prepare(
            'UPDATE karyawan SET
                nip = :nip, nama = :nama, email = :email, telepon = :telepon,
                jenis_kelamin = :jenis_kelamin, tempat_lahir = :tempat_lahir,
                tanggal_lahir = :tanggal_lahir, alamat = :alamat,
                perusahaan = :perusahaan, departemen = :departemen,
                jabatan = :jabatan, kota = :kota, tanggal_masuk = :tanggal_masuk,
                status = :status
             WHERE id = :id'
        );
        $values = karyawan_values($merged, $nip);
        $values[':id'] = $id;
        $stmt->execute($values);

        json_response([
            'ok' => true,
            'message' => 'Data karyawan berhasil diperbarui.',
            'data' => karyawan_row($pdo, $id),
        ]);
    }

    json_response(['ok' => false, 'error' => 'method_not_allowed', 'message' => 'Gunakan GET, POST, PUT, atau PATCH.'], 405);
} catch (Throwable $e) {
    json_response(['ok' => false, 'error' => 'server_error', 'message' => 'Terjadi kesalahan server.', 'detail' => $e->getMessage()], 500);
}
