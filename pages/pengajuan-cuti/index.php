<?php
// Akses langsung tanpa login tidak diizinkan
require_once __DIR__ . '/../../config/auth.php';
require_page_auth();

$activeSlug = 'pengajuan-cuti';
$pageTitle  = 'Pengajuan Cuti';
$breadcrumbs = ['Home', 'Pengajuan', 'Pengajuan Cuti'];
$pageScript = '';
$notifCount = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';

$icon = 'calendar-days';
$description = 'Kelola pengajuan cuti karyawan, saldo cuti, dan status persetujuan.';
$features = [
        ['icon' => 'plus-circle', 'title' => 'Buat pengajuan', 'desc' => 'Ajukan cuti baru.'],
        ['icon' => 'wallet', 'title' => 'Saldo cuti', 'desc' => 'Pantau sisa kuota cuti.'],
        ['icon' => 'clock', 'title' => 'Status pengajuan', 'desc' => 'Lacak proses approval.'],
        ['icon' => 'calendar-check', 'title' => 'Kalender cuti', 'desc' => 'Lihat jadwal cuti tim.'],
    ];
?>
<div class="space-y-6">
  <?php
  $bannerSection = 'Pengajuan & Approval';
  $bannerTitle   = 'Pengajuan Cuti';
  $bannerDesc    = $description;
  $bannerIcon    = $icon;
  $bannerButtons = [
      ['label' => 'Ajukan Cuti', 'icon' => 'plus-circle', 'primary' => true, 'onclick' => "window.showToast && showToast('Fitur pengajuan cuti akan segera tersedia.', 'info')"],
      ['label' => 'Lihat Fitur', 'icon' => 'calendar-days', 'href' => '#fitur-cuti'],
  ];
  require __DIR__ . '/../../layout/banner.php';
  ?>
  <div id="fitur-cuti">
    <?php require __DIR__ . '/../_placeholder.php'; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>

