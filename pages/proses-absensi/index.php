<?php
// Akses langsung tanpa login tidak diizinkan
require_once __DIR__ . '/../../config/auth.php';
require_page_auth();

$activeSlug = 'proses-absensi';
$pageTitle  = 'Proses Absensi';
$breadcrumbs = ['Home', 'Absensi', 'Proses Absensi'];
$pageScript = '';
$notifCount = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';

$icon = 'calculator';
$description = 'Hitung rekap kehadiran, keterlambatan, lembur, dan status absensi per periode.';
?>
<div class="space-y-6">
  <?php
  $bannerSection = 'Absensi';
  $bannerTitle   = 'Proses Absensi';
  $bannerDesc    = $description;
  $bannerIcon    = $icon;
  $bannerButtons = [
      ['label' => 'Proses Absensi', 'icon' => 'calculator', 'primary' => true, 'onclick' => "window.showToast && showToast('Proses absensi akan segera tersedia.', 'info')"],
  ];
  require __DIR__ . '/../../layout/banner.php';
  ?>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>

