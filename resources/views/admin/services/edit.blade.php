<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Layanan | SCM Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body class="dashboard-page">

<div class="dashboard-layout">

    {{-- Sidebar --}}
    @include('admin.partials.sidebar')

    <main class="dashboard-main">

        {{-- Navbar --}}
        @include('admin.partials.navbar', [
            'pageTitle' => 'Edit Layanan',
            'pageDescription' => 'Perbarui informasi layanan Shafwah Creative Marketing'
        ])

        <section class="dashboard-content">

            <div class="management-page service-form-page service-edit-page">

                {{-- Heading --}}
                <div class="management-heading">
                    <div>
                        <h2>Edit Layanan</h2>
                        <p>Perbarui informasi layanan yang sudah tersimpan.</p>
                    </div>

                    <a href="{{ route('admin.services.index') }}"
                       class="management-secondary-button service-back-button">
                        <span aria-hidden="true">&larr;</span>
                        Kembali
                    </a>
                </div>

                {{-- Pesan Validasi --}}
                @if ($errors->any())
                    <div class="form-alert form-alert-error">
                        <strong>Periksa kembali data yang dimasukkan.</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="management-form-card service-form-card">

                    <form action="{{ route('admin.services.update', $service->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        {{-- INFORMASI LAYANAN --}}
                        <div class="form-section service-form-section service-info-section">

                            <div class="service-section-heading">
                                <h3>Informasi Layanan</h3>
                                <p>Perbarui nama dan deskripsi layanan SCM.</p>
                            </div>

                            <div class="service-info-grid">

                                <div class="form-group">
                                    <label for="name">
                                        Nama Layanan <span>*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="name"
                                        name="name"
                                        value="{{ old('name', $service->name) }}"
                                        placeholder="Masukkan nama layanan"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="short_description">
                                        Deskripsi Singkat
                                    </label>

                                    <textarea
                                        id="short_description"
                                        name="short_description"
                                        rows="3"
                                        placeholder="Masukkan deskripsi singkat layanan"
                                    >{{ old('short_description', $service->short_description) }}</textarea>
                                </div>

                                <div class="form-group service-full-width">
                                    <label for="description">
                                        Deskripsi Lengkap
                                    </label>

                                    <textarea
                                        id="description"
                                        name="description"
                                        rows="5"
                                        placeholder="Masukkan deskripsi lengkap layanan"
                                    >{{ old('description', $service->description) }}</textarea>
                                </div>

                            </div>
                        </div>

                        {{-- PENGATURAN TAMPILAN --}}
                        <div class="form-section service-form-section service-display-section">

                            <div class="service-section-heading">
                                <h3>Pengaturan Tampilan</h3>
                                <p>Atur tipe dan urutan tampilan layanan.</p>
                            </div>

                            <div class="form-group">
                                <label for="display_type">
                                    Tipe Tampilan <span>*</span>
                                </label>

                                <select id="display_type" name="display_type" required>

                                    <option value="carousel"
                                        {{ old('display_type', $service->display_type) == 'carousel' ? 'selected' : '' }}>
                                        Carousel (Geser Gambar)
                                    </option>

                                    <option value="floating"
                                        {{ old('display_type', $service->display_type) == 'floating' ? 'selected' : '' }}>
                                        Floating (Elemen Melayang)
                                    </option>

                                    <option value="scrolling"
                                        {{ old('display_type', $service->display_type) == 'scrolling' ? 'selected' : '' }}>
                                        Scrolling (Pratinjau Bergulir)
                                    </option>

                                </select>
                            </div>

                            <div class="form-group">
                                <label for="sort_order">
                                    Urutan Layanan <span>*</span>
                                </label>

                                <input
                                    type="number"
                                    id="sort_order"
                                    name="sort_order"
                                    value="{{ old('sort_order', $service->sort_order) }}"
                                    min="1"
                                    required
                                >
                            </div>

                        </div>

                        {{-- PENGATURAN PUBLIKASI --}}
                        <div class="form-section service-form-section service-publication-section">

                            <div class="service-section-heading">
                                <h3>Pengaturan Publikasi</h3>
                                <p>Tentukan lokasi dan status penayangan layanan.</p>
                            </div>

                            <div class="form-checkbox-group">

                                <label class="form-checkbox-item">
                                    <input
                                        type="checkbox"
                                        name="is_featured"
                                        value="1"
                                        {{ old('is_featured', $service->is_featured) ? 'checked' : '' }}
                                    >

                                    <span>
                                        <strong>Tampilkan di Beranda</strong>
                                        <small>
                                            Tampilkan layanan pada bagian layanan unggulan halaman utama.
                                        </small>
                                    </span>
                                </label>

                                <label class="form-checkbox-item">
                                    <input
                                        type="checkbox"
                                        name="show_in_footer"
                                        value="1"
                                        {{ old('show_in_footer', $service->show_in_footer) ? 'checked' : '' }}
                                    >

                                    <span>
                                        <strong>Tampilkan di Footer</strong>
                                        <small>
                                            Tampilkan nama layanan pada bagian footer website.
                                        </small>
                                    </span>
                                </label>

                                <label class="form-checkbox-item">
                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', $service->is_active) ? 'checked' : '' }}
                                    >

                                    <span>
                                        <strong>Aktifkan Layanan</strong>
                                        <small>
                                            Layanan dapat ditampilkan pada website jika statusnya aktif.
                                        </small>
                                    </span>
                                </label>

                            </div>
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="form-action service-form-action">

                            <a href="{{ route('admin.services.index') }}"
                               class="management-cancel-button">
                                Batal
                            </a>

                            <button type="submit" class="management-primary-button">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
