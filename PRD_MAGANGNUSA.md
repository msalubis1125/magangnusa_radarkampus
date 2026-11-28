# PRODUCT REQUIREMENTS DOCUMENT (PRD) & MASTER SYSTEM AUDIT
## **MAGANGNUSA — Platform Tata Kelola Magang Industri Terstandarisasi 20 SKS MBKM, Segel Kriptografis SHA-256, & Kepatuhan Fiskal PMK 128/2019**

---

### **Kontrol & Identitas Dokumen**

| Atribut Dokumen | Rincian Spesifikasi Aktual (*As-Built Verified*) |
| :--- | :--- |
| **Nama Produk** | **MAGANGNUSA** (*Platform Nasional Jalur Pengalaman Industri Mahasiswa*) |
| **Versi Dokumen PRD** | **v3.1 — Master As-Built & Verified Post-Audit Edition** |
| **Tanggal Pemutakhiran** | 28 November 2026 |
| **Status Sistem** | *Production-Ready Prototype / Feature-Complete* (**88/88 Automated Tests Lulus — 535 Assertions**) |
| **Repositori Utama** | `https://github.com/msalubis1125/magangnusa_radarkampus` (Branch: `main`) |
| **Stack Teknologi Riil** | PHP `^8.3`, Laravel Framework `^13.17`, Livewire `^4.4`, Tailwind CSS `^4.0.0`, Vite `^8.0.0`, Alpine.js `v3.14.8` (lokal offline), SQLite / Relasional ACID, PHPUnit `^12.5.12` |
| **Cakupan Multi-Kampus** | Institut Teknologi Bandung (`ITB`), UIN Sultan Syarif Kasim Riau (`UIN-SUSKA`), & Politeknik Simulasi (`POLI-SINTETIK`) |

> [!IMPORTANT]
> Dokumen PRD ini disusun melalui inspeksi langsung terhadap seluruh kode sumber aktual di repositori proyek (`composer.json`, `routes/web.php`, `routes/api.php`, 18 Model Eloquent, 7 Domain Services, 16 Controllers, 19 Migrasi, dan 14 File Test) sehingga berfungsi ganda sebagai **Spesifikasi Produk Tunggal (*Single Source of Truth*)** dan **Instrumen Pemeriksaan Detail Sistem (*System Audit Reference*)**.

---

## 1. Visi Produk, Permasalahan Inti, & Sasaran Keberhasilan

### 1.1. Latar Belakang Masalah (*Problem Statement*)
Pelaksanaan magang industri mandiri dalam skema Merdeka Belajar Kampus Merdeka (MBKM) menghadapi tiga hambatan struktural:
1. **Ketidakpastian Konversi 20 SKS:** Mahasiswa menjalani magang 1 semester (6 bulan), namun saat kembali ke kampus sering gagal mendapatkan pengakuan 20 SKS penuh akibat ketiadaan bukti beban 960 jam kerja yang terukur dan validasi Capaian Pembelajaran Lulusan (CPL) berkala.
2. **Rendahnya Serapan Insentif Pajak Korporasi (PMK 128/2019):** Mitra industri berhak atas *Super Tax Deduction* hingga 200% dari biaya pemagangan, tetapi terkendala ketiadaan *compliance dossier* terstruktur yang siap diaudit Kantor Pelayanan Pajak (KPP).
3. **Silo Administrasi & Kerentanan Dokumen Statis:** Surat tugas, logbook, dan nilai akhir masih dipertukarkan melalui berkas manual/PDF biasa tanpa segel integritas kriptografis serta belum siap diimpor langsung ke **PDDikti Neo Feeder** maupun **SIAKAD** perguruan tinggi.

### 1.2. Sasaran & Metrik Keberhasilan Produk (*Key Objectives*)
- **Kepastian Pra-Lamaran (*Zero Blind-Apply*):** Mahasiswa dapat memeriksa kelayakan akademik secara deterministik terhadap aturan resmi program studi sebelum melamar (*Gate 01*).
- **Ketertutupan Siklus (*Closed-Loop 5-Gate Governance*):** Tidak ada lompatan status ilegal dari pendaftaran hingga penerbitan transkrip 20 SKS (*Gate 01* s.d. *Gate 05*).
- **Integritas Bukti Hukum (*Tamper-Evident*):** Setiap surat tugas, entri logbook, nilai mata kuliah konversi, transkrip resmi, dan log audit memiliki segel hash `SHA-256`.
- **Interoperabilitas Mesin-ke-Mesin:** Ekspor instan berformat CSV ber-BOM UTF-8 untuk PDDikti Feeder dan JSON untuk integrasi SIAKAD kampus.

---

## 2. Landasan Hukum & Kepatuhan 4 Regulasi Nasional

| Instrumen Regulasi | Klausul / Standar Acuan | Implementasi Konkret pada MAGANGNUSA |
| :--- | :--- | :--- |
| **Permendikbud RI No. 3 Tahun 2020** (SN-Dikti) | Beban belajar 20 SKS setara $\ge 900$ jam kegiatan praktik/magang terstruktur per semester. | Standar **24 minggu $\times$ 40 jam/minggu = 960 jam kerja riil** pada `InternshipLogbookService`, dipetakan ke 5 mata kuliah ekuivalensi (total tepat **20 SKS**). |
| **PMK RI No. 128/PMK.010/2019** | Pengurangan penghasilan bruto hingga **200%** (*Super Tax Deduction*) bagi industri penyelenggara pemagangan terverifikasi. | Indikator kelayakan fiskal (`approved_hours >= 800`), pencetakan otomatis **Dossier Kepatuhan 960 Jam**, dan simulasi penghematan PPh Badan (22% $\times$ Rp 120 Juta = **Rp 26.400.000/mahasiswa**). |
| **UU ITE No. 11/2008 & PP No. 71/2019** | Keabsahan dokumen elektronik mensyaratkan keutuhan (*integrity*) dan keterlacakan (*auditability*). | Segel `SHA-256` terikat `APP_KEY` pada Surat Tugas, Logbook, Transkrip 20 SKS, dan tabel `audit_logs` (*append-only*), serta portal verifikasi publik tanpa login. |
| **UU PDP No. 27 Tahun 2022** | Pembatasan akses berbasis kebutuhan (*Need-to-Know*) dan pelindungan data pribadi subjek data. | Isolasi data lintas kampus/perusahaan berbasis `EnsureRole` + `Membership`, akses dosen menggunakan *verification token* unik, dan pemisahan syarat akademik kampus dari syarat rekrutmen mitra. |

---

## 3. Arsitektur Sistem & Topologi Lapisan (*As-Built Architecture*)

