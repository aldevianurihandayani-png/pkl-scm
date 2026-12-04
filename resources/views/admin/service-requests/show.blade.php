<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Permintaan Layanan | SCM Admin</title>

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    @include('admin.partials.sidebar')

    <main class="dashboard-main">

        @include('admin.partials.navbar', [
            'pageTitle' => 'Detail Permintaan Layanan',
            'pageDescription' => 'Lihat informasi dan kelola tindak lanjut permintaan klien.'
        ])

        <div class="dashboard-content">
            <section class="management-page">

                <div class="form-actions" style="margin-bottom: 20px;">
                    <a href="{{ route('admin.service-requests.index') }}" class="btn-edit">
                        Kembali
                    </a>
                </div>

                @if (session('success'))
                    <div class="form-feedback success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="testimonial-form-card">

                    <div class="form-section">
                        <h3>Informasi Klien</h3>

                        <div class="form-grid">

                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text"
                                    value="{{ $serviceRequest->contactMessage->name }}"
                                    readonly>
                            </div>

                            <div class="form-group">
                                <label>Nama Perusahaan</label>
                                <input type="text"
                                    value="{{ $serviceRequest->contactMessage->company ?: '-' }}"
                                    readonly>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="text"
                                    value="{{ $serviceRequest->contactMessage->email }}"
                                    readonly>
                            </div>

                            <div class="form-group">
                                <label>Nomor WhatsApp</label>
                                <input type="text"
                                    value="{{ $serviceRequest->contactMessage->whatsapp }}"
                                    readonly>
                            </div>

                            <div class="form-group">
                                <label>Layanan yang Diminati</label>
                                <input type="text"
                                    value="{{ $serviceRequest->contactMessage->service }}"
                                    readonly>
                            </div>

                            <div class="form-group">
                                <label>Tanggal Permintaan</label>
                                <input type="text"
                                    value="{{ $serviceRequest->created_at->format('d/m/Y H:i') }}"
                                    readonly>
                            </div>

                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Deskripsi Kebutuhan</h3>

                        <div class="form-group">
                            <textarea rows="5" readonly>{{ $serviceRequest->contactMessage->message }}</textarea>
                        </div>
                    </div>

                    <form action="{{ route('admin.service-requests.update', $serviceRequest->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="form-section">
                            <h3>Pengelolaan Permintaan</h3>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label for="status">Status Permintaan</label>

                                    <select name="status" id="status" required>
                                        <option value="menunggu" {{ $serviceRequest->status == 'menunggu' ? 'selected' : '' }}>
                                            Menunggu
                                        </option>

                                        <option value="disetujui" {{ $serviceRequest->status == 'disetujui' ? 'selected' : '' }}>
                                            Disetujui
                                        </option>

                                        <option value="berjalan" {{ $serviceRequest->status == 'berjalan' ? 'selected' : '' }}>
                                            Berjalan
                                        </option>

                                        <option value="selesai" {{ $serviceRequest->status == 'selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>

                                        <option value="ditolak" {{ $serviceRequest->status == 'ditolak' ? 'selected' : '' }}>
                                            Ditolak
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="admin_notes">Catatan Admin</label>

                                    <textarea
                                        name="admin_notes"
                                        id="admin_notes"
                                        rows="4"
                                        placeholder="Tambahkan catatan tindak lanjut permintaan...">{{ old('admin_notes', $serviceRequest->admin_notes) }}</textarea>
                                </div>

                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-edit">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>

            </section>
        </div>

    </main>
</div>

</body>
</html>
