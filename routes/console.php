<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Otomasi Harian: Arsipkan lowongan magang aktif yang telah melewati batas pendaftaran
Schedule::command('opportunities:archive-expired')->daily();
