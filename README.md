# MAGANGNUSA — Fondasi Aplikasi (Irisan 0)

Platform Jalur Pengalaman Industri Mahasiswa.  
Pilot: **Program Studi Sistem Informasi, Universitas Islam Negeri Sultan Syarif Kasim Riau**.  
Dokumen Acuan: `MAGANGNUSA_Spesifikasi_Eksekusi_MVP.md`.

---

## 1. Ikhtisar & Cakupan Irisan 0

Irisan 0 menyediakan fondasi teknis dan arsitektur aplikasi menggunakan **Laravel 13, Blade, Livewire 4, dan Tailwind CSS v4**. Pada irisan ini, seluruh akses dan peran diamankan secara ketat di sisi server (server-side authorization).

### Komponen yang Tersedia pada Irisan 0:
1. **Autentikasi & Manajemen Sesi:** Login standar email/password serta fitur **1-Click Quick Login** untuk akun demo sintetis.
2. **4 Peran Pengguna (RBAC):**
   - `mahasiswa`: Mahasiswa aktif program studi.
   - `admin_prodi`: Pengelola akademik program studi.
   - `perusahaan`: Perwakilan / HR mitra industri.
   - `admin_sistem`: Administrator platform & tata kelola teknis.
3. **Pembatasan Akses di Server (Server-Side Scoping):**
   - Middleware `EnsureRole` (`role:mahasiswa`, `role:admin_prodi`, `role:perusahaan`, `role:admin_sistem`) menolak rute tak berwenang dengan kode status **HTTP 403 Forbidden**.
   - Otorisasi Gate & Policy memastikan admin prodi hanya mengelola wewenang prodinya sendiri, dan admin perusahaan hanya mengelola perusahaannya sendiri.
4. **Migrasi Database Awal:**
   - `users`: Data akun pengguna dan peran aktif.
   - `institutions`: Kampus / perguruan tinggi pilot.
   - `programs`: Program studi di bawah institusi.
   - `companies`: Perusahaan mitra industri.
   - `memberships`: Pemetaan hak akses pengguna terhadap organisasi/prodi tertentu.
   - `student_profiles`: Atribut minimum mahasiswa (NIM, semester, SKS, IPK) untuk evaluasi kelayakan.
5. **Data Demo Sintetis Berlabel:**
   - Seluruh data pilot diberi penanda transparan `[DATA SIMULASI]`.
6. **Pengujian Otomatis (Automated Tests):**
   - 10 test dan 55 assertion mencakup seluruh rute autentikasi, pengalihan peran, dan proteksi server 403.

---

## 2. Persyaratan Lingkungan (System Requirements)

- **PHP:** `>= 8.3` (Telah terverifikasi menggunakan PHP 8.3.30 dari Laragon di `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`).
  - Ekstensi wajib: `pdo_sqlite`, `sqlite3`, `zip`, `fileinfo`, `mbstring`, `openssl`, `intl`.
- **Composer:** `>= 2.2` (Terpasang Composer 2.10.2).
- **Node.js & npm:** Node `>= 18` (Terpasang Node v24.18.0 & npm 11.16.0).
- **Database:** SQLite (default lokal, file `database/database.sqlite`). Skema sepenuhnya kompatibel untuk beralih ke PostgreSQL atau MySQL lewat `.env`.

---

## 3. Panduan Menjalankan Aplikasi Secara Lokal

### Cara Cepat Menjalankan Server:
Cukup jalankan file batch yang telah disediakan:
```cmd
serve.bat
```
*(Atau klik ganda file `serve.bat` di File Explorer).*

---

### Cara Manual via Terminal:

**Jika menggunakan Command Prompt (CMD):**
```cmd
cd "C:\Users\Sayyid Aly\.gemini\antigravity\scratch\magangnusa-laravel"
set "PATH=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;%PATH%"
php artisan serve
```

**Jika menggunakan PowerShell:**
```powershell
cd "C:\Users\Sayyid Aly\.gemini\antigravity\scratch\magangnusa-laravel"
$env:PATH = "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;$env:PATH"
php artisan serve
```

