// Widget scripts untuk halaman modul (Import CSV, Rekap Kehadiran, Approval)
let pendingApprovals = 3;
let selectedCsvFileName = 'import_fingerprint_2026.csv';
let attendanceChartInstance = null;

const chartData = {
  weekly: {
    labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
    hadir: [108, 106, 105, 107, 104, 88, 42],
    terlambat: [4, 5, 6, 4, 6, 3, 1],
    izin: [8, 9, 9, 9, 10, 5, 2],
  },
  monthly: {
    labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
    hadir: [520, 535, 512, 504],
    terlambat: [22, 18, 25, 20],
    izin: [38, 32, 41, 35],
  }
};

function initChart(period = 'weekly') {
  const canvas = document.getElementById('attendanceChart');
  if (!canvas || typeof Chart === 'undefined') return;
  const ctx = canvas.getContext('2d');
  const data = chartData[period];

  if (attendanceChartInstance) {
    attendanceChartInstance.destroy();
  }

  attendanceChartInstance = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: data.labels,
      datasets: [
        { label: 'Hadir', data: data.hadir, backgroundColor: '#10b981', borderRadius: 6, borderSkipped: false, barPercentage: 0.65, categoryPercentage: 0.7 },
        { label: 'Terlambat', data: data.terlambat, backgroundColor: '#f59e0b', borderRadius: 6, borderSkipped: false, barPercentage: 0.65, categoryPercentage: 0.7 },
        { label: 'Izin', data: data.izin, backgroundColor: '#94a3b8', borderRadius: 6, borderSkipped: false, barPercentage: 0.65, categoryPercentage: 0.7 }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: 450 },
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#0f172a',
          padding: 10,
          titleFont: { size: 12, family: 'Inter' },
          bodyFont: { size: 12, family: 'Inter' },
          cornerRadius: 8
        }
      },
      scales: {
        x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 11, family: 'Inter' } }, border: { display: false } },
        y: { beginAtZero: true, grid: { color: '#e2e8f0', drawBorder: false }, ticks: { color: '#64748b', font: { size: 11, family: 'Inter' }, precision: 0 }, border: { display: false, dash: [4, 4] } }
      }
    }
  });
}

function switchChartPeriod(period) {
  const weeklyBtn = document.getElementById('btn-weekly');
  const monthlyBtn = document.getElementById('btn-monthly');
  if (weeklyBtn && monthlyBtn) {
    const activeCls = 'px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-blue-700 shadow-sm transition-all';
    const idleCls = 'px-3.5 py-1.5 rounded-lg text-xs font-medium text-slate-600 hover:text-slate-900 transition-all';
    weeklyBtn.className = period === 'weekly' ? activeCls : idleCls;
    monthlyBtn.className = period === 'monthly' ? activeCls : idleCls;
  }
  initChart(period);
}

function handleCsvSelected(event) {
  const file = event.target.files[0];
  if (!file) return;
  selectedCsvFileName = file.name;
  const filenameEl = document.getElementById('csv-filename');
  const metaEl = document.getElementById('csv-meta');
  const badge = document.getElementById('csv-status-badge');
  if (filenameEl) filenameEl.textContent = file.name;
  if (metaEl) metaEl.textContent = `Siap diimpor • ${(file.size / 1024).toFixed(1)} KB`;
  if (badge) {
    badge.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-100 text-amber-700';
    badge.innerHTML = '<i data-lucide="clock" class="w-3.5 h-3.5"></i> Menunggu proses';
  }
  if (window.lucide) lucide.createIcons();
  if (window.showToast) showToast(`File "${file.name}" dipilih. Klik "Import File CSV" untuk memproses.`, 'info');
}

function processCsvImport() {
  const badge = document.getElementById('csv-status-badge');
  if (!badge) return;
  badge.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-100 text-blue-700';
  badge.innerHTML = '<i data-lucide="loader-2" class="w-3.5 h-3.5 animate-spin"></i> Memproses...';
  if (window.lucide) lucide.createIcons();

  setTimeout(() => {
    const now = new Date();
    const jam = String(now.getHours()).padStart(2, '0');
    const menit = String(now.getMinutes()).padStart(2, '0');
    const metaEl = document.getElementById('csv-meta');
    if (metaEl) metaEl.textContent = `Diimpor hari ini, ${jam}:${menit} WIB • 120 baris data`;
    badge.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-100 text-emerald-700';
    badge.innerHTML = '<i data-lucide="check" class="w-3.5 h-3.5"></i> Sukses diimpor';
    if (window.lucide) lucide.createIcons();
    if (window.showToast) showToast(`Data absensi "${selectedCsvFileName}" berhasil diimpor (120 baris).`, 'success');
  }, 900);
}

function updateApprovalBadges() {
  const sidebarBadge = document.getElementById('sidebar-approval-badge');
  const panelBadge = document.getElementById('panel-approval-badge');
  const notifDot = document.getElementById('notif-dot');

  if (sidebarBadge) sidebarBadge.textContent = pendingApprovals;
  if (panelBadge) panelBadge.textContent = `${pendingApprovals} Antrean`;

  if (pendingApprovals === 0) {
    if (sidebarBadge) sidebarBadge.classList.add('hidden');
    if (notifDot) notifDot.classList.add('hidden');
    if (panelBadge) panelBadge.className = 'px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700';
    const list = document.getElementById('approval-list');
    const empty = document.getElementById('approval-empty');
    if (list) list.classList.add('hidden');
    if (empty) empty.classList.remove('hidden');
  } else {
    if (sidebarBadge) sidebarBadge.classList.remove('hidden');
    if (notifDot) notifDot.classList.remove('hidden');
    if (panelBadge) panelBadge.className = 'px-2.5 py-1 text-xs font-bold rounded-full bg-orange-100 text-orange-700';
  }
}

function handleApproval(itemId, employeeName, action) {
  const el = document.getElementById(itemId);
  if (!el) return;
  el.style.transition = 'all 0.3s ease';
  el.style.opacity = '0';
  el.style.transform = 'translateX(20px)';
  setTimeout(() => {
    el.classList.add('hidden');
    pendingApprovals = Math.max(0, pendingApprovals - 1);
    updateApprovalBadges();
    const type = action === 'disetujui' ? 'success' : 'error';
    if (window.showToast) showToast(`Pengajuan ${employeeName} berhasil ${action}.`, type);
  }, 280);
}

function resetApprovals() {
  pendingApprovals = 3;
  document.querySelectorAll('#approval-list > div[id^="approval-"]').forEach(item => {
    item.classList.remove('hidden');
    item.style.opacity = '1';
    item.style.transform = 'translateX(0)';
  });
  const empty = document.getElementById('approval-empty');
  const list = document.getElementById('approval-list');
  if (empty) empty.classList.add('hidden');
  if (list) list.classList.remove('hidden');
  updateApprovalBadges();
  if (window.showToast) showToast('Data simulasi persetujuan dimuat ulang.', 'info');
}

window.addEventListener('DOMContentLoaded', () => {
  if (document.getElementById('attendanceChart')) initChart('weekly');
  // Sinkronkan badge sidebar dengan sisa antrean bila halaman approval dibuka ulang
  const visibleApprovals = document.querySelectorAll('#approval-list > div[id^="approval-"]:not(.hidden)').length;
  if (document.getElementById('approval-list') && visibleApprovals < pendingApprovals) {
    pendingApprovals = visibleApprovals;
    updateApprovalBadges();
  }
});
