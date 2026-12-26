<?php
// pages/data-karyawan/tambah.php - Form tambah karyawan (POST /api/karyawan.php)
require_once __DIR__ . '/../../config/auth.php';
require_page_auth(); // akses langsung tanpa login tidak diizinkan

$activeSlug  = 'data-karyawan';
$pageTitle   = 'Tambah Karyawan';
$breadcrumbs = ['Home', 'Menu Utama', 'Data Karyawan', 'Tambah Karyawan'];
$pageScript  = '';
$notifCount  = 3;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';
?>

<div class="space-y-6">
  <?php
  $bannerSection = 'Menu Utama';
  $bannerTitle   = 'Tambah Karyawan';
  $bannerDesc    = 'Isi data karyawan baru. Data akan disimpan melalui API /api/karyawan.php (POST).';
  $bannerIcon    = 'user-plus';
  $bannerImage   = 'karyawan.jpeg';
  $bannerButtons = [
      ['label' => 'Kembali ke Daftar', 'icon' => 'arrow-left', 'href' => $baseUrl . '/pages/data-karyawan/index.php'],
  ];
  $bannerBadge = 'API: POST /api/karyawan.php';
  require __DIR__ . '/../../layout/banner.php';
  ?>

  <section class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-sm">
    <div class="mb-5">
      <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
        <i data-lucide="clipboard-list" class="w-5 h-5 text-blue-600"></i>
        Form Data Karyawan
      </h3>
      <p class="text-xs text-slate-500 mt-0.5">Field bertanda <span class="text-rose-600 font-semibold">*</span> wajib diisi. NIP akan dibuat otomatis jika dikosongkan.</p>
    </div>

    <div id="form-error" class="hidden mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700"></div>

    <form id="form-tambah" novalidate>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div>
          <label for="nip" class="block text-xs font-semibold text-slate-700 mb-1.5">NIP</label>
          <input type="text" id="nip" name="nip" placeholder="Otomatis bila kosong"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama <span class="text-rose-600">*</span></label>
          <input type="text" id="nama" name="nama" required placeholder="Nama lengkap karyawan"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email <span class="text-rose-600">*</span></label>
          <input type="email" id="email" name="email" required placeholder="nama@dayamedika.com"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="telepon" class="block text-xs font-semibold text-slate-700 mb-1.5">Telepon</label>
          <input type="text" id="telepon" name="telepon" placeholder="0812-xxxx-xxxx"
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
          <input type="text" id="tempat_lahir" name="tempat_lahir" placeholder="Kota kelahiran"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="tanggal_lahir" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Lahir</label>
          <input type="date" id="tanggal_lahir" name="tanggal_lahir"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="perusahaan" class="block text-xs font-semibold text-slate-700 mb-1.5">Perusahaan</label>
          <input type="text" id="perusahaan" name="perusahaan" value="Daya Medika"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="departemen" class="block text-xs font-semibold text-slate-700 mb-1.5">Departemen</label>
          <input type="text" id="departemen" name="departemen" placeholder="Contoh: HRD, Klinik"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="jabatan" class="block text-xs font-semibold text-slate-700 mb-1.5">Jabatan</label>
          <input type="text" id="jabatan" name="jabatan" placeholder="Contoh: Staf Administrasi"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
        </div>
        <div>
          <label for="kota" class="block text-xs font-semibold text-slate-700 mb-1.5">Kota</label>
          <input type="text" id="kota" name="kota" placeholder="Contoh: Manado"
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
          <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap"
            class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></textarea>
        </div>
      </div>

      <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-end gap-2.5">
        <a href="<?php echo h($baseUrl); ?>/pages/data-karyawan/index.php"
          class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
          <i data-lucide="x" class="w-4 h-4"></i> Batal
        </a>
        <button type="submit" id="btn-submit"
          class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white btn-primary-gradient shadow-md hover:shadow-lg transition-all disabled:opacity-60">
          <i data-lucide="save" class="w-4 h-4"></i> <span>Simpan Karyawan</span>
        </button>
      </div>
    </form>
  </section>
</div>

<?php
$extraScripts = <<<'HTML'
  <script>
    (function () {
      const baseUrl = (window.HRIS && window.HRIS.baseUrl) ? window.HRIS.baseUrl : '';
      const apiUrl = baseUrl + '/api/karyawan.php';
      const form = document.getElementById('form-tambah');
      const errBox = document.getElementById('form-error');
      const btn = document.getElementById('btn-submit');
      const fields = ['nip', 'nama', 'email', 'telepon', 'jenis_kelamin', 'tempat_lahir',
        'tanggal_lahir', 'perusahaan', 'departemen', 'jabatan', 'kota', 'tanggal_masuk', 'status', 'alamat'];

      function showError(msg) {
        errBox.textContent = msg;
        errBox.classList.remove('hidden');
      }

      async function apiPost(payload) {
        const res = window.HRIS.auth
          ? window.HRIS.auth.authFetch(apiUrl, {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
              body: JSON.stringify(payload)
            })
          : fetch(apiUrl, {
              method: 'POST',
              credentials: 'same-origin',
              headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
              body: JSON.stringify(payload)
            });
        const response = await res;
        let result = {};
        try { result = await response.json(); } catch (e) {}
        if (response.status === 401) {
          window.location.replace(baseUrl + '/index.php?auth=required');
          throw new Error('Sesi berakhir.');
        }
        if (!response.ok || !result.ok) throw new Error(result.message || 'Gagal menyimpan data karyawan.');
        return result;
      }

      form.addEventListener('submit', async function (e) {
        e.preventDefault();
        errBox.classList.add('hidden');
        const payload = {};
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
          const result = await apiPost(payload);
          window.showToast && showToast(result.message || 'Karyawan berhasil ditambah.', 'success');
          window.location.href = baseUrl + '/pages/data-karyawan/detail.php?id=' + encodeURIComponent(result.data.id);
        } catch (err) {
          showError(err.message);
        } finally {
          btn.disabled = false;
          btn.querySelector('span').textContent = 'Simpan Karyawan';
        }
      });
    })();
  </script>
HTML;

require_once __DIR__ . '/../../layout/footer.php';
