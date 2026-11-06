# MAGANGNUSA — Fondasi, Katalog, Ruang Admin & Eligibility Lens (Irisan 0, 1, 2, & 3)

Platform Jalur Pengalaman Industri Mahasiswa.  
Pilot: **Program Studi Sistem Informasi, Universitas Islam Negeri Sultan Syarif Kasim Riau**.  
Dokumen Acuan: `MAGANGNUSA_Spesifikasi_Eksekusi_MVP.md`.

---

## 1. Ikhtisar & Cakupan Aplikasi

Aplikasi dibangun menggunakan **Laravel 13, Blade, Livewire 4, dan Tailwind CSS v4**.

### Fitur yang Telah Diimplementasikan:

#### Irisan 0 — Fondasi & Autentikasi
1. **Autentikasi & Manajemen Sesi:** Login standar email/password serta fitur **1-Click Quick Login** untuk 4 peran demo sintetis.
2. **4 Peran Pengguna (RBAC) & Server-Side Security:**
   - `mahasiswa`, `admin_prodi`, `perusahaan`, `admin_sistem`.
   - Middleware `EnsureRole` menolak akses ilegal antar-peran dengan kode status **HTTP 403 Forbidden**.
   - Server-side scoping: Admin prodi dibatasi pada institusi & prodinya; Perusahaan dibatasi pada organisasinya sendiri.
3. **Migrasi Entitas Inti:** `users`, `institutions`, `programs`, `companies`, `memberships`, dan `student_profiles`.

#### Irisan 1 — Katalog Publik & Halaman Detail Lowongan
1. **Katalog Publik Interaktif (`/peluang`):**
   - Komponen reaktif Livewire untuk pencarian kata kunci secara instan (judul posisi, teknologi, nama perusahaan).
   - Filter mode kerja (Semua, Hybrid, WFO, WFH) dan filter program studi (Sistem Informasi, Teknik Informatika).
   - Filter cepat status kerja sama mitra (`Terverifikasi` vs `Belum Diketahui`).
2. **Pemisahan Status Transparan:**
   - Setiap kartu lowongan memisahkan status kerja sama institusi dari status lowongan itu sendiri.
3. **Halaman Detail Lowongan (`/peluang/{id}`):**
   - Rincian deskripsi, kualifikasi perusahaan (`employer_requirements`), nomor surat sumber pengumuman resmi, dan batas tanggal penutupan.
   - Tautan langsung ke kanal pendaftaran resmi perusahaan.
   - Teaser pendeteksi profil mahasiswa menuju **Eligibility Lens** (Irisan 3).

#### Irisan 2 — Ruang Admin & Alur Verifikasi
1. **Manajemen Lowongan Perusahaan (`/perusahaan/peluang/baru` & edit):**
   - Perusahaan mitra dapat mendaftarkan lowongan baru lengkap dengan kuota, mode kerja, tenggat, tautan resmi, dan bukti surat kerja sama.
   - Pembatasan server ketat: Perusahaan **hanya dapat mengelola lowongan miliknya sendiri** (akses lowongan perusahaan lain dicegah dengan HTTP 403 Forbidden).
   - Aturan integritas: Mengedit lowongan yang telah diverifikasi akan otomatis mencabut status lama dan mengembalikannya ke antrean verifikasi prodi.
2. **Antrean Verifikasi Admin Prodi SI (`/admin-prodi/verifikasi`):**
   - Admin prodi meninjau lowongan mitra yang menargetkan mahasiswa Sistem Informasi UIN Suska Riau.
   - Filter status: *Semua*, *Menunggu Verifikasi*, *Disetujui*, *Ditolak*.
   - Aksi pengesahan: Formulir persetujuan dengan penetapan ekuivalensi SKS (default: 20 SKS) dan catatan akademik.
   - Aksi penolakan: Formulir penolakan dengan kewajiban mengisi alasan resmi penolakan.
   - Pembatasan server: Admin prodi hanya dapat memverifikasi lowongan yang menargetkan prodinya sendiri.
3. **Rekam Jejak Audit Sistem (Audit Trail):**
   - Tabel `audit_logs` merekam seluruh aksi penting (`create_opportunity`, `update_opportunity`, `verify_opportunity`, `reject_opportunity`) lengkap dengan aktor pengguna, waktu, dan IP address.
   - Panel audit trail dapat dipantau langsung di Dashboard Admin Sistem.
#### Irisan 3 — Profil Mahasiswa & Eligibility Lens Deterministik
1. **Pengelolaan Profil Minimum Mahasiswa (`/mahasiswa/profil`):**
   - Mahasiswa dapat mengelola data NIM, semester aktif (1–14), SKS kumulatif lulus (0–160), IPK (0.00–4.00), dan status kemahasiswaan (`aktif`/`cuti`/`lulus`).
   - Keamanan: Mahasiswa hanya dapat mengubah profilnya sendiri (Gate `manage-own-profile`).
2. **Kumpulan Aturan Akademik Prodi (`/admin-prodi/aturan` & `/admin-prodi/aturan/baru`):**
   - Admin prodi dapat mengesahkan versi aturan akademik baru (`sks_minimum`, `semester_minimum`, `gpa_minimum`, `academic_status`).
   - Penetapan versi baru otomatis mengarsipkan versi aktif sebelumnya tanpa merusak rekam jejak historis evaluasi lama.
3. **Mesin Evaluasi Deterministik Backend (`EligibilityLensEngine`):**
   - Diimplementasikan murni sebagai fungsi deterministik PHP di backend (bukan prompt Gemini).
   - Menghasilkan status per butir syarat: `pass`, `fail`, atau `unknown` dengan penjelasan alasan terperinci.
   - Menghasilkan status keseluruhan:
     - `eligible_on_record`: Seluruh syarat wajib lulus.
     - `not_eligible_on_record`: Minimal satu syarat wajib gagal (misal SKS belum cukup, disertai info jumlah SKS yang kurang).
     - `needs_confirmation`: Data mahasiswa belum lengkap atau aturan prodi belum disahkan.
4. **Riwayat Evaluasi Historis (`/mahasiswa/evaluasi`):**
   - Merekam snapshot nilai profil mahasiswa dan versi aturan saat evaluasi dijalankan.
   - Evaluasi baru tidak pernah menimpa catatan historis sebelumnya.
5. **Pengujian Otomatis (Automated Tests):**
   - **26 tests, 135 assertions (100% lolos)** mencakup validasi profil mahasiswa, logika mesin evaluasi (pass/fail/unknown), integritas riwayat historis, penetapan versi aturan prodi, dan pencegahan akses ilegal.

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
