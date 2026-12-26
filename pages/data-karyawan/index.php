<?php
// Akses langsung tanpa login tidak diizinkan
require_once __DIR__ . '/../../config/auth.php';
require_page_auth();

$activeSlug = 'data-karyawan';
$pageTitle  = 'Data Karyawan';
$breadcrumbs = ['Home', 'Menu Utama', 'Data Karyawan'];
$pageScript = '';
$notifCount = 3;

// DataTables (CDN) + Buttons for export
$extraHead = <<<'HTML'
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
  <style>
    /* Light integration with Tailwind card */
    table.dataTable.no-footer { border-bottom: 0; }
    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
      border: 1px solid #e2e8f0;
      border-radius: 0.5rem;
      padding: 0.35rem 0.6rem;
      background: #fff;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      border-radius: 0.5rem !important;
      border: 1px solid transparent !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: #1d4ed8 !important;
      color: #fff !important;
      border: 1px solid #1d4ed8 !important;
    }
    .dt-buttons .dt-button {
      border-radius: 0.65rem !important;
      border: 1px solid #cbd5e1 !important;
      background: #fff !important;
      color: #334155 !important;
      padding: 0.45rem 0.8rem !important;
      font-size: 0.75rem !important;
      font-weight: 600 !important;
      margin-right: 0.4rem !important;
    }
    .dt-buttons .dt-button:hover {
      background: #f8fafc !important;
      color: #1d4ed8 !important;
      border-color: #bfdbfe !important;
    }
  </style>
HTML;

require_once __DIR__ . '/../../layout/head.php';
require_once __DIR__ . '/../../layout/nav.php';
require_once __DIR__ . '/../../layout/header.php';
?>

<!-- Banner Data Karyawan -->
<div class="space-y-6">
<?php
$bannerSection = 'Menu Utama';
$bannerTitle   = 'Data Karyawan';
$bannerDesc    = 'Kelola data master karyawan, profil, status kepegawaian, dan informasi kontak dalam satu tampilan.';
$bannerIcon    = 'users';
$bannerImage   = 'karyawan.jpeg';
$bannerButtons = [
    [
        'label'   => 'Tambah Karyawan',
        'icon'    => 'user-plus',
        'primary' => true,
        'href'    => $baseUrl . '/pages/data-karyawan/tambah.php',
    ],
];
$bannerBadge = 'Berbasis API /api/karyawan.php';
require __DIR__ . '/../../layout/banner.php';
?>

  <!-- Tabel Data Karyawan -->
  <section class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
          <i data-lucide="table-2" class="w-5 h-5 text-blue-600"></i>
          Daftar Karyawan
        </h3>
        <p class="text-xs text-slate-500 mt-0.5">Data karyawan dari database ditampilkan dengan DataTables (server-side processing) dan fitur export.</p>
      </div>
      <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
          <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
          Server-side
        </span>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table id="employees-table" class="display stripe hover w-full text-sm" style="width:100%">
        <thead>
          <tr>
            <th>ID</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Perusahaan</th>
            <th>Departemen</th>
            <th>Jabatan</th>
            <th>Kota</th>
            <th>Tanggal Masuk</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
    </div>
  </section>
</div>

<?php
$extraScripts = <<<'HTML'
  <!-- jQuery + DataTables + Buttons (CDN) -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>
  <script>
    (function () {
      const baseUrl = (window.HRIS && window.HRIS.baseUrl) ? window.HRIS.baseUrl : '';
      const endpoint = baseUrl + '/pages/data-karyawan/data.php';

      function esc(v) {
        return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) {
          return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
      }

      function badgeStatus(status) {
        const s = (status || '').toLowerCase();
        let cls = 'bg-slate-100 text-slate-700 border-slate-200';
        if (s === 'aktif') cls = 'bg-emerald-50 text-emerald-700 border-emerald-200';
        else if (s === 'kontrak') cls = 'bg-amber-50 text-amber-700 border-amber-200';
        else if (s === 'probation') cls = 'bg-indigo-50 text-indigo-700 border-indigo-200';
        return '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold border ' + cls + '">' + esc(status) + '</span>';
      }

      const table = $('#employees-table').DataTable({
        processing: true,
        serverSide: true,
        stateSave: true, // simpan state pencarian, halaman, urutan & kolom saat reload
        ajax: {
          url: endpoint,
          type: 'GET'
        },
        columns: [
          { data: 'id', width: '60px' },
          { data: 'nip' },
          { data: 'nama' },
          { data: 'email' },
          { data: 'telepon' },
          { data: 'perusahaan' },
          { data: 'departemen' },
          { data: 'jabatan' },
          { data: 'kota' },
          { data: 'tanggal_masuk' },
          {
            data: 'status',
            render: function (data, type) {
              if (type === 'display') return badgeStatus(data);
              return data;
            }
          },
          {
            data: 'id',
            orderable: false,
            searchable: false,
            className: 'whitespace-nowrap',
            render: function (id, type) {
              if (type !== 'display') return '';
              const safeId = encodeURIComponent(id);
              return '<div class="flex items-center gap-1.5">' +
                '<a href="' + baseUrl + '/pages/data-karyawan/detail.php?id=' + safeId + '" ' +
                'class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-[11px] font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-100" title="Lihat Detail">' +
                '<i data-lucide="eye" class="w-3.5 h-3.5"></i> Detail</a>' +
                '<a href="' + baseUrl + '/pages/data-karyawan/edit.php?id=' + safeId + '" ' +
                'class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-[11px] font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-100" title="Edit Karyawan">' +
                '<i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit</a>' +
                '</div>';
            }
          }
        ],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        order: [[0, 'asc']],
        dom: '<"flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-3"Bf>rt<"flex flex-col md:flex-row md:items-center md:justify-between gap-3 mt-3"lip>',
        buttons: [
          { extend: 'copyHtml5', text: 'Copy', exportOptions: { columns: ':visible' } },
          { extend: 'csvHtml5', text: 'CSV', title: 'data-karyawan', exportOptions: { columns: ':visible' } },
          { extend: 'excelHtml5', text: 'Excel', title: 'data-karyawan', exportOptions: { columns: ':visible' } },
          { extend: 'pdfHtml5', text: 'PDF', title: 'Data Karyawan', orientation: 'landscape', pageSize: 'A4', exportOptions: { columns: ':visible' } },
          { extend: 'print', text: 'Print', title: 'Data Karyawan', exportOptions: { columns: ':visible' } },
          { extend: 'colvis', text: 'Kolom' }
        ],
        language: {
          url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'
        }
      });

      // Re-render lucide icons after table draw (for any future icons)
      $('#employees-table').on('draw.dt', function () {
        if (window.lucide) lucide.createIcons();
      });
    })();
  </script>
HTML;

require_once __DIR__ . '/../../layout/footer.php';
