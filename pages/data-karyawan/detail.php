<?php
// pages/data-karyawan/detail.php - View detail karyawan (GET /api/karyawan.php?id=)
require_once __DIR__ . '/../../config/auth.php';
require_page_auth(); // akses langsung tanpa login tidak diizinkan

$employeeId = (int)($_GET['id'] ?? 0);
$activeSlug  = 'data-karyawan';
$pageTitle   = 'Detail Karyawan';
$breadcrumbs = ['Home', 'Menu Utama', 'Data Karyawan', 'Detail Karyawan'];
$pageScript  = '';
$notifCount  = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';
?>

<div class="space-y-6">
  <?php
  $bannerSection = 'Menu Utama';
  $bannerTitle   = 'Detail Karyawan';
  $bannerDesc    = 'Lihat profil lengkap karyawan. Data dimuat langsung dari API /api/karyawan.php (GET detail).';
  $bannerIcon    = 'id-card';
  $bannerImage   = 'karyawan.jpeg';
  $bannerButtons = [
      ['label' => 'Edit Karyawan', 'icon' => 'pencil', 'primary' => true, 'href' => $baseUrl . '/pages/data-karyawan/edit.php?id=' . $employeeId],
      ['label' => 'Kembali ke Daftar', 'icon' => 'arrow-left', 'href' => $baseUrl . '/pages/data-karyawan/index.php'],
  ];
  $bannerBadge = 'API: GET /api/karyawan.php?id=' . $employeeId;
  require __DIR__ . '/../../layout/banner.php';
  ?>

  <div id="detail-error" class="hidden rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"></div>
  <div id="detail-loading" class="bg-white rounded-xl border border-slate-200 p-8 text-center text-sm text-slate-500 shadow-sm">
    Memuat detail karyawan...
  </div>

  <div id="detail-content" class="hidden space-y-6">
    <!-- Profil Ringkas -->
    <section class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-sm">
      <div class="flex flex-col sm:flex-row sm:items-center gap-4">
        <div id="detail-avatar"
          class="w-16 h-16 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center text-2xl font-bold shrink-0"></div>
        <div class="min-w-0 flex-1">
          <div class="flex flex-wrap items-center gap-2.5">
            <h3 id="detail-nama" class="text-xl font-bold text-slate-900"></h3>
            <span id="detail-status"></span>
          </div>
          <p class="text-sm text-slate-500 mt-1 flex flex-wrap items-center gap-x-4 gap-y-1">
            <span class="inline-flex items-center gap-1.5"><i data-lucide="hash" class="w-3.5 h-3.5"></i> <span id="detail-nip"></span></span>
            <span class="inline-flex items-center gap-1.5"><i data-lucide="mail" class="w-3.5 h-3.5"></i> <span id="detail-email"></span></span>
          </p>
        </div>
        <div class="flex items-center gap-2">
          <a id="detail-edit-link" href="#"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-white btn-primary-gradient shadow-sm hover:shadow-md">
            <i data-lucide="pencil" class="w-4 h-4"></i> Edit Data
          </a>
        </div>
      </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <!-- Informasi Pribadi -->
      <section class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2 mb-4 pb-3 border-b border-slate-100">
          <i data-lucide="user" class="w-4 h-4 text-blue-600"></i> Informasi Pribadi
        </h4>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm" id="detail-pribadi"></dl>
      </section>

      <!-- Informasi Pekerjaan -->
      <section class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
        <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2 mb-4 pb-3 border-b border-slate-100">
          <i data-lucide="briefcase" class="w-4 h-4 text-blue-600"></i> Informasi Pekerjaan
        </h4>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm" id="detail-pekerjaan"></dl>
      </section>

      <!-- Kontak & Alamat -->
      <section class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm lg:col-span-2">
        <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2 mb-4 pb-3 border-b border-slate-100">
          <i data-lucide="map-pin" class="w-4 h-4 text-blue-600"></i> Kontak & Alamat
        </h4>
        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm" id="detail-kontak"></dl>
      </section>
    </div>

    <!-- Metadata -->
    <section class="bg-slate-50 rounded-xl border border-slate-200 px-5 py-3.5 text-xs text-slate-500 flex flex-wrap items-center justify-between gap-2">
      <span class="inline-flex items-center gap-1.5"><i data-lucide="clock" class="w-3.5 h-3.5"></i> Dibuat: <span id="detail-created"></span></span>
      <span class="inline-flex items-center gap-1.5"><i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Diperbarui: <span id="detail-updated"></span></span>
    </section>
  </div>
