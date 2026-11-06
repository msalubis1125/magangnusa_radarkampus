# MAGANGNUSA — Spesifikasi Eksekusi MVP (Irisan 0 s/d Irisan 5 Lengkap)

Platform Jalur Pengalaman Industri Mahasiswa.  
Pilot: **Program Studi Sistem Informasi, Universitas Islam Negeri Sultan Syarif Kasim Riau**.  
Dokumen Acuan: `MAGANGNUSA_Spesifikasi_Eksekusi_MVP.md`.

---

## 1. Ikhtisar & Cakupan Aplikasi

Aplikasi dibangun menggunakan **Laravel 13, Blade, Livewire 4, dan Tailwind CSS v4**.

### Seluruh Irisan Telah Selesai Diimplementasikan:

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
3. **Rekam Jejak Audit Sistem (Audit Trail):**
   - Tabel `audit_logs` merekam seluruh aksi penting (`create_opportunity`, `update_opportunity`, `verify_opportunity`, `reject_opportunity`, `application_logged`, `ai_rule_draft_extracted`, `approve_rule_set`) lengkap dengan aktor pengguna, waktu, dan IP address.

#### Irisan 3 — Profil Mahasiswa & Eligibility Lens Deterministik
1. **Pengelolaan Profil Minimum Mahasiswa (`/mahasiswa/profil`):**
   - Mahasiswa dapat mengelola data NIM, semester aktif (1–14), SKS kumulatif lulus (0–160), IPK (0.00–4.00), dan status kemahasiswaan (`aktif`/`cuti`/`lulus`).
2. **Kumpulan Aturan Akademik Prodi (`/admin-prodi/aturan` & `/admin-prodi/aturan/baru`):**
   - Admin prodi dapat mengesahkan versi aturan akademik baru (`sks_minimum`, `semester_minimum`, `gpa_minimum`, `academic_status`).
3. **Mesin Evaluasi Deterministik Backend (`EligibilityLensEngine`):**
   - Murni fungsi deterministik PHP di backend (bukan prompt AI tidak menentu).
   - Menghasilkan status per butir syarat: `pass`, `fail`, atau `unknown` dengan penjelasan alasan terperinci.
   - Menghasilkan status keseluruhan: `eligible_on_record`, `not_eligible_on_record`, `needs_confirmation`.
4. **Riwayat Evaluasi Historis (`/mahasiswa/evaluasi`):**
   - Merekam snapshot nilai profil mahasiswa dan versi aturan saat evaluasi dijalankan tanpa menimpa catatan historis.

#### Irisan 4 — Alur Tindak Lanjut (Apply & Track)
1. **Bookmark & Peluang Tersimpan (`/mahasiswa/lamaran`):**
   - Mahasiswa dapat menyimpan/bookmark peluang magang menarik langsung dari halaman detail atau katalog.
2. **Log Mandiri Pelacakan Status Lamaran (`ApplicationLog`):**
   - Mahasiswa mencatat tindak lanjut proses pendaftarannya di kanal mitra: `belum_melamar`, `dicatat_mahasiswa`, `proses`, `selesai`.
   - Merekam tanggal submit, nomor registrasi/tiket pendaftaran di portal mitra, dan catatan pribadi.
   - Tampilan banner kepatuhan: "Pencatatan ini merupakan log mandiri mahasiswa dan tidak menggantikan proses pendaftaran di portal resmi mitra."
3. **Pantauan Minat Mahasiswa di Dashboard Admin Prodi:**
   - Rekapitulasi agregat mahasiswa prodi yang telah submit, sedang tahap seleksi/interview, dan terkonfirmasi.
   - Tabel aktivitas pelacakan mahasiswa prodi secara transparan.

#### Irisan 5 — Gemini AI Adapter & Human-in-the-Loop Review
1. **Service Adapter Gemini (`GeminiRuleExtractorService`):**
   - Mengekstrak kandidat aturan akademik dari naskah pedoman MBKM atau dokumen kerja sama (PKS).
   - Menyimpan `GEMINI_API_KEY` aman di server environment (tidak pernah diekspos ke frontend).
   - Mendukung input teks kutipan langsung maupun unggahan berkas panduan (`.txt`, `.md`).
   - Dilengkapi **Heuristic Deterministic Fallback**: jika API key kosong atau luring tanpa internet, parser kata kunci cerdas mengekstrak aturan secara lokal tanpa kegagalan.
2. **Draft-Only Safety Guarantee:**
   - Ekstraksi AI **TIDAK PERNAH** langsung mengesahkan atau memublikasikan aturan.
   - Seluruh hasil ekstraksi AI disimpan dengan status `draf` dan `approved_by_user_id = null`.
3. **Human-in-the-Loop Review Interface (`/admin-prodi/aturan/draf/{id}`):**
   - Tampilan berdampingan (Side-by-side): Dokumen Sumber & Bukti Teks (kiri) vs Formulir Validasi & Koreksi Aturan (kanan).
   - Admin prodi dapat mengoreksi angka SKS, semester, IPK, operator, dan kutipan pasal sebelum menekan tombol **"Sahkan Rule Set (Aktifkan)"**.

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

Aplikasi dapat diakses melalui peramban web di: **http://127.0.0.1:8000**

---

## 4. Kredensial Akun Demo Sintetis

Seluruh akun menggunakan kata sandi yang sama: **`password`**

| Peran | Alamat Email | Nama / Keterangan | Dashboard Tujuan |
|---|---|---|---|
| **Mahasiswa** | `mahasiswa@demo.magangnusa.id` | Fulan Mahasiswa (SI UIN Suska, Sem 5, 94 SKS) | `/mahasiswa/dashboard` |
| **Admin Prodi** | `adminprodi@demo.magangnusa.id` | Dr. Ahmad Pengelola, M.Kom (SI UIN Suska) | `/admin-prodi/dashboard` |
| **Perusahaan** | `perusahaan@demo.magangnusa.id` | Budi Santoso (PT Teknologi Nusantara Solusi) | `/perusahaan/dashboard` |
| **Admin Sistem** | `admin@demo.magangnusa.id` | Administrator Platform MAGANGNUSA | `/admin-sistem/dashboard` |

> **Tips Evaluator:** Pada halaman login (`/login`), terdapat tombol **1-Click Masuk Akun Demo** yang memungkinkan login instan ke peran mana pun tanpa perlu mengetik kredensial secara manual.

---

## 5. Menjalankan Pengujian Otomatis (Automated Tests)

Untuk memvalidasi integritas pengalihan rute, autentikasi, aturan akses server-side, Eligibility Lens deterministik, alur pelacakan lamaran, dan adapter Gemini AI:
```powershell
$env:PATH = "C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64;$env:PATH"
php artisan test
```

Hasil verifikasi:
```text
Pass: 38 tests, 189 assertions (100% passed).
```

---

## 6. Prinsip Penanganan Status Sesuai Spesifikasi MVP

Aplikasi secara ketat memisahkan lima kelompok status (tidak digabung menjadi sekadar label "terverifikasi"):
1. **Kerja Sama Institusi:** `terverifikasi`, `belum_diketahui`, `kedaluwarsa`.
2. **Status Peluang:** `aktif`, `ditutup`, `belum_diverifikasi`, `kedaluwarsa`.
3. **Aturan Akademik:** `disahkan`, `belum_lengkap`, `perlu_konfirmasi`.
4. **Kecocokan Mahasiswa (Eligibility Lens):** `memenuhi`, `tidak_memenuhi`, `perlu_konfirmasi`.
5. **Status Lamaran:** `belum_melamar`, `dicatat_mahasiswa`, `proses`, `selesai`.