```mermaid
flowchart TD
    subgraph PRESENTATION["1. Presentation & UI Layer"]
        BLADE["Blade Views + Tailwind CSS v4"]
        LW["Livewire 4.4 Reactive Catalog (OpportunityCatalog)"]
        DECK["Standalone Pitch Deck 9-Slide (Alpine.js v3.14.8 Lokal)"]
        SWITCH["1-Click Demo Role Switcher & Dual-Mode Public Verifier"]
    end

    subgraph SECURITY["2. Routing, Auth, & Access Control"]
        WEB["Web Routes (routes/web.php)"]
        API["REST API Routes (routes/api.php)"]
        RBAC["Middleware EnsureRole + Active Membership Scoping"]
        TOKEN["Cryptographic Magic Link Token (verification_token)"]
    end

    subgraph CONTROLLERS["3. HTTP Controller Layer (16 Controllers)"]
        C_PUB["HomeController & OpportunityController"]
        C_STU["Student: Profile, Application, Logbook Controllers"]
        C_CMP["Company: Profile, Opportunity, Applicant, Logbook Controllers"]
        C_PRO["AdminProdi: Rule & Verification Controllers"]
        C_ACA["Academic: SupervisorApprovalController"]
        C_SYS["Dashboard, IntegrationConsole, & Api MockIntegration"]
    end

    subgraph SERVICES["4. Core Domain Services (7 Engines)"]
        S_ELIG["EligibilityLensEngine (Gate 01)"]
        S_REC["RecommendationService (Multi-Criteria Match)"]
        S_EXTR["GeminiRuleExtractorService + Offline Regex Fallback"]
        S_SCHED["GeminiInternshipSchedulerService + 5-Phase Fallback"]
        S_LOG["InternshipLogbookService (960 Hours & SHA-256)"]
        S_CONV["AcademicConversionService (60% NM + 40% ND -> 20 SKS)"]
        S_AUD["AuditService (Tamper-Evident Ledger)"]
    end

    subgraph DATA["5. Persistence & Interoperability"]
        DB[("SQLite / RDBMS (18 Eloquent Models + Pivot)")]
        EXT_GEMINI["Google Gemini REST API (Optional Online Mode)"]
        EXPORT["Exports: PDDikti CSV (UTF-8 BOM) & SIAKAD JSON"]
    end

    PRESENTATION --> SECURITY --> CONTROLLERS --> SERVICES --> DATA
    S_EXTR -.-> EXT_GEMINI
    S_SCHED -.-> EXT_GEMINI
    C_ACA --> EXPORT
```

---

## 4. Matriks Aktor, RBAC, & Kredensial Demo Aktual

### 4.1. Matriks 6 Entitas Peran Pengguna

| Kode Role (`users.role`) | Entitas Aktor | Mekanisme Isolasi Akses (*Trust Scope*) | Halaman Utama |
| :--- | :--- | :--- | :--- |
| `mahasiswa` | Mahasiswa (ITB / UIN Suska) | Middleware `auth`, `role:mahasiswa`; hanya mengakses `StudentProfile`, `SavedOpportunity`, `ApplicationLog`, dan `InternshipLogbook` miliknya sendiri (`user_id = Auth::id()`). | `/mahasiswa/dashboard` |
| `perusahaan` | Mentor / HR Mitra Industri | Middleware `auth`, `role:perusahaan`; diisolasi melalui `activeMembership->company_id` (akses lowongan/pelamar perusahaan lain ditolak `HTTP 403`). | `/perusahaan/dashboard` |
| `dosen_pembimbing` | Dosen Pembimbing Lapangan (DPL) | Login peran `dosen_pembimbing` atau akses *Magic Link* berbasis `verification_token` unik pada berkas mahasiswa bimbingannya. | `/dosen/logbook/{token}` |
| `admin_prodi` | Koordinator MBKM / Kaprodi | Middleware `auth`, `role:admin_prodi`; diisolasi melalui `activeMembership->program_id` & `institution_id`. | `/admin-prodi/dashboard` |
| `admin_sistem` | Administrator Platform & Auditor | Middleware `auth`, `role:admin_sistem` (atau pintu cepat `/evaluator/konsol-integrasi`); visibilitas agregat lintas kampus, telemetri, dan konsol simulasi API. | `/admin-sistem/dashboard` |
| *(Tamu / Publik)* | Calon Pengguna, Juri, Asesor Dikti/KPP | Tanpa login: akses beranda, katalog `/peluang`, slide `/presentasi`, serta verifikasi keaslian Surat Tugas & Transkrip 20 SKS via token/nomor/hash. | `/` & `/peluang` |

### 4.2. Kredensial Akun Demo Resmi (`database/seeders/MagangNusaDemoSeeder.php` & `app/Http/Controllers/Auth/LoginController.php`)

Seluruh akun demo menggunakan kata sandi: **`password`**

| Peran Demo Switcher | Email Utama (Ekosistem ITB) | Email Pendamping (Ekosistem UIN Suska / Legacy) | Institusi / Organisasi |
| :--- | :--- | :--- | :--- |
| **Mahasiswa** (`mahasiswa`) | `13521001@mahasiswa.itb.ac.id` (Ahmad Fauzan — NIM `13521001`) | `mahasiswa@demo.magangnusa.id` (Fulan Mahasiswa — NIM `12250110001`) | STEI ITB / FST UIN Suska Riau |
| **Mitra Industri** (`perusahaan`) | `hr@tekno-nusantara.example.id` (Budi Santoso) | `perusahaan@demo.magangnusa.id` | PT Teknologi Nusantara Solusi |
| **Dosen Pembimbing** (`dosen`) | `pembimbing@itb.ac.id` (Dr. Eng. Dosen Pembimbing) | — | STEI ITB |
| **Admin Prodi** (`admin_prodi`) | `prodi-stei@itb.ac.id` (Koordinator Magang STEI ITB) | `adminprodi@demo.magangnusa.id` (Dr. Ahmad Pengelola) | Teknik Informatika ITB / SI UIN Suska |
| **Admin Sistem** (`admin_sistem`) | `admin@itb.ac.id` | `admin@demo.magangnusa.id` | Platform Governance MAGANGNUSA |

---

## 5. Protokol Siklus Hidup 5-Gate & Mesin Status (*State Machines*)

### 5.1. Alur Ketat 5 Gerbang (*5-Gate Lifecycle Invariants*)
1. **Gate 01 — Eligibility Lens:** Evaluasi pra-lamaran terhadap `AcademicRuleSet` berstatus `disahkan`. Menghasilkan snapshot permanen tanpa memblokir paksa pencatatan mandiri, namun memberi transparansi deterministik (`memenuhi`, `tidak_memenuhi`, `perlu_konfirmasi`).
2. **Gate 02 — Kurasi Peluang & Seleksi Mitra:** Lowongan dipublikasikan mitra, diverifikasi bobot SKS-nya oleh Admin Prodi (`opportunity_programs.verification_status`), dilamar mahasiswa, dan diseleksi mitra hingga berstatus `diterima` (memicu *Gemini Internship Scheduler* 24 minggu).
3. **Gate 03 — Pengesahan Dosen & Surat Tugas Resmi:** Dosen Pembimbing menyetujui lamaran yang telah diterima mitra, menerbitkan `official_letter_number` dan `digital_seal_sha256`, serta mengubah status menjadi `disetujui_dosen`.
4. **Gate 04 — Logbook 960 Jam & Validasi Ganda:** Mahasiswa mencatat aktivitas mingguan (1–40 jam/minggu, 24 minggu), disetujui Mentor Industri (rating 1–5 bintang) dan divalidasi CPL oleh Dosen Pembimbing, menghasilkan Dossier Fiskal PMK 128/2019.
5. **Gate 05 — Closing the Loop (Evaluasi 360° & Transkrip 20 SKS):** Mentor mengisi rubrik 4 dimensi ($NM$, bobot 60%) + status *Return Offer*, lalu Dosen mengisi rubrik 3 dimensi ($ND$, bobot 40%) dan mengesahkan nilai akhir ($NA$), memicu pembangkitan otomatis 5 mata kuliah (20 SKS), nomor transkrip, segel `transcript_seal_sha256`, serta akses ekspor CSV PDDikti & JSON SIAKAD.

### 5.2. Diagram Mesin Status `ApplicationLog`

