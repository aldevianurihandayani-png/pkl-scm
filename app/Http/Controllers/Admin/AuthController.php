<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('admin.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Periksa status persetujuan akun
            if (!$user->isApproved()) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akun kamu belum disetujui atau pendaftaran ditolak.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            // Periksa hak akses pengguna
            if (!in_array($user->role, ['admin', 'super_admin'])) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akun tidak memiliki akses ke dashboard admin.',
                ])->onlyInput('email');
            }

            // Arahkan sesuai role
            if ($user->isSuperAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('admin.dashboard-admin');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
