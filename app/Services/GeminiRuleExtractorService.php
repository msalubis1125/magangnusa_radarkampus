<?php

namespace App\Services;

use App\Models\AcademicRule;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiRuleExtractorService
{
    protected ?string $apiKey;
    protected string $model;
    protected static ?array $fakeResponse = null;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key') ?: env('GEMINI_API_KEY');
        $this->model = config('services.gemini.model') ?: env('GEMINI_MODEL', 'gemini-1.5-flash');
    }

    /**
     * Set fake response for automated testing.
     */
    public static function fake(?array $response): void
    {
        self::$fakeResponse = $response;
    }

    /**
     * Ekstrak kandidat aturan akademik dari teks pedoman/dokumen kerja sama.
     * Output selalu berstatus DRAF dan memerlukan validasi admin manusia.
     *
     * @return array{
     *     success: bool,
     *     source_type: string,
     *     summary: string,
     *     version_suggestion: string,
     *     rules: array<int, array{
     *         rule_type: string,
     *         label: string,
     *         operator: string,
     *         expected_value: string,
     *         is_mandatory: bool,
     *         source_reference: string
     *     }>,
     *     error: ?string
     * }
     */
    public function extractRulesFromText(string $sourceText): array
    {
        // 1. Cek Fake untuk automated test
        if (self::$fakeResponse !== null) {
            return array_merge([
                'success' => true,
                'source_type' => 'gemini_test_mock',
                'version_suggestion' => 'Draf AI - ' . now()->format('Y.m.d-His'),
                'error' => null,
            ], self::$fakeResponse);
        }

        // 2. Sanitasi teks input (maksimum 40.000 karakter untuk keamanan context)
        $cleanText = mb_substr(trim($sourceText), 0, 40000);

        if (empty($cleanText)) {
            return [
                'success' => false,
                'source_type' => 'none',
                'summary' => 'Teks dokumen sumber kosong.',
                'version_suggestion' => 'Draf Manual',
                'rules' => [],
                'error' => 'Dokumen sumber tidak memiliki teks yang cukup untuk dianalisis.',
            ];
        }

        // 3. Jika API key tersedia, panggil Gemini REST API
        if (! empty($this->apiKey)) {
            try {
                $aiResult = $this->callGeminiApi($cleanText);
                if ($aiResult !== null) {
                    return [
                        'success' => true,
                        'source_type' => 'gemini_ai',
                        'summary' => $aiResult['summary'] ?? 'Kandidat aturan akademik diekstrak otomatis oleh Gemini AI.',
                        'version_suggestion' => 'Draf AI v' . now()->format('Y.m.d'),
                        'rules' => $aiResult['rules'] ?? [],
                        'error' => null,
                    ];
                }
            } catch (Exception $e) {
                Log::warning('Panggilan Gemini AI Adapter gagal, beralih ke Fallback Heuristik: ' . $e->getMessage());
            }
        }

        // 4. Fallback Heuristik Deterministik (Offline Resilient)
        return $this->fallbackHeuristicExtraction($cleanText);
    }

    /**
     * Panggilan langsung ke REST API Gemini dengan Structured Output JSON.
     */
    protected function callGeminiApi(string $text): ?array
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}";

        $systemPrompt = <<<PROMPT
Anda adalah asisten ekstraksi regulasi akademik perguruan tinggi di Indonesia.
Tugas Anda adalah membaca kutipan dokumen pedoman akademik atau silabus magang, lalu mengekstrak aturan kelayakan mahasiswa menjadi format JSON terstruktur.
Aturan yang valid HANYA terdiri dari:
- `sks_minimum`: SKS kumulatif kelulusan (integer, operator: '>=')
- `semester_minimum`: semester aktif perkuliahan (integer, operator: '>=')
- `gpa_minimum`: IPK minimum (float format misal '3.00', operator: '>=')
- `academic_status`: status kemahasiswaan (string 'aktif', operator: '==')

