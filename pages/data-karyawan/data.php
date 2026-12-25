<?php
// pages/data-karyawan/data.php
// Server-side endpoint for DataTables (dummy data from jsonplaceholder.typicode.com)
header('Content-Type: application/json; charset=utf-8');

$draw   = isset($_GET['draw']) ? (int)$_GET['draw'] : 0;
$start  = isset($_GET['start']) ? max(0, (int)$_GET['start']) : 0;
$length = isset($_GET['length']) ? (int)$_GET['length'] : 10;
$search = isset($_GET['search']['value']) ? trim((string)$_GET['search']['value']) : '';

$orderColIndex = isset($_GET['order'][0]['column']) ? (int)$_GET['order'][0]['column'] : 0;
$orderDir = (isset($_GET['order'][0]['dir']) && strtolower($_GET['order'][0]['dir']) === 'desc') ? 'desc' : 'asc';

// Map column index to data keys
$columns = ['id', 'name', 'email', 'phone', 'company', 'city', 'status'];
$orderKey = $columns[$orderColIndex] ?? 'id';

// Fetch dummy data from jsonplaceholder
$cacheFile = __DIR__ . '/../../storage/cache_jsonplaceholder_users.json';
$cacheTtl = 300; // 5 minutes
$data = null;

if (is_file($cacheFile) && (time() - filemtime($cacheFile) < $cacheTtl)) {
    $raw = file_get_contents($cacheFile);
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) $data = $decoded;
}

if ($data === null) {
    $context = stream_context_create([
        'http' => ['timeout' => 5, 'ignore_errors' => true],
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true]
    ]);
    $raw = @file_get_contents('https://jsonplaceholder.typicode.com/users', false, $context);
    $decoded = json_decode($raw ?: '[]', true);
    if (!is_array($decoded)) $decoded = [];

    // Normalize into employee-like rows
    $statuses = ['Aktif', 'Aktif', 'Kontrak', 'Aktif', 'Probation', 'Aktif', 'Kontrak', 'Aktif', 'Aktif', 'Probation'];
    $data = [];
    foreach ($decoded as $i => $u) {
        $data[] = [
            'id'      => (int)($u['id'] ?? ($i + 1)),
            'name'    => (string)($u['name'] ?? '-'),
            'email'   => (string)($u['email'] ?? '-'),
            'phone'   => (string)($u['phone'] ?? '-'),
            'company' => (string)($u['company']['name'] ?? '-'),
            'city'    => (string)($u['address']['city'] ?? '-'),
            'status'  => $statuses[$i % count($statuses)],
        ];
    }

    // Ensure cache dir exists
    $cacheDir = dirname($cacheFile);
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0777, true);
    }
    @file_put_contents($cacheFile, json_encode($data));
}

$totalRecords = count($data);

// Filter (global search)
$filtered = $data;
if ($search !== '') {
    $q = mb_strtolower($search);
    $filtered = array_values(array_filter($data, function ($row) use ($q) {
        foreach ($row as $v) {
            if (mb_strpos(mb_strtolower((string)$v), $q) !== false) return true;
        }
        return false;
    }));
}
$filteredRecords = count($filtered);

// Sort
usort($filtered, function ($a, $b) use ($orderKey, $orderDir) {
    $va = $a[$orderKey] ?? '';
    $vb = $b[$orderKey] ?? '';
    if (is_numeric($va) && is_numeric($vb)) {
        $cmp = ($va <=> $vb);
    } else {
        $cmp = strcasecmp((string)$va, (string)$vb);
    }
    return $orderDir === 'desc' ? -$cmp : $cmp;
});

// Paging
if ($length === -1) {
    $pageData = $filtered;
} else {
    $length = max(1, min(100, $length));
    $pageData = array_slice($filtered, $start, $length);
}

echo json_encode([
    'draw' => $draw,
    'recordsTotal' => $totalRecords,
    'recordsFiltered' => $filteredRecords,
    'data' => array_values($pageData),
], JSON_UNESCAPED_UNICODE);
