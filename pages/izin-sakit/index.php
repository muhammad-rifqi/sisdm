<?php
// Akses langsung tanpa login tidak diizinkan
require_once __DIR__ . '/../../config/auth.php';
require_page_auth();

$activeSlug = 'izin-sakit';
$pageTitle  = 'Izin Sakit & Surat Dokter';
$breadcrumbs = ['Home', 'Pengajuan', 'Izin Sakit & Surat Dokter'];
$pageScript = '';
$notifCount = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';

$icon = 'stethoscope';
$description = 'Catat izin sakit karyawan dan simpan lampiran surat keterangan dokter.';
$features = [
        ['icon' => 'file-plus', 'title' => 'Catat izin sakit', 'desc' => 'Input izin sakit karyawan.'],
        ['icon' => 'file-image', 'title' => 'Surat dokter', 'desc' => 'Simpan lampiran surat.'],
        ['icon' => 'calendar', 'title' => 'Periode sakit', 'desc' => 'Pantau durasi izin.'],
        ['icon' => 'shield-check', 'title' => 'Verifikasi', 'desc' => 'Validasi dokumen.'],
    ];
?>
<div class="space-y-6">
  <?php
  $bannerSection = 'Pengajuan & Approval';
  $bannerTitle   = 'Izin Sakit & Surat Dokter';
  $bannerDesc    = $description;
  $bannerIcon    = $icon;
  $bannerButtons = [
      ['label' => 'Catat Izin Sakit', 'icon' => 'file-plus', 'primary' => true, 'onclick' => "window.showToast && showToast('Fitur pencatatan izin sakit akan segera tersedia.', 'info')"],
      ['label' => 'Lihat Fitur', 'icon' => 'stethoscope', 'href' => '#fitur-izin'],
  ];
  require __DIR__ . '/../../layout/banner.php';
  ?>
  <div id="fitur-izin">
    <?php require __DIR__ . '/../_placeholder.php'; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>

