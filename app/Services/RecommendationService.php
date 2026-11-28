<?php

namespace App\Services;

use App\Models\Opportunity;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class RecommendationService
{
    /**
     * Hitung dan berikan daftar lowongan rekomendasi terbaik untuk mahasiswa.
     * Menggunakan multi-criteria scoring: Jurusan/Lintas Jurusan, Minat Karir, Domisili/GIS, dan Kelayakan Akademik.
     *
     * @return Collection<Opportunity>
     */
    public function getRecommendationsForStudent(User $user, int $limit = 6): Collection
    {
        $profile = $user->studentProfile;
        if (! $profile) {
            return collect();
        }

        // Ambil lowongan aktif yang belum kadaluarsa
        $opportunities = Opportunity::with(['company', 'programs', 'employerRequirements'])
            ->active()
            ->get();

        $scored = $opportunities->map(function (Opportunity $opp) use ($profile) {
            $score = 0;
            $reasons = [];

            // 1. Kesesuaian Program Studi / Jurusan (Maks. 45 Poin)
            if ($profile->program_id && $opp->programs->contains('id', $profile->program_id)) {
                $score += 45;
                $progName = $profile->program?->name ?? 'Jurusan Anda';
                $reasons[] = "🎓 Sesuai Jurusan ({$progName})";
            } elseif ($opp->is_all_majors) {
                $score += 35;
                $reasons[] = '✨ Terbuka Lintas Jurusan';
            }

            // 2. Kelayakan Ambang Batas Akademik (Maks. 25 Poin)
            // Cek apakah mahasiswa memenuhi syarat minimum SKS & IPK
            $isEligible = true;
            if ($profile->semester < 5) {
                $isEligible = false;
            }
            if ($profile->sks_completed < 80) {
                $isEligible = false;
            }
            if ($profile->gpa < 3.00) {
                $isEligible = false;
            }

            if ($isEligible) {
                $score += 25;
                $reasons[] = '✅ Memenuhi Kualifikasi 20 SKS';
            }

            // 3. Kesesuaian Minat Karier & Kata Kunci Portofolio (Maks. 20 Poin)
            $interestText = strtolower(($profile->career_interest ?? '') . ' ' . ($profile->notes ?? ''));
            if (! empty(trim($interestText))) {
                $oppText = strtolower($opp->title . ' ' . $opp->description . ' ' . ($opp->company?->industry ?? ''));
                
                // Cari kecocokan kata kunci
                $keywords = preg_split('/[\s,\/]+/', $interestText, -1, PREG_SPLIT_NO_EMPTY);
                $matchedKeyword = null;

                foreach ($keywords as $kw) {
                    if (strlen($kw) >= 3 && Str::contains($oppText, $kw)) {
                        $matchedKeyword = ucfirst($kw);
                        break;
                    }
                }

                if ($matchedKeyword) {
                    $score += 20;
                    $reasons[] = "🎯 Sesuai Minat ({$matchedKeyword})";
                }
            }

            // 4. Kesesuaian Lokasi Geospasial & Model Kerja (Maks. 15 Poin)
            if (in_array(strtolower((string) $opp->work_mode), ['wfh', 'remote'], true)) {
                $score += 15;
                $reasons[] = '🌐 Fleksibel Remote / WFH';
            } elseif (! empty($profile->domicile_city)) {
                $city = strtolower($profile->domicile_city);
                $oppLoc = strtolower($opp->location . ' ' . ($opp->company?->city ?? ''));

                if (Str::contains($oppLoc, $city)) {
                    $score += 15;
                    $reasons[] = "📍 Dekat Domisili ({$profile->domicile_city})";
                } elseif ($opp->work_mode === 'hybrid') {
                    $score += 8;
                    $reasons[] = '🏢 Penempatan Hybrid';
                }
            } elseif ($opp->work_mode === 'hybrid') {
                $score += 10;
                $reasons[] = '🏢 Penempatan Hybrid';
            }

            // Batasi skor maksimal 98%
            $finalScore = min($score, 98);

            // Pasang atribut dinamis pada objek Opportunity
            $opp->match_score = $finalScore;
            $opp->match_reasons = $reasons;
            $opp->is_top_match = $finalScore >= 65;

            return $opp;
        });

        // Urutkan berdasarkan skor tertinggi lalu tanggal terbaru
        return $scored
            ->filter(fn ($opp) => $opp->match_score >= 40)
            ->sortByDesc('match_score')
            ->values()
            ->take($limit);
    }
}
