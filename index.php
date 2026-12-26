<?php
// index.php - Halaman Login HRIS (PHP Native, login via API)
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
$baseUrl = '/sisdm';
$error = '';
$authNotice = ($_GET['auth'] ?? '') === 'logout'
    ? 'Anda telah logout. Sesi dan cookie aplikasi telah dihapus.'
    : (($_GET['auth'] ?? '') === 'required'
        ? 'Silakan login terlebih dahulu untuk mengakses aplikasi.'
        : '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi HRIS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { height: 100vh; width: 100vw; display: flex; overflow: hidden; background-color: #ffffff; }
        .brand-container { width: 65%; position: relative; background: linear-gradient(160deg, #06152d 0%, #0a2550 40%, #103a75 100%); overflow: hidden; display: flex; flex-direction: column; padding: 48px 56px; color: #ffffff; }
        .brand-container::before { content: ""; position: absolute; inset: 0; background-image: url('<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8"); ?>/assets/images/bg.jpeg'); background-size: cover; background-position: center; opacity: 0.40; z-index: 1; mix-blend-mode: luminosity; }
        .brand-container::after { content: ""; position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(8, 25, 55, 0.2) 0%, rgba(8, 25, 55, 0.5) 50%, rgba(8, 25, 55, 0.85) 100%); z-index: 2; }
        .brand-top { position: relative; z-index: 3; }
        .brand-top-left { display: flex; align-items: center; gap: 12px; }
        .logo-placeholder { width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, #3b8fd9 0%, #1a5fa8 100%); display: flex; justify-content: center; align-items: center; flex-shrink: 0; font-size: 18px; font-weight: 700; color: #fff; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25); border: 2px solid rgba(255, 255, 255, 0.2); }
        .brand-name h2 { font-size: 20px; font-weight: 700; letter-spacing: 1.5px; color: #ffffff; line-height: 1.2; text-transform: uppercase; }
        .brand-name h2 span { color: #7ec8f2; font-weight: 400; }
        .brand-name p { font-size: 11px; font-weight: 500; color: #c5d8ea; margin-top: 4px; letter-spacing: 0.3px; }
        .brand-content { position: relative; z-index: 3; margin-top: auto; margin-bottom: auto; padding-top: 60px; max-width: 580px; }
        .brand-content .badge { display: inline-block; background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(4px); padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 500; color: #cde4f7; margin-bottom: 20px; letter-spacing: 0.5px; border: 1px solid rgba(255, 255, 255, 0.1); }
        .brand-content h1 { font-size: 36px; font-weight: 700; line-height: 1.25; margin-bottom: 18px; letter-spacing: 0.3px; }
        .brand-content p { font-size: 15px; line-height: 1.8; color: #cddceb; max-width: 480px; }
        .brand-footer { position: relative; z-index: 3; font-size: 12px; color: #8ba3ba; }
        .login-container { width: 35%; min-width: 360px; background-color: #ffffff; display: flex; flex-direction: column; justify-content: center; padding: 48px 56px; box-shadow: -15px 0 40px rgba(0, 0, 0, 0.06); z-index: 10; }
        .login-header { margin-bottom: 32px; }
        .login-header h1 { font-size: 28px; color: #0f2347; margin-bottom: 8px; font-weight: 700; letter-spacing: 0.3px; }
        .login-header p { font-size: 14px; color: #64748b; line-height: 1.5; }
        .form-group { margin-bottom: 20px; position: relative; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 13px 16px; font-size: 14px; border: 1px solid #dbe2ea; border-radius: 10px; background-color: #f8fafc; color: #1e293b; transition: all 0.25s ease; outline: none; }
        .form-control::placeholder { color: #9aa8b8; }
        .form-control:hover { border-color: #a8c4e0; }
        .form-control:focus { background-color: #ffffff; border-color: #3b82d9; box-shadow: 0 0 0 4px rgba(59, 130, 217, 0.10); }
        .password-wrapper { position: relative; }
        .password-wrapper .form-control { padding-right: 44px; }
        .toggle-password { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #8a9bb0; display: flex; align-items: center; justify-content: center; padding: 4px; transition: color 0.2s ease; }
        .toggle-password:hover { color: #2b6fbb; }
        .toggle-password svg { width: 20px; height: 20px; }
        .btn-login { width: 100%; padding: 14px; background: linear-gradient(135deg, #2b6fbb 0%, #1e5da8 100%); color: #ffffff; border: none; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.25s ease; margin-top: 10px; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(43, 111, 187, 0.25); }
        .btn-login:hover { opacity: 0.94; box-shadow: 0 6px 16px rgba(43, 111, 187, 0.35); }
        .btn-login:active { transform: scale(0.99); }
        .login-footer { margin-top: 18px; text-align: center; font-size: 11px; color: #94a3b8; line-height: 1.6; }
        .error-msg { margin-bottom: 16px; padding: 10px 12px; border-radius: 10px; background: #fef2f2; color: #b91c1c; font-size: 13px; border: 1px solid #fecaca; }
        .auth-notice { margin-bottom: 16px; padding: 10px 12px; border-radius: 10px; background: #eff6ff; color: #1d4ed8; font-size: 13px; border: 1px solid #bfdbfe; }
        @media (max-width: 1024px) { .brand-container { width: 55%; padding: 36px 40px; } .brand-content h1 { font-size: 30px; } .login-container { width: 45%; padding: 36px 32px; } }
        @media (max-width: 768px) { body { flex-direction: column; overflow-y: auto; height: auto; min-height: 100vh; } .brand-container { width: 100%; padding: 36px 24px; min-height: 340px; flex: none; } .brand-container::before { background-position: center 30%; } .brand-content { margin-top: 40px; margin-bottom: 30px; padding-top: 0; } .brand-content h1 { font-size: 26px; } .brand-content p { font-size: 14px; } .login-container { width: 100%; min-width: unset; flex: 1; padding: 40px 24px; box-shadow: 0 -10px 30px rgba(0,0,0,0.05); border-top-left-radius: 24px; border-top-right-radius: 24px; margin-top: -24px; } }
    </style>
</head>
<body>
    <div class="brand-container">
        <div class="brand-top">
            <div class="brand-top-left">
                <div class="logo-placeholder">DM</div>
                <div class="brand-name">
                    <h2>DAYA <span>Medika</span></h2>
                    <p>Klinik Utama dr. Sander B.</p>
                </div>
            </div>
        </div>
        <div class="brand-content">
            <span class="badge">Sistem Informasi HR</span>
            <h1>Human Resource<br>Information System</h1>
            <p>Platform terintegrasi untuk mengelola data karyawan, absensi, pengajuan, dan operasional SDM di lingkungan Daya Medika secara lebih efisien dan terorganisir.</p>
        </div>
        <div class="brand-footer">&copy; 2026 Daya Medika. All rights reserved.</div>
    </div>

    <div class="login-container">
        <div class="login-header">
            <h1>Selamat Datang</h1>
            <p>Silakan masuk ke akun Anda untuk mengakses <strong>Aplikasi HRIS</strong>.</p>
        </div>

        <?php if ($authNotice): ?>
            <div class="auth-notice"><?php echo htmlspecialchars($authNotice, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <div class="error-msg" id="login-error" style="display:none;"></div>

        <form id="login-form" novalidate>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nama@dayamedika.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan password">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-login" id="login-btn">Masuk</button>
        </form>

        <div class="login-footer">
            by dayamedika klinikdrsanderb,<br>member of daya group
        </div>
    </div>

    <script>
        const BASE_URL = '<?php echo htmlspecialchars($baseUrl, ENT_QUOTES, "UTF-8"); ?>';
        const loginForm = document.getElementById('login-form');
        const loginBtn = document.getElementById('login-btn');
        const loginError = document.getElementById('login-error');

        function showLoginError(message) {
            loginError.textContent = message;
            loginError.style.display = 'block';
        }

        loginForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            loginError.style.display = 'none';

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (!email || !password) {
                showLoginError('Email dan password wajib diisi.');
                return;
            }

            loginBtn.disabled = true;
            loginBtn.textContent = 'Memproses...';

            try {
                const response = await fetch(BASE_URL + '/api/auth/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                const result = await response.json();

                if (!response.ok || !result.ok) {
                    showLoginError(result.message || 'Login gagal. Silakan coba lagi.');
                    return;
                }

                // Bersihkan sisa data login sebelumnya sebelum menyimpan sesi baru
                Object.keys(localStorage).forEach(function (key) {
                  if (key.indexOf('hris_') === 0) localStorage.removeItem(key);
                });

                // Simpan token untuk dipakai JS (popup expiry & request API)
                localStorage.setItem('hris_token', result.data.token);
                localStorage.setItem('hris_user', JSON.stringify(result.data.user));
                localStorage.setItem('hris_expires_at', String(result.data.expires_at));

                window.location.href = BASE_URL + '/pages/dashboard/index.php';
            } catch (err) {
                showLoginError('Tidak dapat terhubung ke server. Coba lagi.');
            } finally {
                loginBtn.disabled = false;
                loginBtn.textContent = 'Masuk';
            }
        });

        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOpen = '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
        const eyeClosed = '<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />';
        togglePassword.addEventListener('click', function () {
            const isHidden = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
            eyeIcon.innerHTML = isHidden ? eyeClosed : eyeOpen;
        });
    </script>
</body>
</html>
