<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    /**
     * Ambil instansi mitra aktif milik user perusahaan.
     */
    protected function getActiveCompany(User $user): Company
    {
        $membership = $user->memberships()
            ->where('role', User::ROLE_PERUSAHAAN)
            ->where('status', 'active')
            ->first();

        if (! $membership || ! $membership->company) {
            abort(403, 'Akses Ditolak: Anda tidak terdaftar sebagai perwakilan perusahaan aktif.');
        }

        return $membership->company;
    }

    /**
     * Formulir pengaturan dan profil perusahaan.
     */
    public function edit(Request $request): View
    {
        $company = $this->getActiveCompany($request->user());

        return view('perusahaan.profile.edit', [
            'company' => $company,
            'user' => $request->user(),
        ]);
    }

    /**
     * Perbarui data profil dan kebijakan instansi.
     */
    public function update(Request $request): RedirectResponse
    {
        $company = $this->getActiveCompany($request->user());

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'url', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'contact_person' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'default_work_mode' => ['required', 'in:wfo,hybrid,remote'],
            'work_hours_per_week' => ['required', 'integer', 'min:10', 'max:60'],
            'selection_method' => ['required', 'in:portfolio_interview,technical_test,interview_only,fast_track'],
        ]);

        $company->update($validated);

        AuditService::log(
            'update_company_profile',
            $company,
            "Pengelola {$request->user()->name} memperbarui data profil & pengaturan instansi {$company->name}",
            ['company_id' => $company->id]
        );

        return redirect()->route('perusahaan.profil.edit')
            ->with('status', 'Profil dan pengaturan instansi berhasil diperbarui!');
    }
}
