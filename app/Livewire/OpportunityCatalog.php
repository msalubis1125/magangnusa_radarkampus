<?php

namespace App\Livewire;

use App\Models\Opportunity;
use App\Models\Program;
use Livewire\Component;
use Livewire\WithPagination;

class OpportunityCatalog extends Component
{
    use WithPagination;

    public string $search = '';
    public string $workMode = 'all';
    public string $partnershipStatus = 'all';
    public ?int $programId = null;
    public string $viewMode = 'grid'; // 'grid' | 'map'

    protected $queryString = [
        'search' => ['except' => ''],
        'workMode' => ['except' => 'all'],
        'partnershipStatus' => ['except' => 'all'],
        'programId' => ['except' => null],
        'viewMode' => ['except' => 'grid'],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingWorkMode(): void
    {
        $this->resetPage();
    }

    public function updatingPartnershipStatus(): void
    {
        $this->resetPage();
    }

    public function updatingProgramId(): void
    {
        $this->resetPage();
    }

    public function setViewMode(string $mode): void
    {
        if (in_array($mode, ['grid', 'map'])) {
            $this->viewMode = $mode;
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'workMode', 'partnershipStatus', 'programId', 'viewMode']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Opportunity::with(['company', 'programs'])
            ->search($this->search)
            ->workMode($this->workMode);

        if ($this->programId) {
            $query->forProgram($this->programId);
        }

        if ($this->partnershipStatus !== 'all') {
            $query->whereHas('company', function ($q) {
                $q->where('partnership_status', $this->partnershipStatus);
            });
        }

        // Urutkan: yang aktif lebih dahulu, kemudian deadline terdekat
        $opportunities = (clone $query)->orderByRaw("CASE WHEN status = 'aktif' THEN 1 ELSE 2 END")
            ->orderBy('application_deadline', 'asc')
            ->paginate(6);

        // Ambil data geospasial untuk peta interaktif Leaflet
        $mapOpportunities = (clone $query)->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        $mapData = $mapOpportunities->map(function ($opp) {
            $jurusans = $opp->is_all_majors 
                ? 'Semua Jurusan (Nasional)' 
                : $opp->programs->map(fn($p) => preg_replace('/\s*\[.*?\]/', '', $p->name))->unique()->implode(', ');

            return [
                'id' => $opp->id,
                'title' => $opp->title,
                'company_name' => $opp->company->name,
                'location' => $opp->location,
                'work_mode' => $opp->work_mode,
                'work_mode_label' => $opp->work_mode_label,
                'is_all_majors' => $opp->is_all_majors,
                'jurusans' => $jurusans ?: 'Semua Jurusan',
                'quota' => $opp->quota,
                'deadline' => $opp->application_deadline->format('d M Y'),
                'url' => route('peluang.show', $opp->id),
                'lat' => (float) $opp->latitude,
                'lng' => (float) $opp->longitude,
            ];
        })->values();

        $programs = Program::with('institution')->where('is_active', true)->get();

        return view('livewire.opportunity-catalog', [
            'opportunities' => $opportunities,
            'programs' => $programs,
            'mapData' => $mapData,
        ]);
    }
}
