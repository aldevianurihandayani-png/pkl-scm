<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    /**
     * Menentukan folder view berdasarkan role pengguna.
     */
    private function getViewPrefix()
    {
        return auth()->user()->isSuperAdmin()
            ? 'admin.portfolios'
            : 'admin.portfolios-admin';
    }

    /**
     * Menentukan nama route berdasarkan role pengguna.
     */
    private function getRoutePrefix()
    {
        return auth()->user()->isSuperAdmin()
            ? 'admin.portfolios'
            : 'admin.portfolios-admin';
    }

    /**
     * Memeriksa hak akses Admin dan Super Admin.
     */
    private function checkAccess()
    {
        abort_unless(
            auth()->user()->isAdmin() || auth()->user()->isSuperAdmin(),
            403
        );
    }

    // Menampilkan daftar portofolio
    public function index()
    {
        $this->checkAccess();

        $portfolios = Portfolio::latest()->get();

        return view(
            $this->getViewPrefix() . '.index',
            compact('portfolios')
        );
    }

    // Menampilkan formulir tambah portofolio
    public function create()
    {
        $this->checkAccess();

        return view($this->getViewPrefix() . '.create');
    }

    // Menyimpan portofolio baru
    public function store(Request $request)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'label' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'alt' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('portfolios', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        Portfolio::create($validated);

        return redirect()
            ->route($this->getRoutePrefix() . '.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    // Menampilkan formulir edit portofolio
    public function edit(Portfolio $portfolio)
    {
        $this->checkAccess();

        return view(
            $this->getViewPrefix() . '.edit',
            compact('portfolio')
        );
    }

    // Memperbarui portofolio
    public function update(Request $request, Portfolio $portfolio)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'label' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'alt' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }

            $validated['image'] = $request->file('image')
                ->store('portfolios', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $portfolio->update($validated);

        return redirect()
            ->route($this->getRoutePrefix() . '.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    // Menghapus portofolio
    public function destroy(Portfolio $portfolio)
    {
        $this->checkAccess();

        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        $portfolio->delete();

        return redirect()
            ->route($this->getRoutePrefix() . '.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }
}
