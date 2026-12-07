<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCompanyProfileController extends Controller
{
    // Menampilkan seluruh data profil perusahaan
    public function index()
    {
        $companies = CompanyProfile::latest()->get();

        return view('admin.company-profile.index', compact('companies'));
    }

    // Menampilkan halaman tambah profil perusahaan
    public function create()
    {
        return view('admin.company-profile.create');
    }

    // Menyimpan profil perusahaan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'about' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('company', 'public');
        }

        CompanyProfile::create($validated);

        return redirect()
            ->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    // Menampilkan halaman edit profil perusahaan
    public function edit(CompanyProfile $company_profile)
    {
        return view('admin.company-profile.edit', [
            'company' => $company_profile
        ]);
    }

    // Memperbarui profil perusahaan
    public function update(Request $request, CompanyProfile $company_profile)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'about' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($company_profile->logo) {
                Storage::disk('public')->delete($company_profile->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('company', 'public');
        }

        $company_profile->update($validated);

        return redirect()
            ->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    // Menghapus profil perusahaan
    public function destroy(CompanyProfile $company_profile)
    {
        if ($company_profile->logo) {
            Storage::disk('public')->delete($company_profile->logo);
        }

        $company_profile->delete();

        return redirect()
            ->route('admin.company-profile.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}