```mermaid
stateDiagram-v2
    [*] --> diajukan : Mahasiswa Lamar Langsung (applyDirect)
    [*] --> dicatat_mahasiswa : Mahasiswa Catat Mandiri (logApplication)
    diajukan --> dalam_review : Mitra Review Berkas
    dalam_review --> wawancara : Mitra Jadwalkan Wawancara
    diajukan --> wawancara : Fast-Track Wawancara
    dalam_review --> ditolak : Tidak Lolos Seleksi
    wawancara --> ditolak : Tidak Lolos Wawancara
    diajukan --> diterima : Mitra Terima / API Issue LoA
    dalam_review --> diterima : Mitra Terima Kandidat
    wawancara --> diterima : Lolos Wawancara + Generate AI Schedule 24 Minggu
    diterima --> disetujui_dosen : Gate 03 Dosen Sahkan Surat Tugas + Segel SHA-256
    disetujui_dosen --> selesai : Gate 05 Dosen Finalisasi Transkrip 20 SKS / Sync SIAKAD
```

### 5.3. Diagram Mesin Status Ganda `InternshipLogbook` & `InternshipFinalEvaluation`

```mermaid
stateDiagram-v2
    state "Alur Entri Logbook Mingguan (Gate 04)" as LOGBOOK {
        [*] --> Mentor_Pending : Mahasiswa Simpan Logbook + Hash Awal
        Mentor_Pending --> Revision_Requested : Mentor Minta Revisi
        Revision_Requested --> Mentor_Approved : Perbaikan Disetujui Mentor
        Mentor_Pending --> Mentor_Approved : Mentor Setujui (1-5 Bintang) + Re-Seal SHA-256
        Mentor_Approved --> Supervisor_Validated : Dosen Validasi CPL + Segel Final SHA-256
    }

    state "Alur Evaluasi Akhir & Transkrip (Gate 05)" as EVAL {
        [*] --> draft : Inisialisasi
        draft --> submitted_mentor : Mentor Submit 4 Skor (60% NM) + Golden Ticket
        submitted_mentor --> finalized : Dosen Submit 3 Skor (40% ND) -> Terbit 5 MK (20 SKS) & Segel Transkrip
    }
```

---

## 6. Spesifikasi Kebutuhan Fungsional Lengkap (`FR-01` s.d. `FR-35`)

### 6.1. Modul Publik, Katalog, Presentasi, & Verifikasi Dokumen
| Kode | Nama Fitur | Rute & Handler | Input, Proses Inti, & Kriteria Keberhasilan |
| :--- | :--- | :--- | :--- |
| **FR-01** | Beranda Ekosistem Nasional & Statistik Real-Time | `GET /` (`HomeController@index`) | Menampilkan metrik lowongan aktif, mitra terverifikasi, kampus terhubung, peta sebaran GIS (Leaflet), dan sampel dokumen terverifikasi (`$sampleVerifiedLetter`, `$sampleVerifiedTranscript`). |
| **FR-02** | Pojok Verifikasi Publik Dual-Mode (2-in-1) + 1-Click Test Pills | `GET /` (`resources/views/home.blade.php`) | Tab Alpine.js beralih antara **Surat Tugas (Gate 03)** dan **Transkrip 20 SKS (Gate 05)** lengkap dengan tombol *Uji Sampel 1-Klik* yang mengisi otomatis nomor SK, nomor transkrip, atau hash SHA-256. |
| **FR-03** | Verifikasi Publik Surat Tugas Magang | `POST /verifikasi-surat` & `GET /surat-tugas/{token}` (`SupervisorApprovalController`) | Mencari berdasarkan `verification_token`, `official_letter_number`, atau `digital_seal_sha256`. Menampilkan Surat Tugas berkop dinamis kampus, QR Code, jadwal 24 minggu, dan segel SHA-256. |
| **FR-04** | Verifikasi Publik Transkrip Resmi MBKM 20 SKS | `POST /verifikasi-transkrip` & `GET /transkrip/resmi/{token}` (`SupervisorApprovalController`) | Mencari berdasarkan `official_transcript_number` atau `transcript_seal_sha256`. Jika `finalized`, merender lembar transkrip 5 mata kuliah (20 SKS) siap cetak A4; jika belum, menampilkan status evaluasi berjalan. |
| **FR-05** | Ekspor Dataset PDDikti Neo Feeder (CSV UTF-8 BOM) | `GET /transkrip/resmi/{token}/export/pddikti` (`SupervisorApprovalController@exportPddikti`) | Stream file `pddikti_feeder_mbkm_{nim}.csv` dengan byte pembuka `\xEF\xBB\xBF` (kompatibel Excel Windows) berisi 18 kolom standar Feeder Dikti untuk ke-5 mata kuliah konversi. Menolak dengan `HTTP 404` bila belum `finalized`. |
| **FR-06** | Ekspor Payload Interoperabilitas SIAKAD (JSON + HMAC) | `GET /transkrip/resmi/{token}/export/siakad` (`SupervisorApprovalController@exportSiakad`) | Mengunduh berkas `siakad_transkrip_20sks_{nim}.json` terstruktur (`api_version: 1.0-siakad-mbkm`) ber-header `X-MagangNusa-Signature` (HMAC-SHA256), memuat skor 360°, 5 mata kuliah ber-`integrity_hash`, dan blok `cryptographic_verification`. |
| **FR-07** | Katalog Lowongan Reaktif Livewire & Filter Multi-Dimensi | `GET /peluang` (`App\Livewire\OpportunityCatalog`) | Pencarian kata kunci real-time, filter `work_mode` (`wfo`, `wfh`, `hybrid`), filter program studi & lintas jurusan (`is_all_majors`), serta filter status kemitraan perusahaan tanpa reload penuh. |
| **FR-08** | Halaman Detail Peluang & Pemisahan Status Transparan | `GET /peluang/{id}` (`OpportunityController@show`) | Menampilkan deskripsi, kuota, tenggat, koordinat lokasi, `employer_requirements`, status kerja sama institusi secara terpisah dari status verifikasi prodi, dan widget *Eligibility Lens*. |
| **FR-09** | Slide Deck Presentasi Interaktif Dewan Juri | `GET /presentasi` (`resources/views/presentation/index.blade.php`) | 9 slide interaktif berbasis `public/js/alpine.min.js` lokal + aturan `[x-cloak]`, navigasi tombol panah/spasi, mode layar penuh (`F`), kalkulator PMK 128, dan QR Code demo publik. |
| **FR-10** | Autentikasi, Proteksi Akun Nonaktif, & 1-Click Demo Switcher | `/login`, `/logout`, `/demo-login/{role}` (`LoginController`) | Login email/password dengan regenerasi session, blokir otomatis bila `is_active = false`, pengalihan ke dashboard sesuai peran, serta panel terapung `<x-demo-role-switcher>` dengan panduan pitch 10 menit. |

