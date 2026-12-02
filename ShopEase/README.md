# ShopEase — Sistem Autentikasi CodeIgniter 4 (Hands-On Lab Pertemuan 11)

**ShopEase** adalah aplikasi toko online berbasis **CodeIgniter 4.7.6**, **MySQL (`db_shopease`)**, dan **Bootstrap 5.3.9** yang mengimplementasikan modul **Authentication System** secara menyeluruh: registrasi akun customer, validasi input, hashing password, login pengguna, pengelolaan dan regenerasi session, pembatasan akses berbasis peran (*role-based access control*) dengan `AuthFilter`, proteksi CSRF, *rate limiting* percobaan login, serta logout.

## Daftar Isi

- [Tujuan Pembelajaran](#tujuan-pembelajaran) · [Teknologi](#teknologi) · [Arsitektur dan Alur Proses](#arsitektur-dan-alur-proses)
- [Skema Database (`db_shopease`)](#skema-database-db_shopease) · [Pemetaan MVC, Routing, dan Filter](#pemetaan-mvc-routing-dan-filter)
- [Fitur dan Tampilan](#fitur-dan-tampilan) · [Skenario Pengujian & Checklist](#skenario-pengujian--checklist)
- [Catatan Keamanan](#catatan-keamanan) · [Instalasi dan Menjalankan](#instalasi-dan-menjalankan) · [Pengujian Otomatis](#pengujian-otomatis) · [Struktur Proyek](#struktur-proyek)

## Tujuan Pembelajaran

1. Membuat database `db_shopease` dan tabel `users` untuk menyimpan data pengguna terstruktur.
2. Menghubungkan aplikasi CodeIgniter 4 dengan database MySQL melalui konfigurasi `.env` dan migrasi CodeIgniter 4.
3. Mengimplementasikan **Model** (`UserModel`), **Controller** (`AuthController`, `Admin\DashboardController`, `Operator\DashboardController`, `AccountController`), **View** (`auth/register`, `auth/login`, `admin/dashboard`, `operator/dashboard`, `account/profile`), serta **Routes**.
4. Menerapkan validasi input registrasi/login dan penyimpanan kata sandi menggunakan `password_hash()` serta verifikasi melalui `password_verify()`.
5. Mengelola session pengguna (`session()->regenerate(true)`), menampilkan status pengguna di navbar, dan melakukan pengalihan halaman sesuai role (`customer`, `admin`, `operator`).
6. Melindungi rute sensitif menggunakan `AuthFilter` beserta pengamanan formulir melalui proteksi CSRF global dan pembatasan percobaan login.

## Teknologi

| Komponen | Implementasi |
| --- | --- |
| Backend Framework | CodeIgniter **4.7.6**, PHP minimal **8.2** (teruji pada PHP **8.4.12**) |
| Database | MySQL (`db_shopease` via driver `MySQLi`) untuk lingkungan lokal/produksi; SQLite3 terisolasi untuk rangkaian uji otomatis |
| Antarmuka | PHP View Templates, Bootstrap **5.3.9** lokal, CSS & JavaScript kustom (`shopease.css`, `shopease.js`) |
| Pengujian | PHPUnit **10.5.67** (Unit, Feature, dan End-to-End HTTP Auth Test) + Node.js **25** & Google Chrome Headless CDP Smoke Test |

## Arsitektur dan Alur Proses

### Alur Registrasi, Login, dan Proteksi `AuthFilter`

```mermaid
flowchart LR
    U["Browser Pengguna"] -->|GET / POST| R["Config/Routes.php & Global CSRF"]
    R -->|Rute Terlindungi| F["Filters/AuthFilter.php"]
    F -->|Belum Login| L["Redirect /login + Flash Error"]
    F -->|Role Tidak Cocok| H["Redirect / + Flash Error"]
    F -->|Akses Sah| D["Admin / Operator / Account Controller"]
    R -->|Rute Auth| A["Controllers/AuthController.php"]
    A -->|Throttler & Hash| M["Models/UserModel.php"]
    M --> DB[("db_shopease.users")]
```

1. **Alur Registrasi (`GET /register` → `POST /register`)**:
   - Pengunjung mengisi formulir registrasi (`name`, `email`, `phone`, `address`, `password`, `password_confirm`).
   - `AuthController::store()` memvalidasi seluruh input dengan pesan kesalahan berbahasa Indonesia.
   - Email dinormalisasi (`strtolower(trim(...))`) dan password di-hash dengan `password_hash(..., PASSWORD_DEFAULT)`.
   - `role` selalu ditetapkan secara eksplisit oleh server sebagai `'customer'` (input role dari request publik diabaikan).
   - `UserModel` menyimpan data ke tabel `users`, lalu pengguna diarahkan ke `/login` dengan pesan sukses.
2. **Alur Login (`GET /login` → `POST /login`)**:
   - Pengguna memasukkan `email` dan `password`.
   - `AuthController::authenticate()` memvalidasi format input dan memeriksa batas percobaan login (*rate limiting*, maksimal 5 percobaan per menit per IP + email).
   - `UserModel::findByEmail()` mengambil data pengguna, lalu `password_verify()` memverifikasi kecocokan password.
   - Jika valid, sistem memanggil `session()->regenerate(true)` untuk mencegah *session fixation*, menyimpan `isLoggedIn`, `user_id`, `name`, `email`, dan `role`, lalu mengarahkan pengguna:
     - `admin` → `/admin`
     - `operator` → `/operator`
     - `customer` → `/`
3. **Alur Logout (`POST /logout`)**:
   - `AuthController::logout()` menghapus seluruh kunci identitas autentikasi dari session, memanggil `session()->regenerate(true)` untuk menghancurkan berkas session lama dan menerbitkan ID baru yang bersih, lalu mengarahkan ke `/login` dengan flash pesan `"Anda berhasil logout."`.

## Skema Database (`db_shopease`)

Skrip SQL lengkap tersedia pada [database/db_shopease.sql](database/db_shopease.sql), serta definisi migrasi CodeIgniter 4 pada [CreateUsersTable.php](app/Database/Migrations/2026-12-02-000100_CreateUsersTable.php).

### Struktur Tabel `users`

| Field | Tipe Data | Aturan / Keterangan |
| --- | --- | --- |
| `id_user` | `INT` | Primary Key, `AUTO_INCREMENT` |
| `name` | `VARCHAR(100)` | `NOT NULL`, nama lengkap pengguna |
| `email` | `VARCHAR(100)` | `NOT NULL`, `UNIQUE`, alamat email ternormalisasi huruf kecil |
| `password` | `VARCHAR(255)` | `NOT NULL`, hash bcrypt/argon hasil `password_hash()` |
| `role` | `ENUM('customer','admin','operator')` | `NOT NULL`, default `'customer'` |
| `phone` | `VARCHAR(20)` | Opsional (`NULL`), nomor telepon |
| `address` | `TEXT` | Opsional (`NULL`), alamat lengkap |
| `created_at` | `DATETIME` | Opsional (`NULL`), dikelola otomatis oleh `UserModel` |
| `updated_at` | `DATETIME` | Opsional (`NULL`), dikelola otomatis oleh `UserModel` |

> **Catatan Keamanan Role**: Formulir registrasi publik tidak menyediakan pilihan role `admin` atau `operator`. Penetapan akun dengan hak istimewa dilakukan melalui SQL administratif (`UPDATE users SET role = ...`), `UserSeeder`, atau perintah CLI `php spark shopease:create-user`.

## Pemetaan MVC, Routing, dan Filter

### Daftar Rute (`app/Config/Routes.php`)

| Method | Rute | Handler | Filter | Deskripsi |
| --- | --- | --- | --- | --- |
| `GET` | `/` | `HomeController::index` | `csrf` | Landing page publik ShopEase |
| `GET` | `/katalog`, `/kategori/{slug}`, `/produk/{slug}` | `HomeController` | `csrf` | Etalase katalog, filter kategori, dan detail produk |
| `GET` / `POST` | `/keranjang`, `/keranjang/tambah`, `/keranjang/hapus` | `HomeController` | `csrf` | Pengelolaan keranjang belanja sesi |
| `GET` | `/register` | `AuthController::register` | `csrf` | Halaman formulir registrasi akun baru |
| `POST` | `/register` | `AuthController::store` | `csrf` | Validasi & penyimpanan akun `customer` |
| `GET` | `/login` | `AuthController::login` | `csrf` | Halaman login pengguna |
| `POST` | `/login` | `AuthController::authenticate` | `csrf` | Verifikasi kredensial, regenerasi session, redirect role |
| `POST` | `/logout` | `AuthController::logout` | `csrf` | Mengakhiri session pengguna & kembali ke `/login` |
| `GET` | `/akun` | `AccountController::profile` | `csrf`, `auth:customer,admin,operator` | Profil & ringkasan session akun terautentikasi |
| `GET` | `/admin` | `Admin\DashboardController::index` | `csrf`, `auth:admin` | Dashboard Administrator & daftar pengguna terdaftar |
| `GET` | `/operator` | `Operator\DashboardController::index` | `csrf`, `auth:operator` | Dashboard Operator & pantauan stok etalase |

### Berkas Aplikasi Inti

- **[app/Models/UserModel.php](app/Models/UserModel.php)**: Mengatur tabel `users`, `$primaryKey = 'id_user'`, `$allowedFields`, `$useTimestamps = true`, serta metode `findByEmail()` dan `countByRole()`.
- **[app/Controllers/BaseController.php](app/Controllers/BaseController.php)**: Mengaktifkan `$helpers = ['url', 'form']` dan menyediakan `baseViewData()` serta `getCurrentUserSession()` agar state login di navbar konsisten di seluruh halaman.
- **[app/Controllers/AuthController.php](app/Controllers/AuthController.php)**: Menangani seluruh siklus `register`, `store`, `login`, `authenticate`, dan `logout`.
- **[app/Filters/AuthFilter.php](app/Filters/AuthFilter.php)** & **[app/Config/Filters.php](app/Config/Filters.php)**: Mendaftarkan alias `'auth' => AuthFilter::class`, memaksa login untuk rute terlindungi, memverifikasi role terhadap argumen filter, serta mengaktifkan `'csrf'` pada `$globals['before']`.

## Fitur dan Tampilan

Seluruh tangkapan layar di bawah diambil langsung menggunakan **Google Chrome Headless** melalui runner pengujian otomatis pada [tests/browser/run.php](tests/browser/run.php).

### 1. Halaman Registrasi & Validasi Input

![Halaman registrasi ShopEase](docs/screenshots/register-page.png)

*Gambar 1. Formulir registrasi akun baru dengan input nama lengkap, email, nomor telepon, alamat, password, dan konfirmasi password.*

![Validasi registrasi saat konfirmasi password berbeda](docs/screenshots/register-validation-error.png)

*Gambar 2. Validasi server menolak pendaftaran apabila konfirmasi password tidak cocok sambil mempertahankan nilai input formulir melalui helper `form`.*

### 2. Registrasi Berhasil, Login & Penanganan Kesalahan

![Redirect ke halaman login setelah registrasi berhasil](docs/screenshots/register-success-login.png)

*Gambar 3. Pengalihan ke halaman `/login` dengan flash pesan sukses setelah pendaftaran akun baru.*

![Pesan error saat email atau password login salah](docs/screenshots/login-error.png)

*Gambar 4. Penanganan login gagal dengan pesan kesalahan generik yang aman (`Email atau password salah.`).*

### 3. Sesi Customer & Pembatasan `AuthFilter`

![Navbar dinamis setelah customer berhasil login](docs/screenshots/customer-home-logged-in.png)

*Gambar 5. Tampilan beranda ShopEase setelah akun `customer` login, menampilkan tombol Profil Saya, badge role `CUSTOMER`, dan tombol Logout berbasis `POST`.*

![Halaman profil dan session customer](docs/screenshots/customer-profile.png)

*Gambar 6. Halaman `/akun` yang dilindungi `AuthFilter` menampilkan detail akun pengguna yang tersimpan di tabel `users`.*

![Customer ditolak oleh AuthFilter saat mengakses rute admin](docs/screenshots/auth-filter-role-denied.png)

*Gambar 7. `AuthFilter` memblokir akun `customer` yang mencoba mengakses `/admin` dan mengarahkannya kembali ke beranda beserta peringatan izin.*

### 4. Logout & Redirect Tamu

![Halaman login setelah logout berhasil](docs/screenshots/logout-success.png)

*Gambar 8. Pengalihan ke halaman `/login` setelah tombol Logout (`POST /logout`) ditekan.*

![Tamu yang mengakses halaman terlindungi diarahkan ke login](docs/screenshots/auth-filter-guest-redirect.png)

*Gambar 9. Pengunjung yang belum login saat mengakses `/admin` diarahkan ke `/login` dengan pesan `"Silakan login terlebih dahulu."`.*

### 5. Dashboard Khusus Role (`Admin` & `Operator`) dan Responsif Mobile

![Dashboard Administrator ShopEase](docs/screenshots/admin-dashboard.png)

*Gambar 10. Dashboard `/admin` hanya dapat diakses oleh role `admin`, menampilkan ringkasan jumlah akun per role dan tabel pengguna terdaftar tanpa menampilkan hash password.*

![Dashboard Operator ShopEase](docs/screenshots/operator-dashboard.png)

*Gambar 11. Dashboard `/operator` hanya dapat diakses oleh role `operator`, menampilkan ringkasan produk aktif, jumlah customer, dan antrean pantauan stok.*

![Tampilan responsif login pada layar mobile 390px](docs/screenshots/login-mobile.png)

*Gambar 12. Tampilan responsif halaman `/login` pada lebar layar ponsel `390×844` piksel tanpa luapan horizontal.*

## Skenario Pengujian & Checklist

### Hasil Verifikasi 8+ Skenario Pengujian

| No. | Skenario | Hasil yang Diharapkan | Verifikasi Otomatis |
| --- | --- | --- | --- |
| 1 | Registrasi user baru | Berhasil tersimpan sebagai `customer` dengan password ter-hash, redirect ke `/login` | `AuthSystemTest::testScenario1And2And3And4RegistrationValidationAndHashing` |
| 2 | Registrasi email yang sama (termasuk perbedaan huruf besar/kecil) | Ditolak dengan pesan `"Email sudah terdaftar."` | `AuthSystemTest::testScenario1And2And3And4RegistrationValidationAndHashing` |
| 3 | Password kurang dari 8 karakter | Ditolak dengan pesan `"Password minimal 8 karakter."` | `AuthSystemTest::testScenario1And2And3And4RegistrationValidationAndHashing` |
| 4 | Konfirmasi password berbeda | Ditolak dengan pesan `"Konfirmasi password tidak sama."` | `AuthSystemTest::testScenario1And2And3And4RegistrationValidationAndHashing` |
| 5 | Login dengan data benar | Berhasil, session ID diregenerasi (`session()->regenerate(true)`), redirect sesuai role | `AuthSystemTest::testScenario5And6And7LoginInvalidPasswordAndLogout` |
| 6 | Login dengan password salah | Ditolak dengan pesan `"Email atau password salah."` | `AuthSystemTest::testScenario5And6And7LoginInvalidPasswordAndLogout` |
| 7 | Logout (`POST /logout`) | Session autentikasi berakhir, akses ke rute terlindungi ditolak kembali | `AuthSystemTest::testScenario5And6And7LoginInvalidPasswordAndLogout` |
| 8 | Akses halaman terlindungi tanpa login / role tidak sesuai | Redirect ke `/login` (tamu) atau `/` (role tidak diizinkan) | `AuthSystemTest::testScenario8AuthFilterAndRoleBasedRedirects` |
| 9 | Proteksi CSRF & *Rate Limiting* login | POST tanpa token CSRF ditolak (`403`); percobaan ke-6 gagal berturut-turut dibatasi | `AuthSystemTest::testCsrfRejectionAndLoginRateLimiting` |

### Checklist Keberhasilan Praktikum

- [x] Database `db_shopease` beserta skrip SQL ([database/db_shopease.sql](database/db_shopease.sql)) berhasil dibuat.
- [x] Tabel `users` (migrasi & skrip SQL) berhasil dibuat.
- [x] Konfigurasi koneksi database CI4 (`.env.example`) disiapkan.
- [x] `UserModel` berhasil dibuat.
- [x] `AuthController` berhasil dibuat.
- [x] `Routes.php` berhasil dikonfigurasi.
- [x] Halaman registrasi (`auth/register`) berhasil ditampilkan dan divalidasi.
- [x] Halaman login (`auth/login`) berhasil ditampilkan.
- [x] Registrasi menyimpan password dalam bentuk hash (`password_hash(..., PASSWORD_DEFAULT)`).
- [x] Login berhasil membuat dan meregenerasi session serta mengarahkan berdasarkan role.
- [x] `AuthFilter` berhasil membatasi akses tamu dan lintas role.
- [x] Logout berhasil mengakhiri session autentikasi.

## Catatan Keamanan

- **Password Hashing**: Seluruh kata sandi disimpan dengan `password_hash($password, PASSWORD_DEFAULT)` dan diverifikasi dengan `password_verify()`.
- **Proteksi CSRF Aktif Global**: Filter `'csrf'` diaktifkan pada `$globals['before']` dan setiap formulir `POST` menyertakan `<?= csrf_field() ?>`.
- **Pencegahan *Session Fixation***: `session()->regenerate(true)` dipanggil setiap kali autentikasi berhasil dan saat logout.
- **Pembatasan Percobaan Login (*Rate Limiting*)**: `AuthController::authenticate()` membatasi maksimal **5 percobaan per menit** per kombinasi alamat IP dan email menggunakan `Services::throttler()`.
- **Anti *Privilege Escalation***: Input `role` tidak pernah dibaca dari formulir publik; pendaftar baru selalu diset `'customer'`.
- **Produksi**: Gunakan HTTPS (`forceGlobalSecureRequests`), atur `CI_ENVIRONMENT = production` pada `.env`, dan jangan pernah mengunggah berkas `.env` ke repositori Git.

## Instalasi dan Menjalankan

### 1. Menyiapkan Dependensi & Lingkungan

```powershell
Set-Location -LiteralPath .\ShopEase
composer install
if (-not (Test-Path -LiteralPath .env)) { Copy-Item -LiteralPath .env.example -Destination .env }
```

### 2. Menyiapkan Database MySQL (`db_shopease`)

Jalankan salah satu cara berikut setelah layanan MySQL aktif:

**Opsi A — Impor Skrip SQL + Seeder / Registrasi:**

```powershell
mysql -u root < database\db_shopease.sql
```

**Opsi B — Migrasi & Seeder CodeIgniter 4:**

```powershell
php spark migrate
php spark db:seed DatabaseSeeder
```

Akun bawaan dari `UserSeeder` (khusus pengujian lokal):

| Role | Email | Password Demo | Tujuan Redirect |
| --- | --- | --- | --- |
| `admin` | `admin@shopease.com` | `AdminShopEase123!` | `/admin` |
| `operator` | `operator@shopease.com` | `OperatorShopEase123!` | `/operator` |
| `customer` | `customer@shopease.com` | `CustomerShopEase123!` | `/` |

Atau buat akun baru dengan role tertentu secara aman melalui CLI Spark:

```powershell
$env:SHOPEASE_USER_PASSWORD = 'PasswordKuat123!'
php spark shopease:create-user "Admin Baru" "admin.baru@shopease.com" admin
Remove-Item Env:SHOPEASE_USER_PASSWORD
```

### 3. Menjalankan Server Lokal

```powershell
php spark serve
```

Akses melalui browser:

- Halaman Registrasi: `http://localhost:8080/register`
- Halaman Login: `http://localhost:8080/login`
- Beranda ShopEase: `http://localhost:8080/`
- Dashboard Admin: `http://localhost:8080/admin`
- Dashboard Operator: `http://localhost:8080/operator`

## Pengujian Otomatis

Pengujian otomatis menggunakan fixture SQLite3 sementara ([tests/_support/Fixture.php](tests/_support/Fixture.php)) dan server loopback terisolasi sehingga dapat dijalankan tanpa memodifikasi database MySQL lokal:

```powershell
# 1. Periksa seluruh rute & filter
php spark routes

# 2. Jalankan seluruh rangkaian uji PHPUnit (Unit, Feature Storefront, dan AuthSystemTest)
vendor\bin\phpunit --no-coverage --testdox

# 3. Jalankan smoke test end-to-end dengan Google Chrome headless
$env:SHOPEASE_CHROME = 'C:\Program Files\Google\Chrome\Application\chrome.exe'
php tests\browser\run.php
# Tambahkan --capture untuk memperbarui tangkapan layar di docs/screenshots/:
php tests\browser\run.php --capture
```

## Struktur Proyek

```text
ShopEase/
├── app/
│   ├── Commands/
│   │   └── CreateUser.php
│   ├── Config/
│   │   ├── Database.php
│   │   ├── Filters.php
│   │   └── Routes.php
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   └── DashboardController.php
│   │   ├── Operator/
│   │   │   └── DashboardController.php
│   │   ├── AccountController.php
│   │   ├── AuthController.php
│   │   ├── BaseController.php
│   │   └── HomeController.php
│   ├── Database/
│   │   ├── Migrations/
│   │   │   └── 2026-12-02-000100_CreateUsersTable.php
│   │   └── Seeds/
│   │       ├── DatabaseSeeder.php
│   │       └── UserSeeder.php
│   ├── Filters/
│   │   └── AuthFilter.php
│   ├── Libraries/
│   │   └── StorefrontCatalog.php
│   ├── Models/
│   │   └── UserModel.php
│   └── Views/
│       ├── account/
│       │   └── profile.php
│       ├── admin/
│       │   └── dashboard.php
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php
│       ├── frontend/
│       ├── layouts/
│       │   ├── footer.php
│       │   ├── main.php
│       │   └── navbar.php
│       └── operator/
│           └── dashboard.php
├── database/
│   └── db_shopease.sql
├── docs/
│   └── screenshots/
├── public/
│   └── assets/
├── tests/
│   ├── _support/
│   │   ├── Fixture.php
│   │   └── router.php
│   ├── browser/
│   │   ├── run.php
│   │   └── smoke.cjs
│   ├── feature/
│   │   └── LandingPageTest.php
│   ├── unit/
│   │   └── HealthTest.php
│   └── AuthSystemTest.php
├── writable/
├── .env.example
├── .gitignore
├── composer.json
├── phpunit.dist.xml
└── spark
```
