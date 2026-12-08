<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    // Menampilkan daftar admin dan pendaftaran yang menunggu persetujuan
    public function index()
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $admins = User::where('role', 'admin')
            ->where('status', 'approved')
            ->latest()
            ->get();

        $pendingAdmins = User::where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.admin.index', compact('admins', 'pendingAdmins'));
    }

    // Menampilkan formulir tambah admin
    public function create()
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        return view('admin.admin.create');
    }

    // Menyimpan admin baru
    public function store(Request $request)
    {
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
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Admin berhasil ditambahkan.');
    }

    // Menyetujui pendaftaran dan menentukan role akun
    public function approve(Request $request, $id)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $request->validate([
            'role' => ['required', 'in:admin,super_admin'],
        ]);

        $user = User::where('status', 'pending')->findOrFail($id);

        $user->update([
            'role' => $request->role,
            'status' => 'approved',
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Pendaftaran akun berhasil disetujui.');
    }

    // Menolak pendaftaran akun
    public function reject($id)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $user = User::where('status', 'pending')->findOrFail($id);

        $user->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Pendaftaran akun berhasil ditolak.');
    }

    // Menampilkan halaman edit admin
    public function edit($id)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $admin = User::where('role', 'admin')
            ->where('status', 'approved')
            ->findOrFail($id);

        return view('admin.admin.edit', compact('admin'));
    }

    // Menyimpan perubahan data admin
    public function update(Request $request, $id)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403);

        $admin = User::where('role', 'admin')
            ->where('status', 'approved')
            ->findOrFail($id);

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

        $admin = User::where('role', 'admin')
            ->where('status', 'approved')
            ->findOrFail($id);

        $admin->delete();

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Akun Admin berhasil dihapus.');
    }
}
