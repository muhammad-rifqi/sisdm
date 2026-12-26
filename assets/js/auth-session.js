// assets/js/auth-session.js - Monitor sesi mirip JWT & popup saat habis
(function () {
  const HRIS = (window.HRIS = window.HRIS || {});
  const baseUrl = HRIS.baseUrl || '/sisdm';
  const TTL = Number(HRIS.tokenTtl || 1800);
  const GRACE = Number(HRIS.refreshGrace || 86400);

  function getCookie(name) {
    const match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
    return match ? decodeURIComponent(match[1]) : null;
  }

  function readToken() {
    return localStorage.getItem('hris_token') || getCookie('hris_token') || '';
  }

  function decodePayload(token) {
    try {
      const part = token.split('.')[1];
      if (!part) return null;
      const pad = part.length % 4 ? '='.repeat(4 - (part.length % 4)) : '';
      return JSON.parse(atob(part.replace(/-/g, '+').replace(/_/g, '/') + pad));
    } catch (e) {
      return null;
    }
  }

  function authFetch(url, options = {}) {
    const token = readToken();
    const headers = Object.assign({}, options.headers || {});
    if (token && !headers.Authorization && !headers.authorization) {
      headers.Authorization = 'Bearer ' + token;
    }
    if (options.body && !(options.body instanceof FormData) && !headers['Content-Type']) {
      headers['Content-Type'] = 'application/json';
    }
    return fetch(url, Object.assign({}, options, { headers, credentials: 'same-origin' }));
  }

  function clearStorage(storage) {
    try {
      Object.keys(storage).forEach(function (key) {
        if (key.indexOf('hris_') === 0) storage.removeItem(key);
      });
    } catch (e) {
      // abaikan jika storage tidak tersedia
    }
  }

  function clearClientSession() {
    clearStorage(window.localStorage);
    clearStorage(window.sessionStorage);
    // Hapus cookie auth di path root & path aplikasi (cookie httponly dihapus server)
    const secure = window.location.protocol === 'https:' ? '; secure' : '';
    ['/', '/sisdm'].forEach(function (path) {
      document.cookie = 'hris_token=; expires=Thu, 01 Jan 1970 00:00:00 GMT; max-age=0; path=' + path + '; samesite=Lax' + secure;
      document.cookie = 'hris_session=; expires=Thu, 01 Jan 1970 00:00:00 GMT; max-age=0; path=' + path + '; samesite=Lax' + secure;
    });
  }

  async function logout(redirect = true) {
    closeSessionModal();
    const token = readToken();
    try {
      await fetch(baseUrl + '/api/auth/logout.php', {
        method: 'POST',
        headers: token ? { Authorization: 'Bearer ' + token } : {},
        credentials: 'same-origin',
        cache: 'no-store'
      });
    } catch (e) {
      // tetap lanjut logout lokal
    } finally {
      clearClientSession();
    }
    if (redirect) {
      // replace agar tombol Back tidak kembali ke halaman terproteksi
      window.location.replace(baseUrl + '/index.php?auth=logout');
    }
  }

  let modal = null;
  let busy = false;

  function buildModal() {
    if (modal) return modal;
    modal = document.createElement('div');
    modal.id = 'session-modal';
    modal.className = 'fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-4';
    modal.innerHTML = `
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 sm:p-7 border border-slate-200">
        <div class="flex items-start gap-4">
          <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          </div>
          <div class="min-w-0">
            <h3 class="text-lg font-bold text-slate-900">Sesi Anda Telah Berakhir</h3>
            <p id="session-modal-message" class="text-sm text-slate-600 mt-1 leading-relaxed">
              Demi keamanan, sesi login Anda sudah habis. Silakan lanjutkan sesi atau keluar.
            </p>
          </div>
        </div>
        <div class="mt-6 flex flex-col sm:flex-row gap-2.5 sm:justify-end">
          <button type="button" id="session-logout-btn"
            class="px-4 py-2.5 rounded-xl text-sm font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition-colors">
            Logout
          </button>
          <button type="button" id="session-continue-btn"
            class="px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
            Lanjutkan Sesi
          </button>
        </div>
      </div>
    `;
    document.body.appendChild(modal);

    modal.querySelector('#session-continue-btn').addEventListener('click', continueSession);
    modal.querySelector('#session-logout-btn').addEventListener('click', function () {
      logout(true);
    });
    return modal;
  }

  function openSessionModal(message, canContinue) {
    const el = buildModal();
    el.classList.remove('hidden');
    el.classList.add('flex');
    const msg = el.querySelector('#session-modal-message');
    const btn = el.querySelector('#session-continue-btn');
    if (message) msg.textContent = message;
    btn.disabled = !canContinue || busy;
    btn.textContent = busy ? 'Memproses...' : 'Lanjutkan Sesi';
  }

  function closeSessionModal() {
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  async function continueSession() {
    if (busy) return;
    busy = true;
    const btn = document.getElementById('session-continue-btn');
    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Memproses...';
    }
    try {
      const response = await authFetch(baseUrl + '/api/auth/refresh.php', { method: 'POST' });
      const result = await response.json();
      if (response.ok && result.ok) {
        localStorage.setItem('hris_token', result.data.token);
        localStorage.setItem('hris_user', JSON.stringify(result.data.user));
        localStorage.setItem('hris_expires_at', String(result.data.expires_at));
        closeSessionModal();
        if (window.showToast) window.showToast('Sesi berhasil dilanjutkan.', 'success');
        // Perbarui info halaman tanpa hard reload yang mengganggu
        if (window.HRIS.onSessionContinued) window.HRIS.onSessionContinued(result.data);
      } else {
        openSessionModal(
          result.message || 'Sesi sudah terlalu lama berakhir. Silakan logout dan login kembali.',
          false
        );
      }
    } catch (e) {
      openSessionModal('Tidak dapat terhubung ke server. Silakan coba lagi atau logout.', true);
    } finally {
      busy = false;
      const btn2 = document.getElementById('session-continue-btn');
      if (btn2 && modal && !modal.classList.contains('hidden')) {
        btn2.disabled = false;
        btn2.textContent = 'Lanjutkan Sesi';
      }
    }
  }

  function checkSession() {
    const token = readToken();
    if (!token) {
      if (window.HRIS.authError) {
        openSessionModal('Silakan login terlebih dahulu untuk mengakses halaman ini.', false);
      }
      return;
    }
    const payload = decodePayload(token);
    if (!payload || !payload.exp) {
      openSessionModal('Token sesi tidak valid. Silakan logout dan login kembali.', false);
      return;
    }
    const now = Math.floor(Date.now() / 1000);
    const expiredAt = Number(payload.exp);
    const withinGrace = now <= expiredAt + GRACE;

    if (now >= expiredAt) {
      openSessionModal(
        withinGrace
          ? 'Sesi Anda habis. Anda masih bisa melanjutkan sesi tanpa login ulang, atau logout.'
          : 'Sesi Anda sudah habis melewati batas perpanjangan. Silakan logout dan login kembali.',
        withinGrace
      );
    }
  }

  // Cek periodik agar popup muncul tepat saat token habis tanpa reload
  setInterval(checkSession, 5000);
  document.addEventListener('DOMContentLoaded', checkSession);
  // Jika halaman dipulihkan dari bfcache (tombol Back), paksa ke login
  window.addEventListener('pageshow', function (e) {
    if (e.persisted) window.location.replace(baseUrl + '/index.php?auth=required');
  });

  // Handle logout: cabut sesi di server + hapus semua cookie & storage browser
  window.handleLogout = function () {
    window.closeProfileMenu && window.closeProfileMenu();
    if (window.showToast) window.showToast('Anda berhasil logout. Mengalihkan ke halaman login...', 'info');
    logout(true);
  };

  HRIS.onSessionContinued = function (data) {
    if (!data || !data.user) return;
    const name = data.user.name || 'Admin HR';
    const initials = (name.trim().charAt(0) + (name.trim().split(' ').pop() || '').charAt(0)).toUpperCase();
    const wrap = document.getElementById('profile-menu-wrap');
    if (!wrap) return;
    const avatar = wrap.querySelector('.rounded-full');
    if (avatar) avatar.textContent = initials || 'AH';
    const nameEl = wrap.querySelector('#profile-menu-btn p');
    if (nameEl) nameEl.textContent = name;
    const emailEl = wrap.querySelector('#profile-menu p.text-xs');
    if (emailEl && data.user.email) emailEl.textContent = data.user.email;
  };

  HRIS.auth = { readToken, decodePayload, authFetch, logout, openSessionModal, closeSessionModal, checkSession };
})();
