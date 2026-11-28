# MAGANGNUSA 🇮🇩
### Platform Standarisasi Ekuivalensi 20 SKS MBKM Berintegritas Kriptografis SHA-256 & Tata Kelola Insentif Fiskal PMK 128/2019

[![Laravel](https://img.shields.io/badge/Laravel-13.17-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Livewire](https://img.shields.io/badge/Livewire-v4.4-FB70A9?style=for-the-badge&logo=livewire&logoColor=white)](https://livewire.laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![PHPUnit](https://img.shields.io/badge/PHPUnit-88_Tests_Passed_(100%25)-44CC11?style=for-the-badge&logo=php&logoColor=white)](https://phpunit.de)
[![Security](https://img.shields.io/badge/Cryptography-SHA--256_Tamper--Proof-blue?style=for-the-badge&logo=auth0&logoColor=white)](#)
[![Regulation](https://img.shields.io/badge/Compliance-PMK_128%2F2019_%7C_SN--Dikti-amber?style=for-the-badge)](#)

---

## 🌐 Akses Demonstrasi Live & Dokumen Resmi

- **Live Public URL (Cloudflare Tunnel):** [https://giant-curves-fare-transport.trycloudflare.com](https://giant-curves-fare-transport.trycloudflare.com)
- **Interactive Pitch Deck Dewan Juri:** [https://giant-curves-fare-transport.trycloudflare.com/presentasi](https://giant-curves-fare-transport.trycloudflare.com/presentasi) *(Navigasi: Tombol Panah `←` / `→`, Spasi, atau `F` untuk Fullscreen)*
- **PRD Master As-Built & Audit Sistem (v3.0):** [`PRD_MAGANGNUSA.md`](PRD_MAGANGNUSA.md) · [**Unduh PDF Resmi (15 Halaman A4)**](PRD_MAGANGNUSA.pdf)
- **Whitepaper & Proposal Teknis:** [`WHITEPAPER_PROPOSAL_TEKNIS_MAGANGNUSA.md`](WHITEPAPER_PROPOSAL_TEKNIS_MAGANGNUSA.md)

---

## 1. Latar Belakang & Nilai Inovasi

Program Merdeka Belajar Kampus Merdeka (MBKM) magang mandiri sering terhambat oleh **tiga kendala sistemik**:
1. **Tragedi Konversi SKS:** Mahasiswa magang 6 bulan namun saat kembali ke kampus hanya diakui sebagian SKS karena tiadanya audit beban 960 jam objektif dan pemetaan CPL transparan.
2. **Insentif Pajak Tidak Terserap:** Pemerintah menerbitkan insentif *Super Tax Deduction* 200% melalui **PMK No. 128/PMK.010/2019**, namun pemanfaatannya oleh mitra industri masih kurang dari 1% akibat ketiadaan berkas *compliance dossier* terstandar KPP.
3. **Birokrasi Silo & Resiko Pemalsuan Nilai:** Rekap nilai manual rentan manipulasi dan proses verifikasi memakan waktu 3–4 minggu.

**MAGANGNUSA** memecahkan masalah ini dengan **Protokol 5-Gate Lifecycle** yang mengintegrasikan pengesahan legal, audit beban kerja riil, kriptografi integritas data, dan ekspor dataset siap pakai ke PDDikti Kemendikbudristek.

---

## 2. Protokol Siklus Hidup: The 5-Gate Lifecycle

```mermaid
flowchart LR
    G1["Gate 01<br/>Eligibility Lens<br/>(Audit Akademik)"] -->|Memenuhi Syarat| G2["Gate 02<br/>Mitra & Peluang<br/>(20 SKS Verified)"]
    G2 -->|Offering Letter| G3["Gate 03<br/>Surat Tugas Sah<br/>(Segel SHA-256)"]
    G3 -->|Aktivasi Logbook| G4["Gate 04<br/>Logbook 960 Jam<br/>(Rating & CPL)"]
    G4 -->|Kolokium Akhir| G5["Gate 05<br/>Closing Loop<br/>(Transkrip 20 SKS)"]
    G5 --> OUT1["PDDikti Feeder CSV"]
    G5 --> OUT2["SIAKAD REST API JSON"]
    G5 --> OUT3["Dossier PMK 128 Pajak"]
```

1. **Gate 01 — Eligibility Lens (Audit Pra-Lamaran):** Audit otomatis IPK minimum, SKS kumulatif lulus, status semester, dan prasyarat matakuliah prodi.
2. **Gate 02 — Seleksi Mitra & Peluang Terverifikasi 20 SKS:** Kurasi lowongan magang industri dengan silabus proyek yang terpetakan ke bobot 20 SKS.
3. **Gate 03 — Surat Tugas Sah (Segel SHA-256):** Pengesahan DPL melalui *Magic Link*, penerbitan nomor SK resmi, dan pembubuhan segel kriptografis anti-tamper.
4. **Gate 04 — Smart Schedule & Logbook 960 Jam:** 24 minggu kerja riil (40 jam/minggu), rating 1–5 bintang mentor industri, validasi CPL berkala, dan dossier kepatuhan PMK 128.
5. **Gate 05 — Evaluasi 360° & Transkrip 20 SKS Resmi:** Pembobotan nilai ($60\% \text{ Mentor} + 40\% \text{ Dosen}$), penerbitan transkrip 5 paket matakuliah konversi, dan ekspor PDDikti Feeder & SIAKAD REST API.

---

## 3. Fitur Unggulan Sistem

- 🛡️ **Segel Kriptografis SHA-256 & Merkle-like Hash Chaining:** Menjamin keaslian Surat Tugas (*Gate 03*) dan Transkrip MBKM 20 SKS (*Gate 05*) diakui di bawah standar UU ITE No. 11/2008 & PP 71/2019.
- 💰 **Kalkulator & Dossier Pajak PMK 128/2019:** Menghasilkan dossier pemagangan otomatis yang dapat menghemat kas pajak PPh Badan mitra industri hingga **Rp 26.400.000,- per mahasiswa magang**.
- 📥 **Interoperabilitas Nasional (PDDikti & SIAKAD):**
  - **PDDikti Neo Feeder:** Ekspor CSV ber-BOM UTF-8 siap unggah ke Feeder Dikti.
  - **SIAKAD Enterprise:** Endpoint REST API JSON berotentikasi HMAC SHA-256.
- 🏛️ **Arsitektur Multi-Kampus Dinamis (`<x-academic-letterhead>`):** Adaptasi kop surat dan legalitas otomatis antara **Institut Teknologi Bandung (STEI ITB)** dan **UIN Sultan Syarif Kasim Riau (FST)**.
- 🔍 **Pojok Verifikasi Publik 2-in-1:** Widget verifikasi instan di beranda dengan tombol *1-Click Test Pills* untuk memeriksa Surat Tugas dan Transkrip Resmi.
- ⚡ **Demo Role Switcher Terapung:** Panel pengalih peran 1-klik tanpa perlu mengetik kata sandi (*Zero Password Friction*).

---

## 4. Matriks Pengujian & Jaminan Mutu (*Quality Assurance*)

Aplikasi diverifikasi melalui **88 Feature & Unit Tests** dengan status **100% Hijau**:

```text
PASS  Tests\Feature\AuthAndRoleAccessTest
PASS  Tests\Feature\ItbInternshipWorkflowTest
PASS  Tests\Feature\InternshipLogbookAndScheduleTest
PASS  Tests\Feature\InternshipFinalEvaluationAndGradeConversionTest
PASS  Tests\Feature\MockIntegrationAndTelemetryTest

Tests:    88 passed (535 assertions)
Status:   100% Green (Zero Regression)
```

---

## 5. Panduan Instalasi Lokal (*Quickstart*)

### Prasyarat
- PHP $\ge$ 8.2 (ekstensi `sqlite3`, `mbstring`, `openssl`, `curl`)
- Composer $\ge$ 2.x
- Node.js $\ge$ 18.x & NPM

### Langkah Instalasi
```bash
# 1. Clone repositori
git clone https://github.com/msalubis1125/magangnusa_radarkampus.git
cd magangnusa_radarkampus

# 2. Pasang dependensi PHP dan Node.js
composer install
npm install

# 3. Konfigurasi Environment
cp .env.example .env
php artisan key:generate

# 4. Migrasi & Isi Database Demo
php artisan migrate:fresh --seed

# 5. Kompilasi Aset Frontend
npm run build

# 6. Jalankan Server Lokal
php artisan serve
```

Aplikasi siap diakses di `http://127.0.0.1:8000`.

---

## 6. Akun Demonstrasi (Demo Credentials)

Gunakan **Demo Role Switcher** di bagian bawah halaman untuk berpindah peran secara instan, atau gunakan kredensial berikut (kata sandi sama untuk semua: `password`):

| Peran Pengguna | Email Utama (Ekosistem ITB) | Email Pendamping (UIN Suska / Demo) | Fokus Skenario |
|---|---|---|---|
| **Mahasiswa** | `13521001@mahasiswa.itb.ac.id` | `mahasiswa@demo.magangnusa.id` | Logbook 960 Jam & Transkrip 20 SKS |
| **Mitra Industri** | `hr@tekno-nusantara.example.id` | `perusahaan@demo.magangnusa.id` | Seleksi, Evaluasi 360° & Return Offer |
| **Dosen Pembimbing** | `pembimbing@itb.ac.id` | — | Surat Tugas, Validasi CPL & Transkrip |
| **Admin Prodi** | `prodi-stei@itb.ac.id` | `adminprodi@demo.magangnusa.id` | Rule Sets & Ekstraksi Kurikulum AI |
| **Admin Sistem** | `admin@itb.ac.id` | `admin@demo.magangnusa.id` | Cockpit Governance & Telemetri API |

---

## 7. Lisensi & Hak Cipta

Dikembangkan untuk **Kompetisi Inovasi Teknologi & Tata Kelola Pendidikan Tinggi 2026**.  
Seluruh hak cipta dilindungi undang-undang.
