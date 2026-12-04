<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('sort_order')
            ->latest()
            ->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'project_description' => 'nullable|string',
            'project_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'service_category' => 'nullable|string|max:255',

            'statistic_value' => 'nullable|string|max:255',
            'statistic_description' => 'nullable|string|max:255',

            'rating' => 'required|integer|min:1|max:5',
            'testimonial' => 'required|string',

            'client_name' => 'required|string|max:255',
            'client_position' => 'nullable|string|max:255',
            'client_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'is_verified' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('project_image')) {
            $validated['project_image'] = $request->file('project_image')
                ->store('testimonials/projects', 'public');
        }

        if ($request->hasFile('client_photo')) {
            $validated['client_photo'] = $request->file('client_photo')
                ->store('testimonials/clients', 'public');
        }

        $validated['is_verified'] = $request->boolean('is_verified');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Testimonial::create($validated);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function show(Testimonial $testimonial)
    {
        return redirect()->route('admin.testimonials.index');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'project_description' => 'nullable|string',
            'project_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'service_category' => 'nullable|string|max:255',

            'statistic_value' => 'nullable|string|max:255',
            'statistic_description' => 'nullable|string|max:255',

            'rating' => 'required|integer|min:1|max:5',
            'testimonial' => 'required|string',

            'client_name' => 'required|string|max:255',
            'client_position' => 'nullable|string|max:255',
            'client_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'is_verified' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('project_image')) {
            if ($testimonial->project_image) {
                Storage::disk('public')->delete($testimonial->project_image);
            }

            $validated['project_image'] = $request->file('project_image')
                ->store('testimonials/projects', 'public');
        }

        if ($request->hasFile('client_photo')) {
            if ($testimonial->client_photo) {
                Storage::disk('public')->delete($testimonial->client_photo);
            }

            $validated['client_photo'] = $request->file('client_photo')
                ->store('testimonials/clients', 'public');
        }

        $validated['is_verified'] = $request->boolean('is_verified');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $testimonial->update($validated);

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->project_image) {
            Storage::disk('public')->delete($testimonial->project_image);
        }

        if ($testimonial->client_photo) {
            Storage::disk('public')->delete($testimonial->client_photo);
        }

        $testimonial->delete();

        return redirect()
            ->route('admin.testimonials.index')
            ->with('success', 'Testimoni berhasil dihapus.');
    }
}
