<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    // Menampilkan halaman pengaturan
    public function index()
    {
        return view('admin.settings.index');
    }

    // Memperbarui profil admin
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }

    // Memperbarui password admin
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = auth()->user();

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Password berhasil diperbarui.');
    }


    // Memperbarui preferensi notifikasi admin
    public function updateNotifications(Request $request)
    {
        $user = auth()->user();

        $user->notify_new_messages = $request->boolean('notify_new_messages');
        $user->notify_service_requests = $request->boolean('notify_service_requests');

        $user->save();

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Preferensi notifikasi berhasil diperbarui.');
    }

}
