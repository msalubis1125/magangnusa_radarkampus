<?php

use App\Http\Controllers\Academic\SupervisorApprovalController;
use App\Http\Controllers\AdminProdi\AdminProdiRuleController;
use App\Http\Controllers\AdminProdi\AdminProdiVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Company\CompanyApplicantController;
use App\Http\Controllers\Company\CompanyOpportunityController;
use App\Http\Controllers\Company\CompanyProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\Student\StudentApplicationController;
use App\Http\Controllers\Student\StudentProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - MAGANGNUSA
|--------------------------------------------------------------------------
*/

// Beranda & Katalog Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/peluang', [OpportunityController::class, 'index'])->name('peluang.index');
Route::get('/peluang/{id}', [OpportunityController::class, 'show'])->name('peluang.show');
Route::post('/peluang/{id}/evaluasi', [OpportunityController::class, 'evaluate'])->middleware(['auth', 'role:mahasiswa'])->name('peluang.evaluate');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// 1-Click Demo Role Switcher (Dapat diakses baik saat guest maupun saat sudah login peran lain)
Route::get('/demo-login/{role}', [LoginController::class, 'demoLogin'])->name('demo.login');

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// 1. Modul Mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'mahasiswa'])->name('dashboard');
    Route::get('/profil', [StudentProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [StudentProfileController::class, 'update'])->name('profil.update');
    Route::get('/evaluasi', [StudentProfileController::class, 'evaluations'])->name('evaluasi.index');
    Route::get('/lamaran', [StudentApplicationController::class, 'index'])->name('lamaran.index');
    Route::get('/logbook', [\App\Http\Controllers\Student\StudentLogbookController::class, 'myLogbook'])->name('logbook.index');
    Route::get('/lamaran/{id}/logbook', [\App\Http\Controllers\Student\StudentLogbookController::class, 'show'])->name('lamaran.logbook');
    Route::post('/lamaran/{id}/logbook', [\App\Http\Controllers\Student\StudentLogbookController::class, 'store'])->name('lamaran.logbook.store');
    Route::get('/lamaran/{id}/logbook/cetak', [\App\Http\Controllers\Student\StudentLogbookController::class, 'printDossier'])->name('lamaran.logbook.cetak');
    Route::get('/lamaran/{id}/transkrip', [\App\Http\Controllers\Student\StudentLogbookController::class, 'showTranscript'])->name('lamaran.transkrip');
    Route::post('/peluang/{opportunity}/lamar-langsung', [StudentApplicationController::class, 'applyDirect'])->name('peluang.apply-direct');
    Route::post('/peluang/{opportunity}/simpan', [StudentApplicationController::class, 'toggleSave'])->name('peluang.toggle-save');
    Route::post('/peluang/{opportunity}/catat-lamaran', [StudentApplicationController::class, 'logApplication'])->name('peluang.log-application');
    Route::delete('/peluang/{opportunity}/catat-lamaran', [StudentApplicationController::class, 'destroyLog'])->name('peluang.destroy-log');
});

// 2. Modul Admin Program Studi
Route::middleware(['auth', 'role:admin_prodi'])->prefix('admin-prodi')->name('admin-prodi.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminProdi'])->name('dashboard');
    Route::get('/verifikasi', [AdminProdiVerificationController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{id}', [AdminProdiVerificationController::class, 'show'])->name('verifikasi.show');
    Route::post('/verifikasi/{id}/setujui', [AdminProdiVerificationController::class, 'approve'])->name('verifikasi.approve');
    Route::post('/verifikasi/{id}/tolak', [AdminProdiVerificationController::class, 'reject'])->name('verifikasi.reject');

    // Manajemen Aturan Akademik (Rule Sets)
    Route::get('/aturan', [AdminProdiRuleController::class, 'index'])->name('aturan.index');
    Route::get('/aturan/baru', [AdminProdiRuleController::class, 'create'])->name('aturan.create');
    Route::post('/aturan', [AdminProdiRuleController::class, 'store'])->name('aturan.store');

    // Irisan 5: Gemini AI Adapter Ekstraksi Regulasi & Human-in-the-Loop Review
    Route::get('/aturan/ekstrak-ai', [AdminProdiRuleController::class, 'createWithAi'])->name('aturan.create-ai');
    Route::post('/aturan/ekstrak-ai', [AdminProdiRuleController::class, 'extractAi'])->name('aturan.extract-ai');
    Route::get('/aturan/draf/{id}', [AdminProdiRuleController::class, 'reviewDraft'])->name('aturan.review-draft');
    Route::post('/aturan/draf/{id}/sahkan', [AdminProdiRuleController::class, 'approveDraft'])->name('aturan.approve-draft');
    Route::delete('/aturan/draf/{id}', [AdminProdiRuleController::class, 'rejectDraft'])->name('aturan.reject-draft');
});

