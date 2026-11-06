<?php

namespace App\Console\Commands;

use App\Models\Opportunity;
use App\Services\AuditService;
use Illuminate\Console\Command;

class ArchiveExpiredOpportunities extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'opportunities:archive-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Arsipkan dan nonaktifkan lowongan magang yang telah melewati batas waktu pendaftaran secara otomatis';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Memeriksa lowongan magang yang telah melewati batas pendaftaran...');

        $expiredOpportunities = Opportunity::where('status', Opportunity::STATUS_ACTIVE)
            ->whereNotNull('application_deadline')
            ->where('application_deadline', '<', now()->startOfDay())
            ->get();

        $count = $expiredOpportunities->count();

        if ($count === 0) {
            $this->info('Tidak ada lowongan aktif yang kadaluarsa.');
            return Command::SUCCESS;
        }

        foreach ($expiredOpportunities as $opportunity) {
            $opportunity->update([
                'status' => Opportunity::STATUS_CLOSED,
            ]);

            AuditService::log(
                'auto_archive_expired_opportunity',
                $opportunity,
                "Sistem otomatis mengarsipkan lowongan kadaluarsa: {$opportunity->title} (Batas pendaftaran: {$opportunity->application_deadline->format('d/m/Y')})",
                ['opportunity_id' => $opportunity->id]
            );

            $this->line("- Mengarsipkan lowongan [ID: {$opportunity->id}] {$opportunity->title}");
        }

        $this->info("Berhasil mengarsipkan {$count} lowongan magang kadaluarsa.");

        return Command::SUCCESS;
    }
}
