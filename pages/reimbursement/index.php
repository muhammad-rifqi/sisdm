<?php
// Akses langsung tanpa login tidak diizinkan
require_once __DIR__ . '/../../config/auth.php';
require_page_auth();

$activeSlug = 'reimbursement';
$pageTitle  = 'Reimbursement';
$breadcrumbs = ['Home', 'Pengajuan', 'Reimbursement'];
$pageScript = '';
$notifCount = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';

$icon = 'receipt';
$description = 'Kelola klaim reimbursement karyawan beserta bukti dan status pembayaran.';
$features = [
        ['icon' => 'receipt', 'title' => 'Pengajuan klaim', 'desc' => 'Catat klaim biaya.'],
        ['icon' => 'paperclip', 'title' => 'Lampiran bukti', 'desc' => 'Unggah nota/invoice.'],
        ['icon' => 'badge-dollar-sign', 'title' => 'Nominal & kategori', 'desc' => 'Atur jenis reimbursement.'],
        ['icon' => 'check-check', 'title' => 'Persetujuan', 'desc' => 'Proses approve/reject.'],
    ];
?>
<div class="space-y-6">
  <?php
  $bannerSection = 'Pengajuan & Approval';
  $bannerTitle   = 'Reimbursement';
  $bannerDesc    = $description;
  $bannerIcon    = $icon;
  $bannerButtons = [
      ['label' => 'Ajukan Klaim', 'icon' => 'receipt', 'primary' => true, 'onclick' => "window.showToast && showToast('Fitur pengajuan klaim akan segera tersedia.', 'info')"],
      ['label' => 'Lihat Fitur', 'icon' => 'badge-dollar-sign', 'href' => '#fitur-reimb'],
  ];
  require __DIR__ . '/../../layout/banner.php';
  ?>
  <div id="fitur-reimb">
    <?php require __DIR__ . '/../_placeholder.php'; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>

