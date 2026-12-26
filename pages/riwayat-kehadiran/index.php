<?php
// Akses langsung tanpa login tidak diizinkan
require_once __DIR__ . '/../../config/auth.php';
require_page_auth();

$activeSlug = 'riwayat-kehadiran';
$pageTitle  = 'Riwayat Kehadiran';
$breadcrumbs = ['Home', 'Absensi', 'Riwayat Kehadiran'];
$pageScript = 'widgets.js';
$notifCount = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';

$icon = 'history';
$description = 'Lihat histori kehadiran karyawan lengkap dengan filter tanggal dan status.';
?>
<div class="space-y-6">
  <?php
  $bannerSection = 'Absensi';
  $bannerTitle   = 'Riwayat Kehadiran';
  $bannerDesc    = $description;
  $bannerIcon    = $icon;
  $bannerButtons = [
      ['label' => 'Lihat Rekap', 'icon' => 'bar-chart-3', 'href' => '#rekap-kehadiran', 'primary' => true],
  ];
  require __DIR__ . '/../../layout/banner.php';
  ?>

  <!-- Rekap Kehadiran Harian -->
  <section id="rekap-kehadiran" class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
      <div>
        <h3 class="text-base font-bold text-slate-900">Rekap Kehadiran Harian</h3>
        <p class="text-xs text-slate-500 mt-0.5">Ringkasan kehadiran, keterlambatan, dan izin/cuti karyawan.
        </p>
      </div>
      <!-- Toggle Mingguan / Bulanan -->
      <div class="inline-flex p-1 bg-slate-100 rounded-xl border border-slate-200 self-start sm:self-auto">
        <button id="btn-weekly" onclick="switchChartPeriod('weekly')"
          class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-blue-700 shadow-sm transition-all">
          Mingguan
        </button>
        <button id="btn-monthly" onclick="switchChartPeriod('monthly')"
          class="px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all">
          Bulanan
        </button>
      </div>
    </div>

    <!-- Legend Summary -->
    <div class="flex flex-wrap items-center gap-4 mb-4 text-xs">
      <div class="flex items-center gap-1.5">
        <span class="w-3 h-3 rounded-sm bg-[#1d4ed8]"></span>
        <span class="text-slate-600 font-medium">Hadir</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="w-3 h-3 rounded-sm bg-[#f59e0b]"></span>
        <span class="text-slate-600 font-medium">Terlambat</span>
      </div>
      <div class="flex items-center gap-1.5">
        <span class="w-3 h-3 rounded-sm bg-[#06b6d4]"></span>
        <span class="text-slate-600 font-medium">Izin / Cuti</span>
      </div>
    </div>

    <!-- Chart Canvas Container -->
    <div class="relative w-full h-72 sm:h-80">
      <canvas id="attendanceChart"></canvas>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>
