<?php
// Konfigurasi dasar aplikasi HRIS
$appName = 'Aplikasi HRIS';
$companyName = 'DAYA Medika';
$companyUnit = 'HRD Daya Medika';

// Sesuaikan jika nama folder proyek berbeda
$baseUrl = '/sisdm';

$menus = [
    [
        'label' => 'Dashboard',
        'icon' => 'layout-dashboard',
        'url' => $baseUrl . '/pages/dashboard/index.php',
        'slug' => 'dashboard',
        'section' => 'main',
    ],
    [
        'label' => 'Data Karyawan',
        'icon' => 'users',
        'url' => $baseUrl . '/pages/data-karyawan/index.php',
        'slug' => 'data-karyawan',
        'section' => 'main',
    ],
    [
        'label' => 'Import CSV Fingerprint',
        'icon' => 'file-up',
        'url' => $baseUrl . '/pages/import-csv/index.php',
        'slug' => 'import-csv',
        'section' => 'absensi',
    ],
    [
        'label' => 'Proses Absensi',
        'icon' => 'calculator',
        'url' => $baseUrl . '/pages/proses-absensi/index.php',
        'slug' => 'proses-absensi',
        'section' => 'absensi',
    ],
    [
        'label' => 'Riwayat Kehadiran',
        'icon' => 'history',
        'url' => $baseUrl . '/pages/riwayat-kehadiran/index.php',
        'slug' => 'riwayat-kehadiran',
        'section' => 'absensi',
    ],
    [
        'label' => 'Pengajuan Cuti',
        'icon' => 'calendar-days',
        'url' => $baseUrl . '/pages/pengajuan-cuti/index.php',
        'slug' => 'pengajuan-cuti',
        'section' => 'pengajuan',
    ],
    [
        'label' => 'Reimbursement',
        'icon' => 'receipt',
        'url' => $baseUrl . '/pages/reimbursement/index.php',
        'slug' => 'reimbursement',
        'section' => 'pengajuan',
    ],
    [
        'label' => 'Izin Sakit & Surat Dokter',
        'icon' => 'stethoscope',
        'url' => $baseUrl . '/pages/izin-sakit/index.php',
        'slug' => 'izin-sakit',
        'section' => 'pengajuan',
    ],
    [
        'label' => 'Persetujuan / Approval',
        'icon' => 'circle-check-big',
        'url' => $baseUrl . '/pages/persetujuan/index.php',
        'slug' => 'persetujuan',
        'section' => 'approval',
        'badge' => 3,
    ],
    [
        'label' => 'Laporan HR',
        'icon' => 'bar-chart-3',
        'url' => $baseUrl . '/pages/laporan-hr/index.php',
        'slug' => 'laporan-hr',
        'section' => 'laporan',
    ],
];

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
