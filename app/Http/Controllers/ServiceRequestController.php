<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    // Menampilkan daftar permintaan layanan
    public function index()
    {
        $serviceRequests = ServiceRequest::with('contactMessage')
            ->latest()
            ->get();

        return view('admin.service-requests.index', compact('serviceRequests'));
    }

    // Mengubah pesan masuk menjadi permintaan layanan
    public function store(ContactMessage $contactMessage)
    {
        if ($contactMessage->serviceRequest()->exists()) {
            return redirect()
                ->route('admin.service-requests.index')
                ->with('error', 'Pesan ini sudah menjadi permintaan layanan.');
        }

        ServiceRequest::create([
            'contact_message_id' => $contactMessage->id,
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('admin.service-requests.index')
            ->with('success', 'Pesan berhasil ditambahkan ke Permintaan Layanan.');
    }

    // Melihat detail permintaan layanan
    public function show(ServiceRequest $serviceRequest)
    {
        $serviceRequest->load('contactMessage');

        return view('admin.service-requests.show', compact('serviceRequest'));
    }

    // Memperbarui status permintaan layanan
public function update(Request $request, ServiceRequest $serviceRequest)
{
    $validated = $request->validate([
        'status' => 'required|in:menunggu,disetujui,berjalan,selesai,ditolak',
        'admin_notes' => 'nullable|string',
    ]);

    // Simpan status permintaan layanan
    $serviceRequest->update($validated);

    // Kirim notifikasi jika status berubah
    if ($serviceRequest->wasChanged('status')) {
        $serviceRequest->load('contactMessage');

        $admins = User::whereIn('role', ['admin', 'super_admin'])
            ->where('notify_service_requests', true)
            ->get();

        foreach ($admins as $admin) {
            $admin->adminNotifications()->create([
                'title' => 'Status Permintaan Layanan Berubah',
                'message' => 'Permintaan layanan dari '
                    . $serviceRequest->contactMessage->name
                    . ' berubah menjadi '
                    . ucfirst($serviceRequest->status) . '.',
                'type' => 'service_request',
                'url' => route('admin.service-requests.show', $serviceRequest->id),
            ]);
        }
    }

    return redirect()
        ->route('admin.service-requests.show', $serviceRequest->id)
        ->with('success', 'Permintaan layanan berhasil diperbarui.');
}

    // Menghapus permintaan layanan
    public function destroy(ServiceRequest $serviceRequest)
    {
        $serviceRequest->delete();

        return redirect()
            ->route('admin.service-requests.index')
            ->with('success', 'Permintaan layanan berhasil dihapus.');
    }
}
