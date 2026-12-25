// Shared HRIS scripts (nav, profile dropdown, toast, helpers)
window.HRIS = window.HRIS || {};

// Toast Notification
window.showToast = function (message, type = 'info') {
  const container = document.getElementById('toast-container');
  if (!container) return;
  const toast = document.createElement('div');

  const colors = {
    success: 'bg-emerald-600 text-white',
    error: 'bg-rose-600 text-white',
    info: 'bg-navy-900 text-white'
  };
  const icons = {
    success: 'check-circle-2',
    error: 'x-circle',
    info: 'info'
  };

  toast.className = `toast-enter pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-lg text-sm font-medium ${colors[type] || colors.info}`;
  toast.innerHTML = `
    <i data-lucide="${icons[type] || icons.info}" class="w-4 h-4 shrink-0"></i>
    <span>${message}</span>
  `;
  container.appendChild(toast);
  if (window.lucide) lucide.createIcons();

  setTimeout(() => {
    toast.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(20px)';
    setTimeout(() => toast.remove(), 300);
  }, 3200);
};

// Sidebar toggle (mobile)
window.toggleSidebar = function (show) {
  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('sidebar-backdrop');
  if (!sidebar || !backdrop) return;
  if (show) {
    sidebar.classList.remove('-translate-x-full');
    backdrop.classList.remove('hidden');
  } else {
    sidebar.classList.add('-translate-x-full');
    backdrop.classList.add('hidden');
  }
};

// Dropdown profil admin (header)
window.toggleProfileMenu = function (event) {
  event.stopPropagation();
  const menu = document.getElementById('profile-menu');
  const btn = document.getElementById('profile-menu-btn');
  const caret = document.getElementById('profile-menu-caret');
  if (!menu || !btn) return;

  const willOpen = menu.classList.contains('hidden');
  menu.classList.toggle('hidden');
  btn.setAttribute('aria-expanded', String(willOpen));
  if (caret) caret.style.transform = willOpen ? 'rotate(180deg)' : '';
};

window.closeProfileMenu = function () {
  const menu = document.getElementById('profile-menu');
  const btn = document.getElementById('profile-menu-btn');
  const caret = document.getElementById('profile-menu-caret');
  if (!menu || menu.classList.contains('hidden')) return;
  menu.classList.add('hidden');
  if (btn) btn.setAttribute('aria-expanded', 'false');
  if (caret) caret.style.transform = '';
};

window.handleLogout = function () {
  window.closeProfileMenu();
  window.showToast('Anda berhasil logout. Mengalihkan ke halaman login...', 'info');
  setTimeout(() => {
    window.location.href = (window.HRIS.baseUrl || '') + '/index.php';
  }, 700);
};

// Global listeners
document.addEventListener('click', (e) => {
  const wrap = document.getElementById('profile-menu-wrap');
  if (wrap && !wrap.contains(e.target)) window.closeProfileMenu();
});
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') window.closeProfileMenu();
});

document.addEventListener('DOMContentLoaded', () => {
  if (window.lucide) lucide.createIcons();
});
