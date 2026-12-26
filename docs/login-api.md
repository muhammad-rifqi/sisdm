# Login API + Sesi Mirip JWT (bukan JWT library)

## 1. SQL untuk phpMyAdmin
Paste seluruh isi `database/schema.sql` ke phpMyAdmin → tab **SQL** → **Go**.
Atau jalankan:

```sql
CREATE DATABASE IF NOT EXISTS `sisdm_hris` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `sisdm_hris`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL COMMENT 'bcrypt hash (password_hash)',
  `role` VARCHAR(50) NOT NULL DEFAULT 'HRD',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_sessions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `token_id` CHAR(36) NOT NULL COMMENT 'jti, UUID',
  `token_hash` CHAR(64) NOT NULL COMMENT 'SHA-256 dari token',
  `issued_at` DATETIME NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `revoked_at` DATETIME DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_sessions_token_id` (`token_id`),
  KEY `idx_user_sessions_user_id` (`user_id`),
  KEY `idx_user_sessions_token_hash` (`token_hash`),
  KEY `idx_user_sessions_expires_at` (`expires_at`),
  CONSTRAINT `fk_user_sessions_user` FOREIGN KEY (`user_id`)
    REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`name`, `email`, `password`, `role`, `is_active`)
VALUES ('Admin HR', 'admin@dayamedika.com',
  '$2y$10$SB24nlyZofUfV29RWWobEuogPNRGLxrIKDo/L4ewMcWut8BDkXV7a',
  'HRD Daya Medika', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `role` = VALUES(`role`), `is_active` = 1;
```

Akun default: `admin@dayamedika.com` / `admin123`.
Untuk menambah user, buat hash password dengan `password_hash('password', PASSWORD_BCRYPT)` (bukan MD5/plain).

## 2. Konfigurasi DB
Sesuaikan `config/database.php` (default XAMPP: `root`, password kosong, DB `sisdm_hris`).
Ganti juga `secret` di `config/auth.php` untuk production.

## 3. Endpoint API
| Endpoint | Method | Body / Header | Keterangan |
|---|---|---|---|
| `/sisdm/api/auth/login.php` | POST | JSON `{email, password}` | Verifikasi bcrypt, buat token + simpan sesi DB, set cookie `hris_token` |
| `/sisdm/api/auth/me.php` | GET | `Authorization: Bearer <token>` | Cek token & info user; `401 token_expired` bila habis |
| `/sisdm/api/auth/refresh.php` | POST | `Authorization: Bearer <token>` | Perpanjang sesi (cabut token lama, terbitkan baru) selama masih dalam grace period 24 jam |
| `/sisdm/api/auth/logout.php` | POST | `Authorization: Bearer <token>` | Cabut sesi di DB + hapus cookie |

## 4. Cara kerja token (mirip JWT, bukan JWT)
Format: `base64url(header).base64url(payload).base64url(HMAC-SHA256)`, `typ: HTKN`.
Payload berisi `iss`, `sub`, `name`, `email`, `role`, `iat`, `exp` (TTL 30 menit), `jti` (UUID).
Signature diverifikasi dengan `hash_equals`, lalu `jti` + hash token dicek ke tabel `user_sessions` sehingga sesi bisa dicabut saat logout. Bukan JWT standar (tidak memakai library JWT, `typ` berbeda, ada record sesi di DB).

## 5. Popup saat sesi habis
`assets/js/auth-session.js` mengecek expiry tiap 5 detik:
- Saat `exp` lewat → modal **"Sesi Anda Telah Berakhir"** dengan tombol **Lanjutkan Sesi** (memanggil `/api/auth/refresh.php`) atau **Logout** (memanggil `/api/auth/logout.php`).
- Setelah melewati grace period 24 jam, tombol **Lanjutkan Sesi** dinonaktifkan dan user harus logout/login ulang.
- Semua halaman di bawah `pages/` dilindungi `require_page_auth()` di `layout/head.php`; akses langsung tanpa login yang valid (cookie token hilang/kedaluwarsa/tidak cocok atau belum login melalui aplikasi) langsung diarahkan ke `index.php?auth=required`. Halaman partial seperti `_content.php` dan `layout/*.php` juga menolak akses langsung.
- Login API menandai sesi PHP (`hris_login_verified`) yang ikut diverifikasi bersama cookie `hris_token`; logout mencabut sesi di DB, `session_destroy()`, menghapus cookie `hris_session` + `hris_token`, serta membersihkan `localStorage`/`sessionStorage` di browser. Popup **"Lanjutkan Sesi"** tetap bekerja lewat `/api/auth/refresh.php` saat masa aktif habis selama pengguna masih berada di halaman (dalam grace period).
- Proteksi akses langsung diterapkan di **semua menu** (`pages/*/index.php` memanggil `require_page_auth()` sebelum kode halaman berjalan), partial (`pages/_placeholder.php`, `pages/dashboard/_content.php`, `layout/*.php`) serta endpoint data DataTables `pages/data-karyawan/data.php` (menolak akses langsung tanpa sesi login dengan `401 JSON`).

## 6. Data Karyawan & API Karyawan
- SQL tabel `karyawan` + 10 data contoh: `database/karyawan.sql` (atau bagian akhir `database/schema.sql`).
- Tabel **Data Karyawan** dan tabel karyawan di menu **Import CSV Fingerprint** kini memuat data langsung dari `sisdm_hris.karyawan` via server-side DataTables (`pages/data-karyawan/data.php`) dengan `stateSave: true` agar state pencarian/urutan/halaman tetap tersimpan saat reload.
- Halaman CRUD di `pages/data-karyawan/` (semuanya memanggil API, dilindungi `require_page_auth()`):
  - `index.php` — daftar DataTables server-side (kolom **Detail** & **Edit**, tombol **Tambah Karyawan**); `data.php` hanya wrapper proteksi sesi yang mendelegasikan ke `api/karyawan.php`.
  - `tambah.php` — form tambah karyawan → `POST /api/karyawan.php`.
  - `edit.php?id=<id>` — form edit karyawan → `GET /api/karyawan.php?id=` lalu `PUT /api/karyawan.php`.
  - `detail.php?id=<id>` — view detail karyawan → `GET /api/karyawan.php?id=`.
- Endpoint API karyawan (lihat `openapi.yaml`, butuh token HTKN):
  - `GET /sisdm/api/karyawan.php` — daftar karyawan (`?q=`, `?status=`, `?limit=`, `?offset=`), mode server-side DataTables bila `?draw=` ada.
  - `GET /sisdm/api/karyawan.php?id=<id>` — detail satu karyawan (`404` bila tidak ada).
  - `POST /sisdm/api/karyawan.php` — tambah karyawan dari body JSON (`201`).
  - `PUT` / `PATCH /sisdm/api/karyawan.php` — ubah karyawan berdasarkan `id` di body atau query (`200`).
