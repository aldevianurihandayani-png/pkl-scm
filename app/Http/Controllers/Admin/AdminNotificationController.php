<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    // Menampilkan semua notifikasi milik admin yang sedang login
    public function index()
    {
        $notifications = auth()->user()
            ->adminNotifications()
            ->latest()
            ->get();

        return view('admin.notifications.index', compact('notifications'));
    }

    // Menandai notifikasi sebagai sudah dibaca
    public function read(AdminNotification $notification)
    {
        // Pastikan notifikasi milik admin yang sedang login
        abort_unless(
            $notification->user_id === auth()->id(),
            403
        );

        // Tandai sudah dibaca
        if (!$notification->read_at) {
            $notification->update([
                'read_at' => now(),
            ]);
        }

        // Arahkan ke halaman terkait
        if ($notification->url) {
            return redirect($notification->url);
        }

        return redirect()->route('admin.notifications.index');
    }

    // Menandai semua notifikasi sebagai sudah dibaca
    public function readAll()
    {
        auth()->user()
            ->adminNotifications()
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }
}
