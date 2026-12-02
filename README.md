# Proyek PBKK Pertemuan 11 · ShopEase Authentication System (CodeIgniter 4)

VERY ARDIANSYAH (5025241026)

## Ringkasan Pengumpulan

Repositori ini berisi implementasi lengkap **Hands-On Lab: Authentication System menggunakan CodeIgniter 4** pada aplikasi toko online **ShopEase** (**CodeIgniter 4.7.6**, **MySQL `db_shopease`**, dan **Bootstrap 5.3.9**). Modul mencakup registrasi akun pelanggan, validasi input, hashing kata sandi, proses login, regenerasi session ID, pengalihan halaman berdasarkan peran (`customer`, `admin`, `operator`), pembatasan akses rute dengan `AuthFilter`, proteksi CSRF, pembatasan percobaan login (*rate limiting*), serta logout.

- **[Dokumentasi Lengkap ShopEase Authentication](ShopEase/README.md)** · Rincian arsitektur MVC + Filter, skema database `db_shopease`, pemetaan 8 skenario pengujian, checklist keberhasilan praktikum, tangkapan layar Chrome desktop & mobile, serta panduan instalasi dan pengujian.
- **[Skrip SQL Database (`db_shopease.sql`)](ShopEase/database/db_shopease.sql)** · Definisi database `db_shopease`, tabel `users`, dan contoh penetapan role `admin` serta `operator`.

## Komponen Implementasi Utama

| Komponen | Berkas | Ringkasan Implementasi |
| --- | --- | --- |
| **Database & Migrasi** | [db_shopease.sql](ShopEase/database/db_shopease.sql), [CreateUsersTable.php](ShopEase/app/Database/Migrations/2026-12-02-000100_CreateUsersTable.php), [UserSeeder.php](ShopEase/app/Database/Seeds/UserSeeder.php) | Skema tabel `users` (`id_user`, `name`, `email`, `password`, `role`, `phone`, `address`, `created_at`, `updated_at`) beserta seeder dan perintah CLI aman `php spark shopease:create-user` |
| **Model** | [UserModel.php](ShopEase/app/Models/UserModel.php) | Konfigurasi tabel `users`, primary key `id_user`, `$allowedFields`, timestamps otomatis, serta helper `findByEmail()` dan `countByRole()` |
| **Controller** | [AuthController.php](ShopEase/app/Controllers/AuthController.php), [BaseController.php](ShopEase/app/Controllers/BaseController.php) | Registrasi dengan validasi & `password_hash()`, login dengan `password_verify()`, *throttler* (maks. 5 percobaan/menit), `session()->regenerate(true)`, redirect role, logout, serta `$helpers = ['url', 'form']` |
| **Filter & Keamanan** | [AuthFilter.php](ShopEase/app/Filters/AuthFilter.php), [Filters.php](ShopEase/app/Config/Filters.php) | Proteksi rute terautentikasi dan pembatasan akses per role (`auth:admin`, `auth:operator`, `auth:customer,admin,operator`), serta proteksi `csrf` global |
| **Routing** | [Routes.php](ShopEase/app/Config/Routes.php) | Pemetaan rute publik (`/`, `/katalog`, `/register`, `/login`), aksi `POST /logout`, profil `/akun`, dan grup rute terlindungi `/admin` serta `/operator` |
| **View & Dashboard** | [register.php](ShopEase/app/Views/auth/register.php), [login.php](ShopEase/app/Views/auth/login.php), [navbar.php](ShopEase/app/Views/layouts/navbar.php), [admin/dashboard.php](ShopEase/app/Views/admin/dashboard.php), [operator/dashboard.php](ShopEase/app/Views/operator/dashboard.php), [profile.php](ShopEase/app/Views/account/profile.php) | Formulir registrasi & login Bootstrap 5 dengan CSRF dan pesan validasi, navbar dinamis sesuai status login & role, serta halaman khusus `Admin`, `Operator`, dan `Customer` |
| **Pengujian Otomatis** | [AuthSystemTest.php](ShopEase/tests/AuthSystemTest.php), [LandingPageTest.php](ShopEase/tests/feature/LandingPageTest.php), [smoke.cjs](ShopEase/tests/browser/smoke.cjs) | Rangkaian uji HTTP end-to-end (PHPUnit + SQLite3 terisolasi) untuk seluruh skenario autentikasi & etalase serta uji peramban Google Chrome headless |

## Teknologi & Dokumentasi Visual

- **Framework & Bahasa**: CodeIgniter **4.7.6**, PHP **^8.2** (teruji pada PHP **8.4.12**), MySQL **8.x** (`db_shopease` via `MySQLi`), SQLite3 terisolasi untuk pengujian otomatis, serta Bootstrap **5.3.9** lokal.
- **Dokumentasi Visual**: [ShopEase/README.md](ShopEase/README.md) menyematkan **12 tangkapan layar Chrome** (`ShopEase/docs/screenshots/`), meliputi halaman registrasi, validasi input, notifikasi registrasi berhasil, error login, status login customer, profil akun, penolakan akses `AuthFilter`, redirect tamu ke login, dashboard `Admin`, dashboard `Operator`, logout berhasil, dan tampilan mobile `390px`.

## Cara Menjalankan Cepat

```powershell
Set-Location -LiteralPath .\ShopEase
composer install
if (-not (Test-Path -LiteralPath .env)) { Copy-Item -LiteralPath .env.example -Destination .env }

# Buat database db_shopease di MySQL (atau impor database/db_shopease.sql), sesuaikan .env, lalu:
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

Buka `http://localhost:8080/register` atau `http://localhost:8080/login` pada browser. Untuk panduan menjalankan pengujian otomatis PHPUnit dan Chrome headless, lihat [panduan pengujian ShopEase](ShopEase/README.md#pengujian-otomatis).
