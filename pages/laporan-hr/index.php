<?php
// Akses langsung tanpa login tidak diizinkan
require_once __DIR__ . '/../../config/auth.php';
require_page_auth();

$activeSlug = 'laporan-hr';
$pageTitle  = 'Laporan HR';
$breadcrumbs = ['Home', 'Laporan', 'Laporan HR'];
$pageScript = '';
$notifCount = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';

$icon = 'bar-chart-3';
$description = 'Lihat laporan dan ringkasan HR seperti kehadiran, cuti, dan rekap operasional.';
$features = [
        ['icon' => 'bar-chart-3', 'title' => 'Laporan kehadiran', 'desc' => 'Rekap hadir/telat/izin.'],
        ['icon' => 'pie-chart', 'title' => 'Laporan cuti', 'desc' => 'Pemakaian cuti per periode.'],
        ['icon' => 'file-text', 'title' => 'Laporan reimbursement', 'desc' => 'Ringkasan klaim biaya.'],
        ['icon' => 'download', 'title' => 'Ekspor laporan', 'desc' => 'Unduh PDF/Excel.'],
    ];
?>
<div class="space-y-6">
  <?php
  $bannerSection = 'Laporan';
  $bannerTitle   = 'Laporan HR';
  $bannerDesc    = $description;
  $bannerIcon    = $icon;
  $bannerButtons = [
      ['label' => 'Unduh Laporan', 'icon' => 'download', 'primary' => true, 'onclick' => "window.showToast && showToast('Fitur unduh laporan akan segera tersedia.', 'info')"],
      ['label' => 'Lihat Fitur', 'icon' => 'bar-chart-3', 'href' => '#fitur-laporan'],
  ];
  require __DIR__ . '/../../layout/banner.php';
  ?>
  <div id="fitur-laporan">
    <?php require __DIR__ . '/../_placeholder.php'; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>

