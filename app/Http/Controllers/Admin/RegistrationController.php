<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // Menampilkan halaman pendaftaran
    public function showRegister()
    {
        return view('admin.register');
    }

    // Memproses pendaftaran akun
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'admin',
            'status' => 'pending',
        ]);

        return redirect()
            ->route('admin.login')
            ->with('success', 'Pendaftaran berhasil. Silakan tunggu persetujuan Super Admin.');
    }
}