### 6.2. Modul Mahasiswa (`role:mahasiswa`)
| Kode | Nama Fitur | Rute & Handler | Input, Proses Inti, & Kriteria Keberhasilan |
| :--- | :--- | :--- | :--- |
| **FR-11** | Dashboard Personal & Rekomendasi Cerdas | `GET /mahasiswa/dashboard` (`DashboardController@mahasiswa`) | Menampilkan ringkasan profil akademik, progres lamaran aktif, pintasan logbook/transkrip, dan hingga 6 rekomendasi peluang terbaik dari `RecommendationService`. |
| **FR-12** | Pengelolaan Profil Akademik & Portofolio Karir | `GET|PUT /mahasiswa/profil` (`StudentProfileController`) | Validasi NIM, prodi, semester ($1\text{–}14$), SKS lulus ($0\text{–}160$), IPK ($0.00\text{–}4.00$), status akademik (`aktif`/`cuti`/`lulus`), domisili, minat karir, serta URL CV/LinkedIn/Portofolio + pencatatan `AuditLog`. |
| **FR-13** | Evaluasi Kelayakan Deterministik (*Gate 01: Eligibility Lens*) | `POST /peluang/{id}/evaluasi` & `GET /mahasiswa/evaluasi` | Menjalankan `EligibilityLensEngine::evaluate()`, menyimpan `EligibilityEvaluation` beserta butir `EligibilityEvaluationItem` dan `profile_snapshot` JSON secara historis (tidak menimpa riwayat lama). |
| **FR-14** | Simpan / Bookmark Peluang Magang | `POST /mahasiswa/peluang/{opportunity}/simpan` | Toggle simpan/hapus pada tabel `saved_opportunities` (unik per `user_id + opportunity_id`). |
| **FR-15** | Lamar Langsung ke Mitra & Pencatatan Lamaran Mandiri | `POST .../lamar-langsung`, `POST|DELETE .../catat-lamaran` (`StudentApplicationController`) | Mengirim lamaran langsung (`status = diajukan`, nomor tiket otomatis) atau mencatat lamaran eksternal (`dicatat_mahasiswa`), dicegah duplikasi oleh *unique index* `(user_id, opportunity_id)`. |
| **FR-16** | Pelacak Pipeline Lamaran (*Application Tracker*) | `GET /mahasiswa/lamaran` | Menampilkan seluruh lamaran beserta status terkini, catatan HR mitra, jadwal wawancara, tautan Surat Tugas sah, progres jam logbook, dan tombol Transkrip 20 SKS. |
| **FR-17** | Pencatatan Logbook Mingguan 960 Jam (*Gate 04*) | `GET /mahasiswa/logbook`, `GET|POST /mahasiswa/lamaran/{id}/logbook` (`StudentLogbookController`) | Input minggu ke-1 s.d. 24, jam kerja ($1\text{–}40$ jam), judul, deskripsi aktivitas, URL artefak (Git/PR/dokumen), dan tag kompetensi; otomatis menetapkan fase milestone dan `hash_sha256` awal. |
| **FR-18** | Cetak Dossier Kepatuhan Pemagangan PMK 128/2019 | `GET /mahasiswa/lamaran/{id}/logbook/cetak` | Merender dokumen A4 berkop kampus dinamis yang memuat rekapitulasi 24 minggu jam kerja terverifikasi beserta segel SHA-256 per entri untuk bukti klaim *Super Tax Deduction* 200%. |
| **FR-19** | Pintasan Transkrip Resmi Mahasiswa | `GET /mahasiswa/lamaran/{id}/transkrip` | Memvalidasi kepemilikan berkas lamaran dan mengarahkan aman ke lembar transkrip resmi bersegel (`transkrip.resmi`). |

### 6.3. Modul Perusahaan / Mitra Industri (`role:perusahaan`)
| Kode | Nama Fitur | Rute & Handler | Input, Proses Inti, & Kriteria Keberhasilan |
| :--- | :--- | :--- | :--- |
| **FR-20** | Dashboard Mitra & Pengaturan Profil Instansi | `GET /perusahaan/dashboard`, `GET|PUT /perusahaan/profil` (`CompanyProfileController`) | Mengelola profil perusahaan, sektor industri, koordinat lokasi/kota, kontak PIC, mode kerja default, jam kerja mingguan (`40` jam), dan metode seleksi. |
| **FR-21** | Siklus Penuh Manajemen Lowongan Magang | `GET|POST /perusahaan/peluang`, `edit`, `update`, `toggle-status`, `perpanjang`, `destroy` (`CompanyOpportunityController`) | CRUD lowongan milik perusahaan sendiri (`HTTP 403` untuk perusahaan lain). Pengubahan substansi lowongan me-reset status verifikasi prodi kembali ke `menunggu` demi integritas akademik. |
| **FR-22** | Seleksi Pelamar & Penjadwalan AI 24 Minggu (*Gate 02*) | `GET /perusahaan/pelamar`, `POST|PATCH /perusahaan/pelamar/{id}/status` (`CompanyApplicantController`) | Mengubah status kandidat (`dalam_review`, `wawancara`, `diterima`, `ditolak`). Saat status `diterima`, membangkitkan `verification_token`, menautkan DPL, dan menjalankan `GeminiInternshipSchedulerService` (5 fase, 960 jam). |
| **FR-23** | Supervisi Logbook Mingguan: Setujui (1–5 Bintang) / Minta Revisi | `GET /perusahaan/pelamar/{appId}/logbook`, `POST .../approve`, `POST .../revisi` (`CompanyLogbookController`) | Mentor menyetujui logbook dengan rating $1\text{–}5$ bintang & umpan balik (memperbarui segel `hash_sha256`), atau meminta revisi (`revision_requested`). |
| **FR-24** | Evaluasi Kinerja Akhir 360° & Golden Ticket (*Gate 05 — 60% NM*) | `GET|POST /perusahaan/pelamar/{appId}/evaluasi` | Mentor menilai 4 dimensi (Teknis 35%, Problem Solving 25%, Disiplin 20%, Komunikasi 20%), memberikan rekomendasi rekrutmen (*Return Offer / Golden Ticket*), dan mengunci skor $NM$ (`submitted_mentor`). |

### 6.4. Modul Dosen Pembimbing Lapangan
| Kode | Nama Fitur | Rute & Handler | Input, Proses Inti, & Kriteria Keberhasilan |
| :--- | :--- | :--- | :--- |
| **FR-25** | Peninjauan & Pengesahan Surat Tugas Magang (*Gate 03*) | `GET|POST /dosen/persetujuan/{token}` (`SupervisorApprovalController`) | Meninjau profil mahasiswa, mitra, dan jadwal AI 24 minggu; menerbitkan nomor surat resmi, membubuhkan `digital_seal_sha256`, dan mengubah status menjadi `disetujui_dosen`. |
| **FR-26** | Supervisi Progres 960 Jam & Validasi CPL Mingguan (*Gate 04*) | `GET /dosen/logbook/{token}`, `POST /dosen/logbook/{token}/{logbookId}/validasi` | Memeriksa metrik ritme jam kerja dan mengunci ketercapaian CPL (`supervisor_status = validated`) beserta segel akhir `hash_sha256` tripartit. |
| **FR-27** | Sidang Evaluasi Akhir & Penerbitan Transkrip 20 SKS (*Gate 05 — 40% ND*) | `GET /dosen/evaluasi/{token}`, `POST /dosen/evaluasi/{token}/sahkan` | Menginput skor Laporan (40%), CPL (35%), dan Logbook (25%), menghitung $NA = 0.60\,NM + 0.40\,ND$, menerbitkan nomor transkrip, segel `transcript_seal_sha256`, dan 5 baris `AcademicGradeConversion` (total 20 SKS). |

