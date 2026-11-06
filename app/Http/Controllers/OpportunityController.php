<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use App\Models\StudentProfile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OpportunityController extends Controller
{
    /**
     * Halaman Katalog Peluang Magang Publik.
     */
    public function index(): View
    {
        return view('opportunities.index');
    }

    /**
     * Halaman Detail Peluang Magang.
     */
    public function show(int $id, Request $request): View
    {
        $opportunity = Opportunity::with(['company', 'programs.institution', 'employerRequirements'])
            ->findOrFail($id);

        $user = $request->user();
        $studentProfile = null;

        if ($user && $user->isMahasiswa()) {
            $studentProfile = StudentProfile::with('program')->where('user_id', $user->id)->first();
        }

        return view('opportunities.show', [
            'opportunity' => $opportunity,
            'studentProfile' => $studentProfile,
        ]);
    }
}
