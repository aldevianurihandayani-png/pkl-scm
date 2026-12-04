<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    // Menyimpan pesan konsultasi dari halaman publik
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'whatsapp' => 'required|string|max:30',
            'service' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Simpan pesan konsultasi
        $contactMessage = ContactMessage::create([
            'name' => $validated['name'],
            'company' => $validated['company'] ?? null,
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'service' => $validated['service'],
            'message' => $validated['message'],
            'status' => 'baru',
        ]);

        // Kirim notifikasi ke admin yang mengaktifkan notifikasi pesan baru
        $admins = User::whereIn('role', ['admin', 'super_admin'])
            ->where('notify_new_messages', true)
            ->get();

        foreach ($admins as $admin) {
            $admin->adminNotifications()->create([
                'title' => 'Pesan Konsultasi Baru',
                'message' => 'Ada pesan konsultasi baru dari ' . $contactMessage->name . '.',
                'type' => 'message',
                'url' => route('admin.contact-messages.show', $contactMessage->id),
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Permintaan konsultasi berhasil dikirim. Tim SCM akan segera menghubungi Anda.');
    }

    // Menampilkan daftar pesan masuk
    public function index()
    {
        $messages = ContactMessage::latest()->get();

        return view('admin.contact-messages.index', compact('messages'));
    }

    // Menampilkan detail pesan
    public function show(ContactMessage $contactMessage)
    {
        return view('admin.contact-messages.show', compact('contactMessage'));
    }

    // Mengubah status pesan
    public function updateStatus(Request $request, ContactMessage $contactMessage)
    {
        $request->validate([
            'status' => 'required|in:baru,diproses,selesai',
        ]);

        $contactMessage->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', 'Status pesan berhasil diperbarui.');
    }

    // Menghapus pesan
    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return redirect()
            ->route('admin.contact-messages.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}
