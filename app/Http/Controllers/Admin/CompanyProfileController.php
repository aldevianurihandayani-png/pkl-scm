<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    // Menampilkan halaman edit profil perusahaan
    public function edit()
    {
        // Pastikan hanya Super Admin yang dapat mengakses
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }

        // Ambil data profil perusahaan
        // Jika belum ada, gunakan data baru
        $companyProfile = CompanyProfile::firstOrNew(
            [],
            ['company_name' => 'Shafwah Creative Marketing']
        );

        return view('admin.company-profile.edit', compact('companyProfile'));
    }

    // Menyimpan perubahan profil perusahaan
    public function update(Request $request)
    {
        // Pastikan hanya Super Admin yang dapat mengakses
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Kamu tidak memiliki akses ke halaman ini.');
        }

        // Validasi data
        
$validated = $request->validate([
    // Identitas perusahaan
    'company_name' => 'required|string|max:255',
    'tagline' => 'nullable|string|max:255',
    'short_description' => 'nullable|string',
    'description' => 'nullable|string',

    // Visi dan Misi
    'vision' => 'nullable|string',
    'missions' => 'nullable|array',
    'missions.*' => 'nullable|string',

    // Core Values
    'core_values' => 'nullable|array',
    'core_values.*.title' => 'nullable|string|max:255',
    'core_values.*.description' => 'nullable|string',

    // Keunggulan SCM
    'advantages' => 'nullable|array',
    'advantages.*.title' => 'nullable|string|max:255',
    'advantages.*.description' => 'nullable|string',

    // Alur Kerja
    'workflows' => 'nullable|array',
    'workflows.*.title' => 'nullable|string|max:255',
    'workflows.*.description' => 'nullable|string',

    // Kontak perusahaan
    'address' => 'nullable|string',
    'phone' => 'nullable|string|max:30',
    'whatsapp' => 'nullable|string|max:30',
    'email' => 'nullable|email|max:255',
    'website' => 'nullable|string|max:255',

    // Media sosial
    'instagram' => 'nullable|string|max:255',
    'facebook' => 'nullable|string|max:255',
    'tiktok' => 'nullable|string|max:255',
    'youtube' => 'nullable|string|max:255',
]);


        // Ambil profil pertama atau buat data baru
        $companyProfile = CompanyProfile::firstOrNew();

        // Simpan data profil
        $companyProfile->fill($validated);
        $companyProfile->save();

        return redirect()
            ->route('admin.company-profile.edit')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