### 6.5. Modul Admin Program Studi (`role:admin_prodi`)
| Kode | Nama Fitur | Rute & Handler | Input, Proses Inti, & Kriteria Keberhasilan |
| :--- | :--- | :--- | :--- |
| **FR-28** | Dashboard Akademik Prodi & Antrean Verifikasi Lowongan | `GET /admin-prodi/dashboard`, `GET /admin-prodi/verifikasi`, `GET /admin-prodi/verifikasi/{id}` (`AdminProdiVerificationController`) | Menampilkan lowongan yang menargetkan prodi terkait, difilter berdasarkan status `menunggu`, `disetujui`, atau `ditolak`. |
| **FR-29** | Pengesahan SKS & Penolakan Kurikulum Lowongan | `POST /admin-prodi/verifikasi/{id}/setujui` & `.../tolak` | Menyetujui lowongan dengan penetapan `academic_credits` (standar 20 SKS) atau menolak dengan alasan wajib tercatat di `opportunity_programs` dan `audit_logs`. |
| **FR-30** | Manajemen Manual Kumpulan Aturan Akademik (*Rule Sets*) | `GET /admin-prodi/aturan`, `GET /admin-prodi/aturan/baru`, `POST /admin-prodi/aturan` (`AdminProdiRuleController`) | Membuat versi aturan kelayakan prodi (`sks_minimum`, `semester_minimum`, `gpa_minimum`, `academic_status`) lengkap dengan referensi pasal/pedoman resmi. |
| **FR-31** | Ekstraksi Regulasi AI Gemini & *Human-in-the-Loop Approval* | `GET|POST /admin-prodi/aturan/ekstrak-ai`, `GET /aturan/draf/{id}`, `POST .../sahkan`, `DELETE .../draf/{id}` | Mengekstrak teks pedoman magang menggunakan `GeminiRuleExtractorService` menjadi draf (`status = draf`). Aturan **tidak pernah aktif otomatis** sebelum ditinjau dan disahkan manusia (`status = disahkan`). |

### 6.6. Modul Admin Sistem, Otomasi, & Interoperabilitas API (`role:admin_sistem`)
| Kode | Nama Fitur | Rute & Handler | Input, Proses Inti, & Kriteria Keberhasilan |
| :--- | :--- | :--- | :--- |
| **FR-32** | Executive Governance Cockpit & Matriks Multi-Kampus | `GET /admin-sistem/dashboard` (`DashboardController@adminSistem`) | Menampilkan KPI ekosistem, funnel konversi MBKM, distribusi sektor industri, matriks kemitraan kampus (`ITB`, `UIN-SUSKA`, `POLI-SINTETIK`), dan tabel ledger `audit_logs`. |
| **FR-33** | Konsol Simulasi Integrasi & Pintu Cepat Evaluator | `GET /admin-sistem/integrasi`, `POST .../simulasi`, `GET /evaluator/konsol-integrasi` (`IntegrationConsoleController`) | Menguji transaksi langsung ke gateway SIAKAD, Enterprise ATS, dan PDDikti dengan inspeksi payload JSON dan signature `X-MagangNusa-Signature`. |
| **FR-34** | Gateway REST API Eksternal Terstandarisasi (`v1/mock`) | `GET|POST /api/v1/mock/*` (`Api\MockIntegrationController`) | Menyediakan 5 endpoint JSON bersegel SHA-256 untuk telemetri gateway, verifikasi mahasiswa SIAKAD, penerbitan LoA ATS, pengiriman nilai mentor ATS, dan sinkronisasi KHS SIAKAD. |
| **FR-35** | Pengarsipan Otomatis Lowongan Kedaluwarsa (*CLI Task*) | `php artisan opportunities:archive-expired` (`ArchiveExpiredOpportunities`) | Memindai lowongan `aktif` yang melewati `application_deadline`, mengubah statusnya menjadi `ditutup`, dan mencatat aksi `auto_archive_expired_opportunity` ke `audit_logs`. |

---

## 7. Spesifikasi Mesin Bisnis, Rumus Matematis, & Skema Kriptografi

### 7.1. Formula Evaluasi 360° & Konversi Nilai (`AcademicConversionService`)
1. **Nilai Komposit Mentor Industri ($NM$ — Bobot 60%):**
   $$NM = \text{round}\Big(0.35\,S_{\text{tech}} + 0.25\,S_{\text{prob}} + 0.20\,S_{\text{disc}} + 0.20\,S_{\text{comm}},\ 2\Big)$$
2. **Nilai Komposit Dosen Pembimbing ($ND$ — Bobot 40%):**
   $$ND = \text{round}\Big(0.40\,S_{\text{report}} + 0.35\,S_{\text{cpl}} + 0.25\,S_{\text{logbook}},\ 2\Big)$$
3. **Nilai Akhir Komposit Nasional ($NA$):**
   $$NA = \text{round}\Big(0.60\,NM + 0.40\,ND,\ 2\Big)$$
4. **Skala Konversi Huruf Mutu & Indeks (`InternshipFinalEvaluation::determineGradeLetterAndPoint`):**
   - $NA \ge 80.00 \rightarrow \mathbf{A}\ (4.00)$ — *Sangat Memuaskan (Pujian)*
   - $73.00 \le NA < 80.00 \rightarrow \mathbf{AB}\ (3.50)$ — *Sangat Baik*
   - $65.00 \le NA < 73.00 \rightarrow \mathbf{B}\ (3.00)$ — *Baik*
   - $58.00 \le NA < 65.00 \rightarrow \mathbf{BC}\ (2.50)$ — *Cukup Baik*
   - $50.00 \le NA < 58.00 \rightarrow \mathbf{C}\ (2.00)$ — *Cukup*
   - $40.00 \le NA < 50.00 \rightarrow \mathbf{D}\ (1.00)$ — *Kurang*
   - $NA < 40.00 \rightarrow \mathbf{E}\ (0.00)$ — *Gagal*
5. **Paket 5 Mata Kuliah Ekuivalensi (Total Tepat 20 SKS):**
   - **Kurikulum STEI ITB / Informatika:** `IF4091` (6 SKS), `IF4092` (4 SKS), `IF4093` (3 SKS), `IF4094` (4 SKS), `IF4095` (3 SKS).
   - **Kurikulum Sistem Informasi / UIN Suska Riau:** `SI4091` (6 SKS), `SI4092` (4 SKS), `SI4093` (3 SKS), `SI4094` (4 SKS), `SI4095` (3 SKS).

### 7.2. Algoritma Skor Pencocokan (`RecommendationService`)
- Kesesuaian Program Studi eksplisit: **+45 poin** (atau lowongan Lintas Jurusan `is_all_majors`: **+35 poin**).
- Memenuhi ambang dasar kualifikasi 20 SKS ($\text{Semester} \ge 5 \land \text{SKS} \ge 80 \land \text{IPK} \ge 3.00$): **+25 poin**.
- Kecocokan kata kunci `career_interest` / `notes` terhadap judul, deskripsi, atau industri mitra: **+20 poin**.
- Kecocokan domisili kota / mode kerja fleksibel: **+8 s.d. +15 poin**.
- Skor dibatasi maksimum **98%**, disaring pada ambang $\ge 40$, dan ditandai `is_top_match = true` bila skor $\ge 65$.

### 7.3. Spesifikasi 5 Skema Segel Kriptografis SHA-256 Aktual di Kode Sumber