// 3. Modul Perusahaan / Mitra Industri
Route::middleware(['auth', 'role:perusahaan'])->prefix('perusahaan')->name('perusahaan.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'perusahaan'])->name('dashboard');

    // Manajemen Seluruh Lowongan Magang Milik Perusahaan
    Route::get('/peluang', [CompanyOpportunityController::class, 'index'])->name('peluang.index');
    Route::get('/peluang/baru', [CompanyOpportunityController::class, 'create'])->name('peluang.create');
    Route::post('/peluang', [CompanyOpportunityController::class, 'store'])->name('peluang.store');
    Route::get('/peluang/{id}/edit', [CompanyOpportunityController::class, 'edit'])->name('peluang.edit');
    Route::put('/peluang/{id}', [CompanyOpportunityController::class, 'update'])->name('peluang.update');
    Route::patch('/peluang/{id}/status', [CompanyOpportunityController::class, 'toggleStatus'])->name('peluang.toggle-status');
    Route::post('/peluang/{id}/perpanjang', [CompanyOpportunityController::class, 'extendDeadline'])->name('peluang.extend');
    Route::delete('/peluang/{id}', [CompanyOpportunityController::class, 'destroy'])->name('peluang.destroy');

    // Manajemen Seleksi Pelamar Magang oleh Mitra
    Route::get('/pelamar', [CompanyApplicantController::class, 'index'])->name('pelamar.index');
    Route::get('/pelamar/{applicationId}/logbook', [\App\Http\Controllers\Company\CompanyLogbookController::class, 'show'])->name('pelamar.logbook');
    Route::match(['post', 'patch'], '/pelamar/{id}/status', [CompanyApplicantController::class, 'updateStatus'])->name('pelamar.update-status');
    Route::post('/pelamar/{applicationId}/logbook/{logbookId}/approve', [\App\Http\Controllers\Company\CompanyLogbookController::class, 'approve'])->name('pelamar.logbook.approve');
    Route::post('/pelamar/{applicationId}/logbook/{logbookId}/revisi', [\App\Http\Controllers\Company\CompanyLogbookController::class, 'requestRevision'])->name('pelamar.logbook.revisi');
    Route::get('/pelamar/{applicationId}/evaluasi', [\App\Http\Controllers\Company\CompanyLogbookController::class, 'showEvaluation'])->name('pelamar.evaluasi');
    Route::post('/pelamar/{applicationId}/evaluasi', [\App\Http\Controllers\Company\CompanyLogbookController::class, 'submitEvaluation'])->name('pelamar.evaluasi.store');

    // Profil & Tata Kelola Pengaturan Instansi
    Route::get('/profil', [CompanyProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [CompanyProfileController::class, 'update'])->name('profil.update');
});

// 4. Modul Admin Sistem
Route::middleware(['auth', 'role:admin_sistem'])->prefix('admin-sistem')->name('admin-sistem.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminSistem'])->name('dashboard');
    Route::get('/integrasi', [\App\Http\Controllers\IntegrationConsoleController::class, 'index'])->name('integrasi');
    Route::post('/integrasi/simulasi', [\App\Http\Controllers\IntegrationConsoleController::class, 'simulateAction'])->name('integrasi.action');
});

// Pintu Masuk Khusus Evaluator & Auditor Lomba (Kombinasi Konsep A & B)
Route::get('/evaluator/konsol-integrasi', [\App\Http\Controllers\IntegrationConsoleController::class, 'evaluatorAccess'])->name('evaluator.integrasi');

// 5. Alur Persetujuan Dosen Pembimbing ITB & Surat Tugas Resmi (Akses Token Kriptografis / Magic Link)
Route::get('/dosen/persetujuan/{token}', [SupervisorApprovalController::class, 'review'])->name('dosen.review');
Route::post('/dosen/persetujuan/{token}', [SupervisorApprovalController::class, 'approve'])->name('dosen.approve');
Route::get('/dosen/logbook/{token}', [SupervisorApprovalController::class, 'logbookReview'])->name('dosen.logbook');
Route::post('/dosen/logbook/{token}/{logbookId}/validasi', [SupervisorApprovalController::class, 'logbookValidate'])->name('dosen.logbook.validate');
Route::get('/dosen/evaluasi/{token}', [SupervisorApprovalController::class, 'evaluasiReview'])->name('dosen.evaluasi');
Route::post('/dosen/evaluasi/{token}/sahkan', [SupervisorApprovalController::class, 'evaluasiFinalize'])->name('dosen.evaluasi.finalize');
Route::get('/surat-tugas/{token}', [SupervisorApprovalController::class, 'officialLetter'])->name('surat.tugas');
Route::post('/verifikasi-surat', [SupervisorApprovalController::class, 'verifyLookup'])->name('surat.lookup');
Route::get('/transkrip/resmi/{token}', [SupervisorApprovalController::class, 'officialTranscript'])->name('transkrip.resmi');
Route::get('/transkrip/resmi/{token}/export/pddikti', [SupervisorApprovalController::class, 'exportPddikti'])->name('transkrip.export.pddikti');
Route::get('/transkrip/resmi/{token}/export/siakad', [SupervisorApprovalController::class, 'exportSiakad'])->name('transkrip.export.siakad');
Route::post('/verifikasi-transkrip', [SupervisorApprovalController::class, 'verifyTranscript'])->name('transkrip.lookup');

// 6. Slide Deck Interaktif Presentasi Dewan Juri
Route::get('/presentasi', function () {
    return view('presentation.index');
})->name('presentasi');