</div>

<?php
$employeeIdJson = json_encode($employeeId);
$extraScripts = <<<HTML
  <script>
    (function () {
      const baseUrl = (window.HRIS && window.HRIS.baseUrl) ? window.HRIS.baseUrl : '';
      const employeeId = {$employeeIdJson};
      const errBox = document.getElementById('detail-error');
      const loading = document.getElementById('detail-loading');
      const content = document.getElementById('detail-content');

      function esc(v) {
        return String(v == null || v === '' ? '–' : v).replace(/[&<>"']/g, function (c) {
          return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
      }

      function item(label, value) {
        return '<div><dt class="text-xs font-medium text-slate-500 mb-1">' + label + '</dt>' +
          '<dd class="text-sm font-semibold text-slate-800 break-words">' + esc(value) + '</dd></div>';
      }

      function badgeStatus(status) {
        const s = (status || '').toLowerCase();
        let cls = 'bg-slate-100 text-slate-700 border-slate-200';
        if (s === 'aktif') cls = 'bg-emerald-50 text-emerald-700 border-emerald-200';
        else if (s === 'kontrak') cls = 'bg-amber-50 text-amber-700 border-amber-200';
        else if (s === 'probation') cls = 'bg-indigo-50 text-indigo-700 border-indigo-200';
        return '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border ' +
          cls + '">' + esc(status) + '</span>';
      }

      function formatDate(v) {
        if (!v) return '–';
        return String(v).replace('T', ' ').slice(0, 19);
      }

      async function loadDetail() {
        if (employeeId <= 0) {
          loading.classList.add('hidden');
          errBox.textContent = 'ID karyawan tidak valid.';
          errBox.classList.remove('hidden');
          return;
        }
        const url = baseUrl + '/api/karyawan.php?id=' + encodeURIComponent(employeeId);
        try {
          const req = window.HRIS.auth
            ? window.HRIS.auth.authFetch(url, { method: 'GET', headers: { 'Accept': 'application/json' } })
            : fetch(url, { credentials: 'same-origin', headers: { 'Accept': 'application/json' } });
          const response = await req;
          let result = {};
          try { result = await response.json(); } catch (e) {}
          if (response.status === 401) {
            window.location.replace(baseUrl + '/index.php?auth=required');
            return;
          }
          if (!response.ok || !result.ok) throw new Error(result.message || 'Gagal memuat detail karyawan.');

          const d = result.data || {};
          document.getElementById('detail-avatar').textContent =
            ((d.nama || '?').trim().charAt(0) + ((d.nama || '').trim().split(' ').pop() || '').charAt(0)).toUpperCase();
          document.getElementById('detail-nama').textContent = d.nama || '–';
          document.getElementById('detail-status').innerHTML = badgeStatus(d.status);
          document.getElementById('detail-nip').textContent = d.nip || '–';
          document.getElementById('detail-email').textContent = d.email || '–';
          document.getElementById('detail-edit-link').href =
            baseUrl + '/pages/data-karyawan/edit.php?id=' + encodeURIComponent(d.id);

          document.getElementById('detail-pribadi').innerHTML =
            item('Jenis Kelamin', d.jenis_kelamin === 'P' ? 'Perempuan' : (d.jenis_kelamin === 'L' ? 'Laki-laki' : d.jenis_kelamin)) +
            item('Tempat Lahir', d.tempat_lahir) +
            item('Tanggal Lahir', d.tanggal_lahir) +
            item('Kota', d.kota);

          document.getElementById('detail-pekerjaan').innerHTML =
            item('Perusahaan', d.perusahaan) +
            item('Departemen', d.departemen) +
            item('Jabatan', d.jabatan) +
            item('Tanggal Masuk', d.tanggal_masuk);

          document.getElementById('detail-kontak').innerHTML =
            item('Telepon', d.telepon) +
            item('Email', d.email) +
            item('Alamat', d.alamat);

          document.getElementById('detail-created').textContent = formatDate(d.created_at);
          document.getElementById('detail-updated').textContent = formatDate(d.updated_at);

          loading.classList.add('hidden');
          content.classList.remove('hidden');
          if (window.lucide) lucide.createIcons();
        } catch (err) {
          loading.classList.add('hidden');
          errBox.textContent = err.message;
          errBox.classList.remove('hidden');
        }
      }

      loadDetail();
    })();
  </script>
HTML;

require_once __DIR__ . '/../../layout/footer.php';