| Objek Terproteksi | Lokasi Implementasi | Formula Payload Aktual (`hash('sha256', ...)`) |
| :--- | :--- | :--- |
| **1. Surat Tugas Resmi** (`digital_seal_sha256`) | `SupervisorApprovalController@approve` | `id \| official_letter_number \| nim \| opportunity_id \| company_id \| approved_at_iso8601 \| config('app.key')` |
| **2. Entri Logbook Mingguan** (`hash_sha256`) | `InternshipLogbook::computeSha256Seal` | `id \| application_log_id \| week_number \| hours_spent \| mentor_status \| mentor_rating \| supervisor_status \| config('app.key')` |
| **3. Transkrip Resmi 20 SKS** (`transcript_seal_sha256`) | `InternshipFinalEvaluation::generateTranscriptSeal` | `id \| application_log_id \| official_transcript_number \| final_score \| final_grade_letter \| final_grade_point \| supervisor_validated_at_iso8601 \| config('app.key')` |
| **4. Mata Kuliah Konversi** (`hash_sha256`) | `AcademicGradeConversion::computeCourseSeal` | `id : course_code : sks : grade_letter : grade_point : config('app.key')` |
| **5. Ledger Audit Sistem** (`hash_sha256`) | `AuditService::log` | `timestamp_iso8601 \| user_id \| action \| auditable_class \| auditable_id \| ip_address \| json(details)` |

---

## 8. Skema Basis Data & Diagram Relasi Entitas (*18 Models + Pivot*)

```mermaid
erDiagram
    USERS ||--o| STUDENT_PROFILES : "hasOne"
    USERS ||--o{ MEMBERSHIPS : "hasMany"
    USERS ||--o{ SAVED_OPPORTUNITIES : "bookmarks"
    USERS ||--o{ APPLICATION_LOGS : "submits"
    USERS ||--o{ AUDIT_LOGS : "triggers"

    INSTITUTIONS ||--o{ PROGRAMS : "owns"
    INSTITUTIONS ||--o{ MEMBERSHIPS : "scopes"
    PROGRAMS ||--o{ STUDENT_PROFILES : "enrolls"
    PROGRAMS ||--o{ ACADEMIC_RULE_SETS : "governs"
    PROGRAMS ||--o{ OPPORTUNITY_PROGRAMS : "targets"

    COMPANIES ||--o{ MEMBERSHIPS : "employs"
    COMPANIES ||--o{ OPPORTUNITIES : "publishes"

    OPPORTUNITIES ||--o{ OPPORTUNITY_PROGRAMS : "mapped_to"
    OPPORTUNITIES ||--o{ EMPLOYER_REQUIREMENTS : "requires"
    OPPORTUNITIES ||--o{ APPLICATION_LOGS : "receives"
    OPPORTUNITIES ||--o{ ELIGIBILITY_EVALUATIONS : "evaluated_for"

    ACADEMIC_RULE_SETS ||--o{ ACADEMIC_RULES : "contains"
    ACADEMIC_RULE_SETS ||--o{ ELIGIBILITY_EVALUATIONS : "benchmarks"
    ELIGIBILITY_EVALUATIONS ||--o{ ELIGIBILITY_EVALUATION_ITEMS : "details"

    APPLICATION_LOGS ||--o{ INTERNSHIP_LOGBOOKS : "tracks_24_weeks"
    APPLICATION_LOGS ||--o| INTERNSHIP_FINAL_EVALUATIONS : "closes_with"
    APPLICATION_LOGS ||--o{ ACADEMIC_GRADE_CONVERSIONS : "converts_to_20_sks"
    INTERNSHIP_FINAL_EVALUATIONS ||--o{ ACADEMIC_GRADE_CONVERSIONS : "generates_5_courses"
```

### Kamus Ringkas 19 Tabel Domain Inti (+ 6 Tabel Infrastruktur Framework)

| # | Nama Tabel | Model Eloquent | Kunci & Kolom Penting |
| :---: | :--- | :--- | :--- |
| 1 | `users` | `User` | `id`, `name`, `email` (unique), `password`, `role`, `is_active`, `phone` |
| 2 | `institutions` | `Institution` | `id`, `name`, `code` (unique), `type`, `partnership_status`, `logo_path`, `brand_color`, `official_seal_text`, `rector_sk_reference` |
| 3 | `programs` | `Program` | `id`, `institution_id` (FK), `name`, `code`, `degree_level`, `faculty`, `is_active` |
| 4 | `companies` | `Company` | `id`, `name`, `industry`, `partnership_status`, `city`, `address`, `latitude`, `longitude`, `default_work_mode`, `work_hours_per_week`, `selection_method` |
| 5 | `memberships` | `Membership` | `id`, `user_id` (FK), `role`, `institution_id` (FK), `program_id` (FK), `company_id` (FK), `status` |
| 6 | `student_profiles` | `StudentProfile` | `id`, `user_id` (unique FK), `program_id` (FK), `nim` (unique), `semester`, `sks_completed`, `gpa`, `academic_status`, `cv_url`, `linkedin_url`, `portfolio_url`, `domicile_city`, `career_interest` |
| 7 | `opportunities` | `Opportunity` | `id`, `company_id` (FK), `title`, `slug` (unique), `work_mode`, `location`, `latitude`, `longitude`, `quota`, `is_all_majors`, `official_application_url`, `status`, `application_deadline`, `source_note` |
| 8 | `opportunity_programs` | *(Pivot)* | `opportunity_id`, `program_id` (unique pair), `verification_status`, `verified_by_user_id`, `verification_notes`, `verified_at`, `academic_credits` |
| 9 | `employer_requirements` | `EmployerRequirement` | `id`, `opportunity_id` (FK), `title`, `description`, `is_mandatory` |
| 10 | `academic_rule_sets` | `AcademicRuleSet` | `id`, `program_id` (FK), `version`, `status` (`disahkan`/`draf`/`kedaluwarsa`), `effective_date`, `approved_by_user_id` |
| 11 | `academic_rules` | `AcademicRule` | `id`, `academic_rule_set_id` (FK), `rule_type`, `label`, `operator`, `expected_value`, `is_mandatory`, `source_reference` |
| 12 | `eligibility_evaluations` | `EligibilityEvaluation` | `id`, `user_id` (FK), `opportunity_id` (FK), `academic_rule_set_id` (FK), `rule_version`, `overall_result`, `profile_snapshot` (JSON), `evaluated_at` |
| 13 | `eligibility_evaluation_items` | `EligibilityEvaluationItem` | `id`, `eligibility_evaluation_id` (FK), `academic_rule_id` (FK), `rule_type`, `expected_value`, `actual_value`, `result` (`pass`/`fail`/`unknown`), `reason` |
| 14 | `saved_opportunities` | `SavedOpportunity` | `id`, `user_id`, `opportunity_id` (unique pair), `notes` |
| 15 | `application_logs` | `ApplicationLog` | `id`, `user_id`, `opportunity_id` (unique pair), `status`, `applied_at`, `application_number`, `partner_notes`, `interview_scheduled_at`, `supervisor_id`, `supervisor_approved_at`, `verification_token` (unique), `official_letter_number`, `digital_seal_sha256`, `schedule_ai_summary`, `schedule_milestones` (JSON) |
| 16 | `internship_logbooks` | `InternshipLogbook` | `id`, `application_log_id` (FK), `week_number` (1–24), `activity_date`, `hours_spent`, `phase_milestone`, `activity_title`, `activity_description`, `artifact_url`, `competency_tags` (JSON), `mentor_status`, `mentor_rating`, `mentor_approved_at`, `supervisor_status`, `supervisor_validated_at`, `hash_sha256` |
| 17 | `internship_final_evaluations` | `InternshipFinalEvaluation` | `id`, `application_log_id` (unique FK), `mentor_id`, 4 skor dimensi mentor, `mentor_score`, `mentor_return_offer`, `supervisor_id`, 3 skor dimensi dosen, `supervisor_score`, `final_score`, `final_grade_letter`, `final_grade_point`, `status`, `official_transcript_number` (unique), `transcript_seal_sha256` |
| 18 | `academic_grade_conversions` | `AcademicGradeConversion` | `id`, `internship_final_evaluation_id` (FK), `application_log_id` (FK), `course_code`, `course_name`, `sks`, `numerical_score`, `grade_letter`, `grade_point`, `cpl_description`, `hash_sha256` |
| 19 | `audit_logs` | `AuditLog` | `id`, `user_id` (FK), `action`, `auditable_type`, `auditable_id`, `description`, `details` (JSON), `ip_address`, `hash_sha256` |

