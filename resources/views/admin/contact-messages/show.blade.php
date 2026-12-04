<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesan - SCM Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    @include('admin.partials.sidebar')

    <main class="dashboard-main">

        @include('admin.partials.navbar', [
            'pageTitle' => 'Detail Pesan Masuk',
            'pageDescription' => 'Lihat informasi lengkap konsultasi calon klien.'
        ])

        <div class="dashboard-content">
            <section class="management-page">

                <div class="management-heading">
                    <div>
                        <h2>Detail Pesan</h2>
                        <p>Informasi lengkap pesan konsultasi dari pengunjung.</p>
                    </div>

                    <a href="{{ route('admin.contact-messages.index') }}" class="btn-edit">
                        Kembali
                    </a>
                </div>
                
                @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi kesalahan!</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                <div class="testimonial-form-card">

                    <div class="form-section">
                        <h3>Informasi Pengirim</h3>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" value="{{ $contactMessage->name }}" readonly>
                            </div>

                            <div class="form-group">
                                <label>Nama Perusahaan</label>
                                <input type="text" value="{{ $contactMessage->company ?: '-' }}" readonly>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="text" value="{{ $contactMessage->email }}" readonly>
                            </div>

                            <div class="form-group">
                                <label>Nomor WhatsApp</label>
                                <input type="text" value="{{ $contactMessage->whatsapp }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Informasi Konsultasi</h3>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Layanan yang Diminati</label>
                                <input type="text" value="{{ $contactMessage->service }}" readonly>
                            </div>

                            <div class="form-group">
                                <label>Tanggal Pesan</label>
                                <input type="text" value="{{ $contactMessage->created_at->format('d/m/Y H:i') }}" readonly>
                            </div>

                            <div class="form-group full-width">
                                <label>Deskripsi Kebutuhan</label>
                                <textarea readonly>{{ $contactMessage->message }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Status Pesan</h3>

                        <form action="{{ route('admin.contact-messages.update-status', $contactMessage->id) }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <label for="status">Pilih Status</label>

                                <select name="status" id="status" required>
                                    <option value="baru" {{ $contactMessage->status === 'baru' ? 'selected' : '' }}>
                                        Baru
                                    </option>

                                    <option value="diproses" {{ $contactMessage->status === 'diproses' ? 'selected' : '' }}>
                                        Diproses
                                    </option>

                                    <option value="selesai" {{ $contactMessage->status === 'selesai' ? 'selected' : '' }}>
                                        Selesai
                                    </option>
                                </select>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn-edit">
                                    Simpan Status
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="form-section">
                        <h3>Hubungi Pengirim</h3>

                        @php
                            $whatsapp = preg_replace('/[^0-9]/', '', $contactMessage->whatsapp);

                            if (str_starts_with($whatsapp, '0')) {
                                $whatsapp = '62' . substr($whatsapp, 1);
                            }
                        @endphp

                        <a href="https://wa.me/{{ $whatsapp }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn-edit">
                            Hubungi melalui WhatsApp
                        </a>
                        <div class="form-actions" style="margin-top: 20px;">
    @if (!$contactMessage->serviceRequest)
        <form action="{{ route('admin.service-requests.store', $contactMessage->id) }}"
              method="POST"
              onsubmit="return confirm('Jadikan pesan ini sebagai Permintaan Layanan?')">
            @csrf

            <button type="submit" class="btn-edit">
                Jadikan Permintaan Layanan
            </button>
        </form>
    @else
        <p class="form-feedback success">
            Pesan ini sudah terdaftar sebagai Permintaan Layanan.
        </p>
    @endif
</div>
                    </div>

                </div>

            </section>
        </div>

    </main>

</div>

</body>
</html>
