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

    @include('admin.partials.sidebar')

    <main class="dashboard-main">

        @include('admin.partials.navbar', [
            'pageTitle' => 'Edit Layanan',
            'pageDescription' => 'Perbarui informasi layanan Shafwah Creative Marketing'
        ])

        <section class="dashboard-content">

            <div class="management-page service-form-page service-edit-page">

                {{-- HEADING --}}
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

                {{-- PESAN VALIDASI --}}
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

                    <form
                        action="{{ route('admin.services.update', $service->id) }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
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

                        {{-- LINGKUP LAYANAN --}}
                        <div class="form-section service-form-section service-scope-section">

                            <div class="service-section-heading">
                                <h3>Lingkup Layanan</h3>
                                <p>
                                    Kelola daftar pekerjaan atau layanan yang termasuk
                                    dalam kategori layanan ini.
                                </p>
                            </div>

                            <div id="scope-container" class="service-scope-container">

                                @php
                                    $oldScopes = old('scopes');

                                    $scopeItems = is_array($oldScopes)
                                        ? $oldScopes
                                        : $service->scopes->toArray();
                                @endphp

                                @forelse ($scopeItems as $index => $scope)
                                    <div class="service-scope-item">

                                        <div class="form-group">
                                            <label>Lingkup {{ $index + 1 }}</label>

                                            <input
                                                type="text"
                                                name="scopes[{{ $index }}][name]"
                                                value="{{ $scope['name'] ?? '' }}"
                                                placeholder="Contoh: Logo Design"
                                            >
                                        </div>

                                        <button
                                            type="button"
                                            class="service-scope-remove"
                                            aria-label="Hapus lingkup"
                                            onclick="removeScope(this)"
                                        >
                                            &times;
                                        </button>

                                    </div>
                                @empty
                                    <div class="service-scope-item">

                                        <div class="form-group">
                                            <label>Lingkup 1</label>

                                            <input
                                                type="text"
                                                name="scopes[0][name]"
                                                placeholder="Contoh: Logo Design"
                                            >
                                        </div>

                                        <button
                                            type="button"
                                            class="service-scope-remove"
                                            aria-label="Hapus lingkup"
                                            onclick="removeScope(this)"
                                        >
                                            &times;
                                        </button>

                                    </div>
                                @endforelse

                            </div>

                            <button
                                type="button"
                                class="service-scope-add"
                                id="add-scope-button"
                            >
                                + Tambah Lingkup
                            </button>

                            <small class="service-scope-note">
                                Maksimal 30 lingkup layanan.
                            </small>

                        </div>

                        {{-- MEDIA / GAMBAR LAYANAN --}}
                        <div class="form-section service-form-section service-media-section">

                            <div class="service-section-heading">
                                <h3>Media / Gambar Layanan</h3>
                                <p>
                                    Lihat gambar yang sudah tersimpan atau tambahkan
                                    gambar baru untuk layanan ini.
                                </p>
                            </div>

                            @if ($service->media->isNotEmpty())
                                <div class="form-group">
                                    <label>Gambar Saat Ini</label>

                                    <div class="service-image-preview">

                                        @foreach ($service->media as $media)
                                            <div style="
                                                border: 1px solid #e5e7eb;
                                                border-radius: 10px;
                                                padding: 8px;
                                                overflow: hidden;
                                            ">
                                                <img
                                                    src="{{ asset($media->file_path) }}"
                                                    alt="{{ $media->alt_text ?? $service->name }}"
                                                    style="
                                                        width: 100%;
                                                        height: 110px;
                                                        object-fit: cover;
                                                        border-radius: 6px;
                                                    "
                                                >

                                                <p style="
                                                    font-size: 11px;
                                                    margin: 7px 0 0;
                                                ">
                                                    {{ $media->is_primary ? 'Gambar Utama' : 'Gambar Pendukung' }}
                                                </p>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            @else
                                <p>Belum ada gambar untuk layanan ini.</p>
                            @endif

                            <div class="form-group">
                                <label for="images">Tambah Gambar Baru</label>

                                <input
                                    type="file"
                                    id="images"
                                    name="images[]"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    multiple
                                >

                                <small>
                                    Maksimal 10 gambar dalam sekali unggah.
                                    Format JPG, JPEG, PNG, atau WEBP.
                                    Ukuran maksimal 5 MB untuk setiap gambar.
                                    Gambar lama tidak akan dihapus.
                                </small>
                            </div>

                            <div id="image-preview-container" style="display: none;">
                                <label>Pratinjau Gambar Baru</label>
                                <div id="image-preview" class="service-image-preview"></div>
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

{{-- JAVASCRIPT --}}
<script>
    // LINGKUP LAYANAN
    const scopeContainer = document.getElementById('scope-container');
    const addScopeButton = document.getElementById('add-scope-button');

    function updateScopeLabels() {
        const items = scopeContainer.querySelectorAll('.service-scope-item');

        items.forEach((item, index) => {
            const label = item.querySelector('label');
            const input = item.querySelector('input');

            label.textContent = `Lingkup ${index + 1}`;
            input.name = `scopes[${index}][name]`;
        });
    }

    function removeScope(button) {
        const items = scopeContainer.querySelectorAll('.service-scope-item');

        if (items.length <= 1) {
            button.closest('.service-scope-item').querySelector('input').value = '';
            return;
        }

        button.closest('.service-scope-item').remove();
        updateScopeLabels();
    }

    addScopeButton.addEventListener('click', function () {
        const items = scopeContainer.querySelectorAll('.service-scope-item');

        if (items.length >= 30) {
            alert('Maksimal hanya 30 lingkup layanan.');
            return;
        }

        const item = document.createElement('div');
        item.className = 'service-scope-item';

        item.innerHTML = `
            <div class="form-group">
                <label>Lingkup ${items.length + 1}</label>
                <input
                    type="text"
                    name="scopes[${items.length}][name]"
                    placeholder="Contoh: Brand Guidelines"
                >
            </div>

            <button
                type="button"
                class="service-scope-remove"
                aria-label="Hapus lingkup"
                onclick="removeScope(this)"
            >
                &times;
            </button>
        `;

        scopeContainer.appendChild(item);
    });

    // PRATINJAU GAMBAR BARU
    const imageInput = document.getElementById('images');
    const previewContainer = document.getElementById('image-preview-container');
    const previewArea = document.getElementById('image-preview');

    imageInput.addEventListener('change', function () {
        previewArea.innerHTML = '';

        const files = Array.from(this.files);

        if (files.length === 0) {
            previewContainer.style.display = 'none';
            return;
        }

        if (files.length > 10) {
            alert('Maksimal hanya 10 gambar dalam sekali unggah.');
            this.value = '';
            previewContainer.style.display = 'none';
            return;
        }

        previewContainer.style.display = 'block';

        files.forEach(function (file) {
            if (!file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                const card = document.createElement('div');

                card.style.cssText = `
                    border: 1px solid #e5e7eb;
                    border-radius: 10px;
                    padding: 8px;
                    overflow: hidden;
                `;

                const image = document.createElement('img');
                image.src = event.target.result;
                image.alt = file.name;

                image.style.cssText = `
                    width: 100%;
                    height: 110px;
                    object-fit: cover;
                    border-radius: 6px;
                `;

                const filename = document.createElement('p');
                filename.textContent = file.name;

                filename.style.cssText = `
                    font-size: 11px;
                    margin: 7px 0 0;
                    overflow-wrap: anywhere;
                `;

                card.appendChild(image);
                card.appendChild(filename);
                previewArea.appendChild(card);
            };

            reader.readAsDataURL(file);
        });
    });
</script>

</body>
</html>