*(Tabel infrastruktur bawaan Laravel yang turut dimigrasikan: `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`.)*

---

## 9. Katalog Lengkap Kontrak Endpoint REST API (`routes/api.php`)

| Method & URI | Route Name | Fungsi & Validasi Request | Header Keamanan & Output |
| :--- | :--- | :--- | :--- |
| `GET /api/v1/mock/telemetry/status` | `api.mock.telemetry` | Memeriksa kesehatan & latensi 4 node gateway (`siakad_itb`, `siakad_uin`, `enterprise_ats`, `pddikti_registry`). | `HTTP 200` JSON status operasional & latensi ms. |
| `POST /api/v1/mock/siakad/student-verification` | `api.mock.siakad.verify` | Body wajib: `institution_code`, `nim`. Memverifikasi SKS, IPK, semester, dan kelayakan MBKM 20 SKS mahasiswa + mencatat `AuditLog`. | Header `X-MagangNusa-Signature: sha256=...` & `X-Gateway-Node`. |
| `POST /api/v1/mock/siakad/grade-conversion-sync` | `api.mock.siakad.grade-sync` | Body opsional: `application_id`, `letter_token`, `score`. Menyinkronkan nilai 20 SKS ke KHS SIAKAD dan menutup status lamaran ke `selesai`. | Header `X-MagangNusa-Signature` & `X-SIAKAD-Status: TRANSCRIPT_UPDATED`. |
| `POST /api/v1/mock/enterprise/ats/issue-loa` | `api.mock.enterprise.loa` | Body opsional: `application_id`, `application_number`, `partner_name`, `interviewer_notes`. Menerbitkan token `LOA-*` dan mengubah status lamaran menjadi `diterima`. | Header `X-MagangNusa-Signature` & `X-Enterprise-Bridge: Workday-ATS`. |
| `POST /api/v1/mock/enterprise/ats/submit-grade` | `api.mock.enterprise.grade` | Body opsional: `application_id`, `technical_score`, `softskill_score`, `mentor_notes`. Mengirim nilai evaluasi akhir dari portal industri mitra. | Header `X-MagangNusa-Signature: sha256=...` + `AuditLog`. |

---

## 10. Kebutuhan Non-Fungsional (*NFRs*) & Ketahanan Operasional

1. **Ketahanan Offline Penuh (*Zero External Dependency Failure*):**
   - `GeminiRuleExtractorService` dan `GeminiInternshipSchedulerService` dilengkapi *deterministic heuristic fallback* otomatis apabila `GEMINI_API_KEY` kosong atau jaringan terputus (timeout 20 detik).
   - Slide deck `/presentasi` memuat `public/js/alpine.min.js` secara lokal dengan fallback CDN dan fallback gambar QR ke logo SVG lokal (`onerror`).
2. **Konsistensi Transaksional (*ACID Transactions*):**
   - Seluruh operasi multi-tabel kritis (pencatatan/persetujuan logbook, evaluasi mentor, finalisasi transkrip 20 SKS + 5 mata kuliah konversi) dibungkus dalam `DB::transaction(...)`.
3. **Keamanan & Isolasi Multi-Tenant:**
   - Proteksi CSRF aktif pada seluruh mutasi web, password di-hash (`bcrypt` rounds 12), sesi disimpan di database dengan regenerasi token saat login/logout, dan validasi kepemilikan organisasi pada setiap controller `AdminProdi` & `Company`.
4. **Adaptabilitas Visual Multi-Kampus:**
   - Komponen `<x-academic-letterhead>` menyesuaikan logo (`itb.svg`, `uin-suska.svg`, `kemendikbud.svg`), warna identitas (`#022B5E` ITB vs `#065F46` UIN Suska), teks segel fakultas, dan dasar hukum SK Rektor secara dinamis dari tabel `institutions`.

---

## 11. Matriks Jaminan Mutu & Cakupan Pengujian Otomatis (*88 Automated Tests*)

| Berkas Pengujian (`tests/`) | Fokus Verifikasi Utama | Status |
| :--- | :--- | :---: |
| `tests/Feature/AuthAndRoleAccessTest.php` | Login/logout, blokir akun nonaktif, perpindahan peran langsung 1-click tanpa logout, dan isolasi `HTTP 403` pada `EnsureRole`. | **PASS** |
| `tests/Feature/OpportunityCatalogTest.php` | Render beranda, pencarian Livewire, filter mode kerja & prodi, dan pemisahan status peluang vs kemitraan. | **PASS** |
| `tests/Feature/CompanyManagementTest.php` | CRUD lowongan mitra, isolasi kepemilikan antar-perusahaan, perpanjangan deadline, & reset verifikasi saat edit. | **PASS** |
| `tests/Feature/AdminAndVerificationTest.php` | Antrean verifikasi Admin Prodi, pengesahan 20 SKS, penolakan wajib beralasan, & pencatatan `AuditLog`. | **PASS** |
| `tests/Feature/EligibilityLensTest.php` | Evaluasi deterministik `memenuhi`, `tidak_memenuhi`, `perlu_konfirmasi`, dan penyimpanan snapshot historis. | **PASS** |
| `tests/Feature/GeminiRuleExtractorTest.php` | Ekstraksi aturan berbasis AI mock & fallback heuristik, status wajib `draf`, dan pengesahan *Human-in-the-Loop*. | **PASS** |
| `tests/Feature/ApplicationTrackingTest.php` | Bookmark lowongan, pencatatan lamaran mandiri, lamar langsung, dan pencegahan lamaran ganda. | **PASS** |
| `tests/Feature/AutoExpirationAndRecommendationTest.php` | Command `opportunities:archive-expired` dan skoring rekomendasi multi-kriteria mahasiswa. | **PASS** |
| `tests/Feature/ItbInternshipWorkflowTest.php` | Alur end-to-end mahasiswa ITB $\rightarrow$ seleksi mitra $\rightarrow$ jadwal AI $\rightarrow$ pengesahan DPL $\rightarrow$ Surat Tugas SHA-256. | **PASS** |
| `tests/Feature/InternshipLogbookAndScheduleTest.php` | Input logbook 960 jam, rating bintang mentor, permintaan revisi, validasi CPL dosen, & cetak dossier PMK 128. | **PASS** |
| `tests/Feature/InternshipFinalEvaluationAndGradeConversionTest.php` | Evaluasi 360°, konversi 5 mata kuliah 20 SKS, verifikasi transkrip, ekspor CSV PDDikti, JSON SIAKAD, Dual-Verifier, & `/presentasi`. | **PASS** |
| `tests/Feature/MockIntegrationAndTelemetryTest.php` | Kelima endpoint `/api/v1/mock/*`, konsol integrasi admin, pintu evaluator, dan tanda tangan `X-MagangNusa-Signature`. | **PASS** |
| `ExampleTest.php` (Feature & Unit) | Kesehatan dasar framework dan environment testing. | **PASS** |
| **TOTAL KESELURUHAN** | **88 Pengujian Otomatis · 535 Assertions · 0 Gagal** | **100% GREEN** |

