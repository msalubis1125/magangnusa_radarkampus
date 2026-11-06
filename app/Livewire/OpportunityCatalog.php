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

    protected $queryString = [
        'search' => ['except' => ''],
        'workMode' => ['except' => 'all'],
        'partnershipStatus' => ['except' => 'all'],
        'programId' => ['except' => null],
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

    public function resetFilters(): void
    {
        $this->reset(['search', 'workMode', 'partnershipStatus', 'programId']);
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
        $opportunities = $query->orderByRaw("CASE WHEN status = 'aktif' THEN 1 ELSE 2 END")
            ->orderBy('application_deadline', 'asc')
            ->paginate(6);

        $programs = Program::with('institution')->where('is_active', true)->get();

        return view('livewire.opportunity-catalog', [
            'opportunities' => $opportunities,
            'programs' => $programs,
        ]);
    }
}