Sertakan `source_reference` berupa kutipan kalimat atau nomor pasal/halaman tempat aturan itu ditemukan.
Keluarkan HANYA format JSON valid dengan skema:
{
  "summary": "Ringkasan ringkas klausul magang yang teridentifikasi",
  "rules": [
    {
      "rule_type": "sks_minimum|semester_minimum|gpa_minimum|academic_status",
      "label": "Nama aturan yang ramah manusia",
      "operator": ">= atau ==",
      "expected_value": "nilai",
      "is_mandatory": true,
      "source_reference": "kutipan bukti teks"
    }
  ]
}
PROMPT;

        $response = Http::timeout(20)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post($url, [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $systemPrompt . "\n\nKUTIPAN DOKUMEN:\n" . $text]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'responseMimeType' => 'application/json',
                ]
            ]);

        if (! $response->successful()) {
            Log::warning('Gemini API Error: ' . $response->body());
            return null;
        }

        $body = $response->json();
        $rawCandidateText = $body['candidates'][0]['content']['parts'][0]['text'] ?? null;

        if (empty($rawCandidateText)) {
            return null;
        }

        $decoded = json_decode($rawCandidateText, true);
        if (! is_array($decoded) || ! isset($decoded['rules'])) {
            return null;
        }

        return $decoded;
    }

    /**
     * Mesin ekstraksi cadangan deterministik (bekerja 100% tanpa internet / API key).
     */
    protected function fallbackHeuristicExtraction(string $text): array
    {
        $rules = [];
        $lowerText = strtolower($text);

        // 1. Ekstraksi SKS Minimum (contoh: "minimal 80 SKS", "80 sks kumulatif")
        if (preg_match('/(?:minimal|min|sekurang-kurangnya|menyelesaikan)\s*(\d{2,3})\s*(?:sks)/i', $text, $m) ||
            preg_match('/(\d{2,3})\s*(?:sks)/i', $text, $m)) {
            $val = (int) $m[1];
            if ($val >= 20 && $val <= 150) {
                $rules[] = [
                    'rule_type' => AcademicRule::TYPE_SKS_MIN,
                    'label' => 'SKS Kumulatif Lulus Minimal',
                    'operator' => '>=',
                    'expected_value' => (string) $val,
                    'is_mandatory' => true,
                    'source_reference' => "Ditemukan pada teks: '{$m[0]}'",
                ];
            }
        }

        // 2. Ekstraksi Semester Minimum (contoh: "semester 5", "semester ke-6", "minimal semester 5")
        if (preg_match('/(?:semester|sem)\s*(?:ke-?|minimal|min)?\s*(\d{1,2})/i', $text, $m)) {
            $val = (int) $m[1];
            if ($val >= 1 && $val <= 10) {
                $rules[] = [
                    'rule_type' => AcademicRule::TYPE_SEMESTER_MIN,
                    'label' => 'Semester Aktif Perkuliahan Minimal',
                    'operator' => '>=',
                    'expected_value' => (string) $val,
                    'is_mandatory' => true,
                    'source_reference' => "Ditemukan pada teks: '{$m[0]}'",
                ];
            }
        }

        // 3. Ekstraksi IPK Minimum (contoh: "IPK minimal 3.00", "IPK 3,25", "Indeks Prestasi Kumulatif (IPK) minimal 3.25")
        if (preg_match('/(?:ipk|ip kumulatif|indeks prestasi kumulatif)[\s\(\)]*(?:minimal|min|sekurang-kurangnya)?[\s\(\)]*([0-4][\.,]\d{1,2})/i', $text, $m)) {
            $val = str_replace(',', '.', $m[1]);
            $rules[] = [
                'rule_type' => AcademicRule::TYPE_GPA_MIN,
                'label' => 'Indeks Prestasi Kumulatif (IPK) Minimal',
                'operator' => '>=',
                'expected_value' => number_format((float) $val, 2, '.', ''),
                'is_mandatory' => true,
                'source_reference' => "Ditemukan pada teks: '{$m[0]}'",
            ];
        }

        // 4. Status Kemahasiswaan
        if (str_contains($lowerText, 'aktif') || str_contains($lowerText, 'terdaftar')) {
            $rules[] = [
                'rule_type' => AcademicRule::TYPE_ACADEMIC_STATUS,
                'label' => 'Status Kemahasiswaan Aktif',
                'operator' => '==',
                'expected_value' => 'aktif',
                'is_mandatory' => true,
                'source_reference' => "Ditemukan kata kunci status akademik 'aktif' pada dokumen",
            ];
        }

        // Jika tidak ada aturan yang terdeteksi, berikan aturan default aman untuk draf
        if (empty($rules)) {
            $rules = [
                [
                    'rule_type' => AcademicRule::TYPE_SEMESTER_MIN,
                    'label' => 'Semester Aktif Perkuliahan Minimal',
                    'operator' => '>=',
                    'expected_value' => '5',
                    'is_mandatory' => true,
                    'source_reference' => 'Nilai default panduan MBKM nasional (harus diverifikasi)',
                ],
                [
                    'rule_type' => AcademicRule::TYPE_SKS_MIN,
                    'label' => 'SKS Kumulatif Lulus Minimal',
                    'operator' => '>=',
                    'expected_value' => '80',
                    'is_mandatory' => true,
                    'source_reference' => 'Nilai default panduan MBKM nasional (harus diverifikasi)',
                ],
            ];
        }

        return [
            'success' => true,
            'source_type' => 'deterministic_fallback',
            'summary' => 'Kandidat aturan diekstrak menggunakan parser heuristik deterministik (mode aman offline).',
            'version_suggestion' => 'Draf Ekstraksi v' . now()->format('Y.m.d'),
            'rules' => $rules,
            'error' => null,
        ];
    }
}