---

## 12. Laporan Jejak Audit Kode Sumber & Status Penuntasan (*Post-Audit Log*)

Seluruh temuan teknis hasil inspeksi kode sumber (`AUD-01` s.d. `AUD-06`) telah **dituntaskan dan terverifikasi otomatis**:

| ID | Status | Lokasi Kode Sumber | Deskripsi Temuan Awal | Penyelesaian yang Telah Diterapkan |
| :---: | :---: | :--- | :--- | :--- |
| **AUD-01** | **RESOLVED** | `routes/web.php` & `AuthAndRoleAccessTest.php` | Rute `GET /demo-login/{role}` sebelumnya berada di dalam grup `middleware('guest')` sehingga mengharuskan logout manual sebelum berganti peran. | Dipindahkan keluar dari grup `guest` dan diuji otomatis melalui `test_authenticated_user_can_switch_roles_directly_via_demo_login_without_logout`. |
| **AUD-02** | **RESOLVED** | `SupervisorApprovalController.php` | Referensi `$c->course_hash` pada `exportPddikti()` dan `exportSiakad()` tidak sesuai nama kolom `hash_sha256`. | Diperbaiki menjadi `$c->hash_sha256` serta ditambahkan header tanda tangan `X-MagangNusa-Signature` (HMAC-SHA256) pada `exportSiakad()`. |
| **AUD-03** | **RESOLVED** | `README.md` | Tabel kredensial demo di `README.md` sebelumnya memakai email ilustrasi yang berbeda dari seeder. | Diselaraskan penuh dengan email resmi di `MagangNusaDemoSeeder.php` (ekosistem ITB & UIN Suska Riau). |
| **AUD-04** | **RESOLVED** | `RecommendationService.php` | Pemeriksaan mode kerja fleksibel hanya mengecek `'remote'`, belum mencakup `'wfh'`. | Diperbarui menjadi `in_array(strtolower((string) $opp->work_mode), ['wfh', 'remote'], true)`. |
| **AUD-05** | **RESOLVED** | `User.php`, `InternshipLogbook.php`, `SupervisorApprovalController.php` | Label teks peran, validasi CPL, dan format nomor surat sebelumnya masih meng-hardcode `'ITB'`. | Diterapkan resolusi dinamis multi-kampus (`ITB`, `UIN Suska Riau`, atau kode institusi aktif). |
| **AUD-06** | **RESOLVED** | `routes/console.php` | Command `opportunities:archive-expired` belum terdaftar di scheduler otomatis. | Didaftarkan secara resmi dengan `Schedule::command('opportunities:archive-expired')->daily();`. |
| **AUD-07** | **VERIFIED** | `WHITEPAPER_PROPOSAL_TEKNIS_MAGANGNUSA.md` | Sinkronisasi rujukan versi stack (`Laravel 13.17` + `Livewire 4.4`) & skema segel *State-Bound Salted SHA-256*. | PRD v3.1 ini menjadi dokumen spesifikasi otoritatif utama berdampingan dengan proposal lomba. |
| **AUD-08** | **NOTE (v2)** | `routes/web.php` (`/dosen/*`) | Akses *Magic Link* Dosen tanpa sesi login mempermudah penjurian cepat. | Catatan roadmap produksi pasca-lomba: tambahkan `token_expires_at` atau SSO Dosen Pembimbing. |

---

## 13. Daftar Periksa Pemeriksaan Sistem Menyeluruh (*Master Inspection Checklist*)

Gunakan daftar periksa berikut untuk menguji dan memvalidasi kesiapan seluruh detail sistem MAGANGNUSA:

### A. Pemeriksaan Otomatis & Infrastruktur
- [x] Dependensi PHP (`^8.3`), Laravel (`^13.17`), Livewire (`^4.4`), dan Vite (`^8.0`) terpasang dan terkompilasi bersih (`public/build/manifest.json` tersedia).
- [x] Migrasi 19 tabel domain + 6 tabel framework berjalan mulus dengan `php artisan migrate:fresh --seed`.
- [x] Seluruh **88 pengujian otomatis (535 assertions)** berstatus **PASS (100% Hijau)** melalui `php artisan test`.
- [x] Panel **Demo Role Switcher 1-Klik** berpindah antar-peran secara instan baik saat belum login maupun saat sedang login peran lain.
- [x] Pustaka `public/js/alpine.min.js` tersedia secara lokal sehingga `/presentasi` tampil satu slide per layar tanpa tumpang tindih.

### B. Pemeriksaan Alur 5-Gate End-to-End
- [x] **Gate 01 (Eligibility Lens):** Buka `/peluang/{id}` sebagai Mahasiswa $\rightarrow$ evaluasi kelayakan menghasilkan status deterministik (`memenuhi` / `tidak_memenuhi` / `perlu_konfirmasi`) + snapshot aturan prodi.
- [x] **Gate 02 (Seleksi Mitra & AI Schedule):** Masuk sebagai Mitra Industri $\rightarrow$ terima pelamar di `/perusahaan/pelamar` $\rightarrow$ status berubah ke `diterima`, `verification_token` & jadwal 5 fase (960 jam) terbentuk.
- [x] **Gate 03 (Surat Tugas Sah):** Buka `/dosen/persetujuan/{token}` $\rightarrow$ setujui magang $\rightarrow$ terbit Nomor Surat Tugas + `digital_seal_sha256` + tampilan `/surat-tugas/{token}` siap cetak.
- [x] **Gate 04 (Logbook 960 Jam & PMK 128):** Mahasiswa isi logbook mingguan $\rightarrow$ Mentor beri rating 1–5 bintang $\rightarrow$ Dosen validasi CPL $\rightarrow$ cetak Dossier PMK 128 di `/mahasiswa/lamaran/{id}/logbook/cetak`.
- [x] **Gate 05 (Evaluasi 360° & Transkrip 20 SKS):** Mentor submit evaluasi akhir ($60\%\ NM$ + Golden Ticket) $\rightarrow$ Dosen sahkan sidang evaluasi ($40\%\ ND$) $\rightarrow$ terbit Transkrip 20 SKS (5 mata kuliah `IF4091–IF4095` / `SI4091–SI4095`) bersegel `transcript_seal_sha256`.

### C. Pemeriksaan Interoperabilitas, Keamanan, & Verifikasi Publik
- [x] Widget **Pojok Verifikasi 2-in-1** di beranda (`/`) berhasil memverifikasi sampel Surat Tugas dan Transkrip 20 SKS dalam 1 klik.
- [x] Tombol **Ekspor CSV PDDikti Feeder** menghasilkan berkas `.csv` ber-BOM UTF-8 dengan 5 baris mata kuliah (total 20 SKS).
- [x] Tombol **Ekspor JSON SIAKAD** menghasilkan berkas `.json` lengkap dengan rincian nilai komposit dan blok verifikasi kriptografis.
- [x] **Konsol Integrasi API** (`/admin-sistem/integrasi` atau `/evaluator/konsol-integrasi`) berhasil menyimulasikan kelima endpoint `/api/v1/mock/*` dengan tanda tangan `X-MagangNusa-Signature`.
- [x] Pembatasan RBAC menolak akses silang antar-role dan antar-perusahaan dengan kode status **`HTTP 403 Forbidden`**.
