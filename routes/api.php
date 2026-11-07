<?php

use App\Http\Controllers\Api\MockIntegrationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - MAGANGNUSA Interoperability Gateways
|--------------------------------------------------------------------------
| Seluruh endpoint REST API terstandarisasi untuk integrasi pangkalan data
| SIAKAD kampus dan sistem Enterprise ATS/HRIS mitra industri.
*/

Route::prefix('v1/mock')->group(function () {
    // 1. Status Telemetri Gateway Ekosistem
    Route::get('/telemetry/status', [MockIntegrationController::class, 'telemetryStatus'])->name('api.mock.telemetry');

    // 2. Gateway Akademik (SIAKAD Kampus)
    Route::post('/siakad/student-verification', [MockIntegrationController::class, 'siakadVerifyStudent'])->name('api.mock.siakad.verify');
    Route::post('/siakad/grade-conversion-sync', [MockIntegrationController::class, 'siakadGradeSync'])->name('api.mock.siakad.grade-sync');

    // 3. Gateway Industri (Enterprise ATS / HRIS Bridge)
    Route::post('/enterprise/ats/issue-loa', [MockIntegrationController::class, 'enterpriseIssueLoa'])->name('api.mock.enterprise.loa');
    Route::post('/enterprise/ats/submit-grade', [MockIntegrationController::class, 'enterpriseSubmitGrade'])->name('api.mock.enterprise.grade');
});
