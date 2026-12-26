<?php
// pages/data-karyawan/edit.php - Form edit karyawan (GET detail + PUT /api/karyawan.php)
require_once __DIR__ . '/../../config/auth.php';
require_page_auth(); // akses langsung tanpa login tidak diizinkan

$employeeId = (int)($_GET['id'] ?? 0);
$activeSlug  = 'data-karyawan';
$pageTitle   = 'Edit Karyawan';
$breadcrumbs = ['Home', 'Menu Utama', 'Data Karyawan', 'Edit Karyawan'];
$pageScript  = '';
$notifCount  = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';
?>

<div class="space-y-6">
  <?php
  $bannerSection = 'Menu Utama';
  $bannerTitle   = 'Edit Karyawan';
  $bannerDesc    = 'Perbarui data karyawan. Data dimuat dan disimpan melalui API /api/karyawan.php (GET detail & PUT).';
  $bannerIcon    = 'pencil';
  $bannerImage   = 'karyawan.jpeg';
  $bannerButtons = [
      ['label' => 'Lihat Detail', 'icon' => 'eye', 'href' => $baseUrl . '/pages/data-karyawan/detail.php?id=' . $employeeId],
      ['label' => 'Kembali ke Daftar', 'icon' => 'arrow-left', 'href' => $baseUrl . '/pages/data-karyawan/index.php'],
  ];
  $bannerBadge = 'API: GET & PUT /api/karyawan.php';
  require __DIR__ . '/../../layout/banner.php';
  ?>

  <section class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-sm">
    <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
      <div>
        <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
          <i data-lucide="clipboard-pen-line" class="w-5 h-5 text-blue-600"></i>
          Form Edit Karyawan
        </h3>
        <p class="text-xs text-slate-500 mt-0.5">Field bertanda <span class="text-rose-600 font-semibold">*</span> wajib diisi.</p>
      </div>
      <span id="loading-badge" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Memuat data...
      </span>
    </div>

    <div id="form-error" class="hidden mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"></div>

    <form id="form-edit" novalidate class="hidden">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div>
          <label for="nip" class="block text-xs font-semibold text-slate-700 mb-1.5">NIP</label>
          <input type="text" id="nip" name="nip"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama <span class="text-rose-600">*</span></label>
          <input type="text" id="nama" name="nama" required
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email <span class="text-rose-600">*</span></label>
          <input type="email" id="email" name="email" required
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="telepon" class="block text-xs font-semibold text-slate-700 mb-1.5">Telepon</label>
          <input type="text" id="telepon" name="telepon"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="jenis_kelamin" class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Kelamin</label>
          <select id="jenis_kelamin" name="jenis_kelamin"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
        </div>
        <div>
          <label for="tempat_lahir" class="block text-xs font-semibold text-slate-700 mb-1.5">Tempat Lahir</label>
          <input type="text" id="tempat_lahir" name="tempat_lahir"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="tanggal_lahir" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Lahir</label>
          <input type="date" id="tanggal_lahir" name="tanggal_lahir"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="perusahaan" class="block text-xs font-semibold text-slate-700 mb-1.5">Perusahaan</label>
          <input type="text" id="perusahaan" name="perusahaan"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="departemen" class="block text-xs font-semibold text-slate-700 mb-1.5">Departemen</label>
          <input type="text" id="departemen" name="departemen"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="jabatan" class="block text-xs font-semibold text-slate-700 mb-1.5">Jabatan</label>
          <input type="text" id="jabatan" name="jabatan"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="kota" class="block text-xs font-semibold text-slate-700 mb-1.5">Kota</label>
          <input type="text" id="kota" name="kota"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="tanggal_masuk" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Masuk</label>
          <input type="date" id="tanggal_masuk" name="tanggal_masuk"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="status" class="block text-xs font-semibold text-slate-700 mb-1.5">Status Kepegawaian</label>
          <select id="status" name="status"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm bg-white outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
            <option value="Aktif">Aktif</option>
            <option value="Kontrak">Kontrak</option>
            <option value="Probation">Probation</option>
            <option value="Nonaktif">Nonaktif</option>
          </select>
        </div>
        <div class="sm:col-span-2 lg:col-span-3">
          <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat</label>
          <textarea id="alamat" name="alamat" rows="3"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></textarea>
        </div>
      </div>

      <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-end gap-2.5">
        <a href="<?php echo h($baseUrl); ?>/pages/data-karyawan/detail.php?id=<?php echo $employeeId; ?>"
          class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
          <i data-lucide="x" class="w-4 h-4"></i> Batal
        </a>
        <button type="submit" id="btn-submit"
          class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white btn-primary-gradient shadow-md hover:shadow-lg transition-all disabled:opacity-60">
          <i data-lucide="save" class="w-4 h-4"></i> <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </section>
