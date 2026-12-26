<?php
if (!defined('HRIS_PAGE_ALLOWED')) {
    header('Location: /sisdm/index.php?auth=required');
    exit;
}
$bannerSection = 'Dashboard';
$bannerTitle   = 'Manajemen Kehadiran & HR';
$bannerDesc    = 'Halo, Admin HR! Berikut ringkasan kehadiran, data karyawan, dan daftar pengajuan terbaru di Daya Medika.';
$bannerIcon    = 'clipboard-check';
$bannerImage   = 'banner-hris.jpeg';
$bannerButtons = [
    ['label' => 'Kelola Karyawan', 'icon' => 'users', 'href' => h($baseUrl) . '/pages/data-karyawan/index.php', 'primary' => true],
    ['label' => 'Riwayat Kehadiran', 'icon' => 'history', 'href' => h($baseUrl) . '/pages/riwayat-kehadiran/index.php'],
];
?>
<!-- View: Dashboard HRIS -->
<div id="dashboard-view" class="space-y-6">

  <?php require __DIR__ . '/../../layout/banner.php'; ?>

  <!-- 1. KPI Summary Cards (6 Kartu Responsif) -->
  <section aria-label="Ringkasan Statistik Kehadiran"
    class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-4">
    <!-- Total Karyawan -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:shadow-md transition-all group">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-medium text-slate-500">Total Karyawan</span>
        <div
          class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center group-hover:scale-110 transition-transform">
          <i data-lucide="users" class="w-4 h-4"></i>
        </div>
      </div>
      <p class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">120</p>
      <p class="text-[11px] text-slate-500 mt-1">Karyawan aktif</p>
    </div>

    <!-- Hadir -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:shadow-md transition-all group">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-medium text-slate-500">Hadir</span>
        <div
          class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
          <i data-lucide="check-circle-2" class="w-4 h-4"></i>
        </div>
      </div>
      <p class="text-2xl sm:text-3xl font-bold text-blue-700 tracking-tight">104</p>
      <p class="text-[11px] text-emerald-600 font-medium mt-1">86.7% kehadiran</p>
    </div>

    <!-- Terlambat -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:shadow-md transition-all group">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-medium text-slate-500">Terlambat</span>
        <div
          class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-110 transition-transform">
          <i data-lucide="clock" class="w-4 h-4"></i>
        </div>
      </div>
      <p class="text-2xl sm:text-3xl font-bold text-amber-600 tracking-tight">6</p>
      <p class="text-[11px] text-slate-500 mt-1">Melewati jam shift</p>
    </div>

    <!-- Izin / Sakit -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:shadow-md transition-all group">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-medium text-slate-500">Izin / Sakit</span>
        <div
          class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform">
          <i data-lucide="file-heart" class="w-4 h-4"></i>
        </div>
      </div>
      <p class="text-2xl sm:text-3xl font-bold text-indigo-600 tracking-tight">4</p>
      <p class="text-[11px] text-slate-500 mt-1">Dengan keterangan</p>
    </div>

    <!-- Cuti -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:shadow-md transition-all group">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-medium text-slate-500">Cuti</span>
        <div
          class="w-8 h-8 rounded-lg bg-cyan-50 text-cyan-600 flex items-center justify-center group-hover:scale-110 transition-transform">
          <i data-lucide="calendar-off" class="w-4 h-4"></i>
        </div>
      </div>
      <p class="text-2xl sm:text-3xl font-bold text-cyan-600 tracking-tight">6</p>
      <p class="text-[11px] text-slate-500 mt-1">Cuti disetujui</p>
    </div>
  </section>
</div>