### Langkah 3: Konfigurasi File Environment
```powershell
# File .env sudah otomatis terbuat saat instalasi.
# Jika ingin membuat ulang:
Copy-Item .env.example .env
php artisan key:generate
```

### Langkah 4: Jalankan Migrasi & Seeder Data Demo
```powershell
php artisan migrate --seed
```

### Langkah 5: Kompilasi Asset Frontend (Tailwind CSS v4 & Vite)
Asset produksi sudah dikompilasi ke `public/build/`. Jika Anda ingin menjalankan dev server dengan hot-reloading:
```powershell
npm run dev
```
Atau kompilasi ulang berkas produksi:
```powershell
npm run build
```

### Langkah 6: Jalankan Server Lokal Laravel
```powershell
php artisan serve
```
Aplikasi dapat diakses melalui peramban web di: **http://127.0.0.1:8000**

---

## 4. Kredensial Akun Demo Sintetis

Seluruh akun menggunakan kata sandi yang sama untuk mempermudah evaluasi lokal:  
**Kata Sandi:** `password`

| Peran | Alamat Email | Nama / Keterangan | Dashboard Tujuan |
|---|---|---|---|
| **Mahasiswa** | `mahasiswa@demo.magangnusa.id` | Fulan Mahasiswa (SI UIN Suska, Sem 5, 94 SKS) | `/mahasiswa/dashboard` |
| **Admin Prodi** | `adminprodi@demo.magangnusa.id` | Dr. Ahmad Pengelola, M.Kom (SI UIN Suska) | `/admin-prodi/dashboard` |
| **Perusahaan** | `perusahaan@demo.magangnusa.id` | Budi Santoso (PT Teknologi Nusantara Solusi) | `/perusahaan/dashboard` |
| **Admin Sistem** | `admin@demo.magangnusa.id` | Administrator Platform MAGANGNUSA | `/admin-sistem/dashboard` |

> **Tips Evaluator:** Pada halaman login (`/login`), terdapat tombol **1-Click Masuk Akun Demo** yang memungkinkan login instan ke peran mana pun tanpa perlu mengetik kredensial secara manual.

---

## 5. Menjalankan Pengujian Otomatis (Automated Tests)

Untuk memvalidasi integritas pengalihan rute, autentikasi, dan pembatasan wewenang server-side (HTTP 403 Forbidden):
```powershell
$env:PATH = "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;$env:PATH"
php artisan test
```

Hasil verifikasi:
```text
Pass: 10 tests, 55 assertions (100% passed).
```

---

## 6. Prinsip Penanganan Status Sesuai Spesifikasi MVP

Aplikasi secara ketat memisahkan lima kelompok status (tidak digabung menjadi sekadar label "terverifikasi"):
1. **Kerja Sama Institusi:** `terverifikasi`, `belum_diketahui`, `kedaluwarsa`.
2. **Status Peluang:** `aktif`, `ditutup`, `belum_diverifikasi`, `kedaluwarsa`.
3. **Aturan Akademik:** `disahkan`, `belum_lengkap`, `perlu_konfirmasi`.
4. **Kecocokan Mahasiswa (Eligibility Lens):** `memenuhi`, `tidak_memenuhi`, `perlu_konfirmasi`.
5. **Status Lamaran:** `belum_melamar`, `dicatat_mahasiswa`, `proses`, `selesai`.

---

## 7. Roadmap Irisan Berikutnya

- **Irisan 1 — Katalog Publik:** Navigasi pencarian, kartu peluang terverifikasi, halaman detail peluang, dan pemisahan status lowongan.
- **Irisan 2 — Ruang Admin:** Pengelolaan peluang perusahaan, unggah bukti kerja sama, antrean verifikasi prodi, dan audit trail.
- **Irisan 3 — Profil & Eligibility Lens:** Form profil mahasiswa, penyusun aturan akademik terstruktur, mesin evaluasi deterministik backend, dan alasan per syarat.
- **Irisan 4 — Alur Tindak Lanjut:** Tautan ke kanal resmi perusahaan dan pencatatan tindak lanjut log lamaran mahasiswa.
- **Irisan 5 — Integrasi Gemini:** Adapter ekstraksi draf aturan dari dokumen kerja sama dengan validasi dan persetujuan wajib admin prodi.
