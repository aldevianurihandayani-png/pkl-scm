<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BusinessUnitController extends Controller
{
    public function index()
    {
        $businessUnits = BusinessUnit::orderBy('sort_order')
            ->latest()
            ->get();

        return view('admin.business-units.index', compact('businessUnits'));
    }

    public function create()
    {
        return view('admin.business-units.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['logo'] = $request->file('logo')
            ->store('business-units', 'public');

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $request->input('sort_order', 0);

        BusinessUnit::create($validated);

        return redirect()
            ->route('admin.business-units.index')
            ->with('success', 'Logo unit bisnis berhasil ditambahkan.');
    }

    public function edit(BusinessUnit $businessUnit)
    {
        return view('admin.business-units.edit', compact('businessUnit'));
    }

    public function update(Request $request, BusinessUnit $businessUnit)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('logo')) {
            if ($businessUnit->logo) {
                Storage::disk('public')->delete($businessUnit->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('business-units', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $businessUnit->update($validated);

        return redirect()
            ->route('admin.business-units.index')
            ->with('success', 'Logo unit bisnis berhasil diperbarui.');
    }

    public function destroy(BusinessUnit $businessUnit)
    {
        if ($businessUnit->logo) {
            Storage::disk('public')->delete($businessUnit->logo);
        }

        $businessUnit->delete();

        return redirect()
            ->route('admin.business-units.index')
            ->with('success', 'Logo unit bisnis berhasil dihapus.');
    }
}
