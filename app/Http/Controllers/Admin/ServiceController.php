<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ServiceController extends Controller
{
    /**
     * Menentukan folder view berdasarkan role pengguna.
     */
    private function getViewPrefix()
    {
        return auth()->user()->isSuperAdmin()
            ? 'admin.services'
            : 'admin.services-admin';
    }

    /**
     * Menentukan nama route berdasarkan role pengguna.
     */
    private function getRoutePrefix()
    {
        return auth()->user()->isSuperAdmin()
            ? 'admin.services'
            : 'admin.services-admin';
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

    /**
     * Menampilkan daftar layanan.
     */
    public function index()
    {
        $this->checkAccess();

        $services = Service::with(['media', 'scopes'])
            ->orderBy('sort_order', 'asc')
            ->get();

        return view(
            $this->getViewPrefix() . '.index',
            compact('services')
        );
    }

    /**
     * Menampilkan formulir tambah layanan.
     */
    public function create()
    {
        $this->checkAccess();

        return view($this->getViewPrefix() . '.create');
    }

    /**
     * Menyimpan layanan baru beserta gambar dan lingkup.
     */
    public function store(Request $request)
    {
        $this->checkAccess();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'display_type' => ['required', 'in:carousel,floating,scrolling'],
            'sort_order' => ['nullable', 'integer', 'min:1'],

            'scopes' => ['nullable', 'array', 'max:30'],
            'scopes.*.name' => ['nullable', 'string', 'max:255'],

            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'display_type.required' => 'Tipe tampilan wajib dipilih.',
            'display_type.in' => 'Tipe tampilan tidak valid.',
            'sort_order.integer' => 'Urutan harus berupa angka.',
            'sort_order.min' => 'Urutan minimal adalah 1.',

            'scopes.max' => 'Maksimal 30 lingkup layanan.',
            'scopes.*.name.max' => 'Nama lingkup maksimal 255 karakter.',

            'images.max' => 'Maksimal unggah 10 gambar sekaligus.',
            'images.*.image' => 'File yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 5 MB.',
        ]);

        // Membuat slug unik.
        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (Service::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Menyimpan data layanan.
        $service = Service::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'display_type' => $validated['display_type'],
            'is_featured' => $request->boolean('is_featured'),
            'show_in_footer' => $request->boolean('show_in_footer'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order']
                ?? ((Service::max('sort_order') ?? 0) + 1),
        ]);

        // Menyimpan lingkup layanan.
        $this->saveScopes($request, $service);

        // Menyimpan gambar layanan.
        $this->saveImages($request, $service);

        return redirect()
            ->route($this->getRoutePrefix() . '.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit layanan.
     */
    public function edit($id)
    {
        $this->checkAccess();

        $service = Service::with(['media', 'scopes'])
            ->findOrFail($id);

        return view(
            $this->getViewPrefix() . '.edit',
            compact('service')
        );
    }

    /**
     * Memperbarui layanan, lingkup, dan menambahkan gambar baru.
     */
    public function update(Request $request, $id)
    {
        $this->checkAccess();

        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'display_type' => ['required', 'in:carousel,floating,scrolling'],
            'sort_order' => ['required', 'integer', 'min:1'],

            'scopes' => ['nullable', 'array', 'max:30'],
            'scopes.*.name' => ['nullable', 'string', 'max:255'],

            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'display_type.required' => 'Tipe tampilan wajib dipilih.',
            'display_type.in' => 'Tipe tampilan tidak valid.',
            'sort_order.required' => 'Urutan layanan wajib diisi.',
            'sort_order.integer' => 'Urutan harus berupa angka.',
            'sort_order.min' => 'Urutan minimal adalah 1.',

            'scopes.max' => 'Maksimal 30 lingkup layanan.',
            'scopes.*.name.max' => 'Nama lingkup maksimal 255 karakter.',

            'images.max' => 'Maksimal unggah 10 gambar sekaligus.',
            'images.*.image' => 'File yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 5 MB.',
        ]);

        // Membuat slug baru jika nama layanan berubah.
        if ($service->name !== $validated['name']) {
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $counter = 1;

            while (
                Service::where('slug', $slug)
                    ->where('id', '!=', $service->id)
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            $service->slug = $slug;
        }

        // Memperbarui data layanan.
        $service->update([
            'name' => $validated['name'],
            'slug' => $service->slug,
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'display_type' => $validated['display_type'],
            'is_featured' => $request->boolean('is_featured'),
            'show_in_footer' => $request->boolean('show_in_footer'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'],
        ]);

        // Memperbarui lingkup jika input lingkup dikirim.
        $this->saveScopes($request, $service);

        // Menambahkan gambar baru tanpa menghapus gambar lama.
        $this->saveImages($request, $service);

        return redirect()
            ->route($this->getRoutePrefix() . '.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    /**
     * Menyimpan atau memperbarui lingkup layanan.
     */
    private function saveScopes(Request $request, Service $service)
    {
        // Jangan mengubah lingkup jika input tidak dikirim.
        if (!$request->has('scopes')) {
            return;
        }

        $scopes = collect($request->input('scopes', []))
            ->pluck('name')
            ->map(fn ($name) => trim((string) $name))
            ->filter(fn ($name) => $name !== '')
            ->values();

        // Menghapus lingkup lama.
        $service->scopes()->delete();

        // Menyimpan lingkup terbaru.
        foreach ($scopes as $index => $scopeName) {
            $service->scopes()->create([
                'name' => $scopeName,
                'sort_order' => $index + 1,
            ]);
        }
    }

    /**
     * Menyimpan beberapa gambar ke folder dan database.
     */
    private function saveImages(Request $request, Service $service)
    {
        $images = $request->file('images', []);

        if (empty($images)) {
            return;
        }

        $destination = public_path('assets/img/layanan');

        File::ensureDirectoryExists($destination);

        $mediaCount = $service->media()->count();

        foreach ($images as $index => $image) {
            $filename = $service->slug
                . '-' . Str::random(12)
                . '.' . $image->extension();

            $image->move($destination, $filename);

            ServiceMedia::create([
                'service_id' => $service->id,
                'file_path' => 'assets/img/layanan/' . $filename,
                'alt_text' => $service->name,
                'media_type' => 'image',
                'sort_order' => $mediaCount + $index + 1,
                'is_primary' => ($mediaCount === 0 && $index === 0),
            ]);
        }
    }

    /**
     * Menghapus layanan beserta file gambarnya.
     */
    public function destroy($id)
    {
        $this->checkAccess();

        $service = Service::with('media')->findOrFail($id);

        // Menghapus file gambar dari folder.
        foreach ($service->media as $media) {
            $filePath = public_path($media->file_path);

            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        // Data service_media dan service_scopes ikut terhapus
        // melalui cascadeOnDelete().
        $service->delete();

        return redirect()
            ->route($this->getRoutePrefix() . '.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
