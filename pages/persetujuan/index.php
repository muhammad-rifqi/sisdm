<?php
// Akses langsung tanpa login tidak diizinkan
require_once __DIR__ . '/../../config/auth.php';
require_page_auth();

$activeSlug = 'persetujuan';
$pageTitle  = 'Persetujuan / Approval';
$breadcrumbs = ['Home', 'Approval', 'Persetujuan / Approval'];
$pageScript = 'widgets.js';
$notifCount = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';

$icon = 'circle-check-big';
$description = 'Tinjau dan proses persetujuan pengajuan cuti, reimbursement, dan izin sakit.';
?>
<div class="space-y-6">
  <?php
  $bannerSection = 'Pengajuan & Approval';
  $bannerTitle   = 'Persetujuan / Approval';
  $bannerDesc    = 'Tinjau dan proses antrean pengajuan cuti, koreksi absensi, izin sakit, dan reimbursement karyawan.';
  $bannerIcon    = $icon;
  $bannerButtons = [
      ['label' => 'Tinjau Antrean', 'icon' => 'inbox', 'href' => '#approval-card', 'primary' => true],
  ];
  require __DIR__ . '/../../layout/banner.php';
  ?>

  <!-- Daftar Menunggu Approval -->
  <section id="approval-card" class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900">Menunggu Approval</h3>
        <p class="text-xs text-slate-500 mt-0.5">Tinjau pengajuan karyawan terbaru.</p>
      </div>
      <span id="panel-approval-badge"
        class="px-2.5 py-1 text-xs font-bold rounded-full bg-orange-100 text-orange-700">3 Antrean</span>
    </div>

    <!-- Approval List Container -->
    <div id="approval-list" class="space-y-3">
      <!-- Item 1 -->
      <div id="approval-item-1"
        class="approval-card p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-blue-200 transition-all">
        <div class="flex items-start gap-3">
          <div
            class="w-10 h-10 rounded-xl bg-cyan-100 text-cyan-700 flex items-center justify-center shrink-0">
            <i data-lucide="calendar-off" class="w-5 h-5"></i>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between gap-2">
              <span class="text-[11px] font-semibold uppercase tracking-wide text-cyan-700">Pengajuan
                Cuti</span>
              <span class="text-[11px] text-slate-400">24 Des 2026</span>
            </div>
            <p class="text-sm font-bold text-slate-900 mt-0.5 truncate">dr. Rina Wijaya</p>
            <p class="text-xs text-slate-600">Cuti Tahunan &bull; 2 hari (28–29 Des)</p>
            <div class="flex items-center gap-2 mt-3">
              <button onclick="handleApproval('approval-item-1', 'dr. Rina Wijaya', 'disetujui')"
                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition-colors">
                <i data-lucide="check" class="w-3.5 h-3.5"></i> Setujui
              </button>
              <button onclick="handleApproval('approval-item-1', 'dr. Rina Wijaya', 'ditolak')"
                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-colors">
                <i data-lucide="x" class="w-3.5 h-3.5"></i> Tolak
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Item 2 -->
      <div id="approval-item-2"
        class="approval-card p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-blue-200 transition-all">
        <div class="flex items-start gap-3">
          <div
            class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
            <i data-lucide="clock-alert" class="w-5 h-5"></i>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between gap-2">
              <span class="text-[11px] font-semibold uppercase tracking-wide text-amber-700">Koreksi
                Absensi</span>
              <span class="text-[11px] text-slate-400">24 Des 2026</span>
            </div>
            <p class="text-sm font-bold text-slate-900 mt-0.5 truncate">Budi Santoso</p>
            <p class="text-xs text-slate-600">Lupa Absen Pulang &bull; Shift Pagi</p>
            <div class="flex items-center gap-2 mt-3">
              <button onclick="handleApproval('approval-item-2', 'Budi Santoso', 'disetujui')"
                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition-colors">
                <i data-lucide="check" class="w-3.5 h-3.5"></i> Setujui
              </button>
              <button onclick="handleApproval('approval-item-2', 'Budi Santoso', 'ditolak')"
                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-colors">
                <i data-lucide="x" class="w-3.5 h-3.5"></i> Tolak
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Item 3 -->
      <div id="approval-item-3"
        class="approval-card p-3.5 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-blue-200 transition-all">
        <div class="flex items-start gap-3">
          <div
            class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
            <i data-lucide="receipt" class="w-5 h-5"></i>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between gap-2">
              <span class="text-[11px] font-semibold uppercase tracking-wide text-indigo-700">Izin Sakit &
                Reimb.</span>
              <span class="text-[11px] text-slate-400">23 Des 2026</span>
            </div>
            <p class="text-sm font-bold text-slate-900 mt-0.5 truncate">Siti Aminah</p>
            <p class="text-xs text-slate-600">Klaim Obat & Surat Dokter &bull; Rp 245.000</p>
            <div class="flex items-center gap-2 mt-3">
              <button onclick="handleApproval('approval-item-3', 'Siti Aminah', 'disetujui')"
                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition-colors">
                <i data-lucide="check" class="w-3.5 h-3.5"></i> Setujui
              </button>
              <button onclick="handleApproval('approval-item-3', 'Siti Aminah', 'ditolak')"
                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-colors">
                <i data-lucide="x" class="w-3.5 h-3.5"></i> Tolak
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State (Shown when all 3 items processed) -->
    <div id="approval-empty" class="hidden py-10 text-center">
      <div
        class="w-14 h-14 mx-auto rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
        <i data-lucide="check-check" class="w-7 h-7"></i>
      </div>
      <p class="text-sm font-bold text-slate-800">Semua pengajuan selesai!</p>
      <p class="text-xs text-slate-500 mt-1">Tidak ada antrean persetujuan yang menunggu saat ini.</p>
      <button onclick="resetApprovals()" class="mt-4 text-xs font-semibold text-blue-600 hover:underline">
        Muat ulang simulasi data
      </button>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/../../layout/footer.php'; ?>