</div>

<?php
$employeeIdJson = json_encode($employeeId);
$extraScripts = <<<HTML
  <script>
    (function () {
      const baseUrl = (window.HRIS && window.HRIS.baseUrl) ? window.HRIS.baseUrl : '';
      const apiUrl = baseUrl + '/api/karyawan.php';
      const employeeId = {$employeeIdJson};
      const form = document.getElementById('form-edit');
      const errBox = document.getElementById('form-error');
      const loadingBadge = document.getElementById('loading-badge');
      const btn = document.getElementById('btn-submit');
      const fields = ['nip', 'nama', 'email', 'telepon', 'jenis_kelamin', 'tempat_lahir',
        'tanggal_lahir', 'perusahaan', 'departemen', 'jabatan', 'kota', 'tanggal_masuk', 'status', 'alamat'];

      function showError(msg) {
        errBox.textContent = msg;
        errBox.classList.remove('hidden');
      }

      async function apiRequest(method, payload) {
        const opts = {
          method: method,
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }
        };
        if (method !== 'GET') opts.body = JSON.stringify(payload || {});
        const req = window.HRIS.auth
          ? window.HRIS.auth.authFetch(apiUrl + (method === 'GET' ? '?id=' + encodeURIComponent(employeeId) : ''), opts)
          : fetch(apiUrl + (method === 'GET' ? '?id=' + encodeURIComponent(employeeId) : ''),
              Object.assign({}, opts, { credentials: 'same-origin' }));
        const response = await req;
        let result = {};
        try { result = await response.json(); } catch (e) {}
        if (response.status === 401) {
          window.location.replace(baseUrl + '/index.php?auth=required');
          throw new Error('Sesi berakhir.');
        }
        if (!response.ok || !result.ok) throw new Error(result.message || 'Permintaan API gagal.');
        return result;
      }

      async function loadData() {
        if (employeeId <= 0) {
          loadingBadge.classList.add('hidden');
          showError('ID karyawan tidak valid.');
          return;
        }
        try {
          const result = await apiRequest('GET');
          const data = result.data || {};
          fields.forEach(function (f) {
            const el = form.elements.namedItem(f);
            if (el) el.value = data[f] == null ? '' : data[f];
          });
          form.classList.remove('hidden');
          loadingBadge.classList.add('hidden');
          if (window.lucide) lucide.createIcons();
        } catch (err) {
          loadingBadge.classList.add('hidden');
          showError(err.message);
        }
      }

      form.addEventListener('submit', async function (e) {
        e.preventDefault();
        errBox.classList.add('hidden');
        const payload = { id: employeeId };
        fields.forEach(function (f) {
          const el = form.elements.namedItem(f);
          if (el) payload[f] = el.value.trim();
        });
        if (!payload.nama || !payload.email) {
          showError('Nama dan email wajib diisi.');
          return;
        }
        btn.disabled = true;
        btn.querySelector('span').textContent = 'Menyimpan...';
        try {
          const result = await apiRequest('PUT', payload);
          window.showToast && showToast(result.message || 'Data karyawan diperbarui.', 'success');
          window.location.href = baseUrl + '/pages/data-karyawan/detail.php?id=' + encodeURIComponent(employeeId);
        } catch (err) {
          showError(err.message);
        } finally {
          btn.disabled = false;
          btn.querySelector('span').textContent = 'Simpan Perubahan';
        }
      });

      loadData();
    })();
  </script>
HTML;

require_once __DIR__ . '/../../layout/footer.php';
