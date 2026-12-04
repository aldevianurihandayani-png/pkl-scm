<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    // Menampilkan daftar admin
    public function index()
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $admins = User::where('role', 'admin')
            ->latest()
            ->get();

        return view('admin.admin.index', compact('admins'));
    }

    // Menampilkan formulir tambah admin
    public function create()
    {
        // TAMBAHKAN BARIS INI
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return view('admin.admin.create');
    }

    // Menyimpan admin baru
    public function store(Request $request)
    {
        // TAMBAHKAN BARIS INI
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Admin berhasil ditambahkan.');
    }

    // Menampilkan halaman edit admin
    public function edit($id)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $admin = User::where('role', 'admin')->findOrFail($id);

        return view('admin.admin.edit', compact('admin'));
    }

    // Menyimpan perubahan data admin
    public function update(Request $request, $id)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $admin = User::where('role', 'admin')->findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $admin->id,
            ],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    // Menghapus akun admin
    public function destroy($id)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        // Memastikan hanya akun dengan role admin yang bisa dihapus
        $admin = User::where('role', 'admin')->findOrFail($id);

        $admin->delete();

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Akun Admin berhasil dihapus.');
    }
}