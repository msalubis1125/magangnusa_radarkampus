<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Institution;
use App\Models\Opportunity;
use App\Models\Program;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Beranda publik MAGANGNUSA.
     */
    public function index(): View
    {
        $institutionCount = Institution::count();
        $programCount = Program::count();
        $companyCount = Company::count();
        $opportunityCount = Opportunity::active()->count();

        return view('home', [
            'institutionCount' => $institutionCount,
            'programCount' => $programCount,
            'companyCount' => $companyCount,
            'opportunityCount' => $opportunityCount,
        ]);
    }
}
