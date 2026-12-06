<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Layanan | SCM Admin</title>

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
            'pageTitle' => 'Tambah Layanan',
            'pageDescription' => 'Pengelolaan layanan oleh Admin SCM'
        ])

        <section class="dashboard-content">

            <div class="management-page service-form-page">

                {{-- HEADER HALAMAN --}}
                <div class="management-heading">
                    <div>
                        <h2>Tambah Layanan</h2>
                        <p>
                            Tambahkan informasi layanan yang akan dikelola
                            dan ditampilkan pada website SCM.
                        </p>
                    </div>

                    <a href="{{ route('admin.services-admin.index') }}"
                       class="management-secondary-button service-back-button">
                        <span aria-hidden="true">&larr;</span> Kembali
                    </a>
                </div>

                {{-- NOTIFIKASI VALIDASI --}}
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
                        action="{{ route('admin.services-admin.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        {{-- INFORMASI LAYANAN --}}
                        <div class="form-section service-form-section service-info-section">

                            <div class="service-section-heading">
                                <h3>Informasi Layanan</h3>
                                <p>
                                    Masukkan informasi dasar mengenai layanan SCM.
                                </p>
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
                                        value="{{ old('name') }}"
                                        placeholder="Contoh: Digital Marketing"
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
                                        placeholder="Tuliskan deskripsi singkat layanan..."
                                    >{{ old('short_description') }}</textarea>
                                </div>

                                <div class="form-group service-full-width">
                                    <label for="description">
                                        Deskripsi Lengkap
                                    </label>

                                    <textarea
                                        id="description"
                                        name="description"
                                        rows="5"
                                        placeholder="Jelaskan layanan secara lebih lengkap..."
                                    >{{ old('description') }}</textarea>
                                </div>

                            </div>
                        </div>

                        {{-- UNGGAH GAMBAR --}}
                        <div class="form-section service-form-section service-media-section">

                            <div class="service-section-heading">
                                <h3>Media / Gambar Layanan</h3>
                                <p>
                                    Unggah beberapa gambar yang akan digunakan
                                    sebagai visual pendukung layanan pada website SCM.
                                </p>
                            </div>

                            <div class="form-group">
                                <label for="images">Pilih Gambar</label>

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
                                </small>
                            </div>

                            <div id="image-preview-container" style="display: none;">
                                <label>Pratinjau Gambar</label>

                                <div id="image-preview" class="service-image-preview"></div>
                            </div>

                        </div>

                        {{-- PENGATURAN TAMPILAN --}}
                        <div class="form-section service-form-section service-display-section">

                            <div class="service-section-heading">
                                <h3>Pengaturan Tampilan</h3>
                                <p>
                                    Atur bagaimana layanan ditampilkan pada halaman website.
                                </p>
                            </div>

                            <div class="form-group">
                                <label for="display_type">
                                    Tipe Tampilan <span>*</span>
                                </label>

                                <select id="display_type" name="display_type" required>
                                    <option value="">-- Pilih Tipe Tampilan --</option>

                                    <option value="carousel" {{ old('display_type') == 'carousel' ? 'selected' : '' }}>
                                        Carousel (Geser Gambar)
                                    </option>

                                    <option value="floating" {{ old('display_type') == 'floating' ? 'selected' : '' }}>
                                        Floating (Elemen Melayang)
                                    </option>

                                    <option value="scrolling" {{ old('display_type') == 'scrolling' ? 'selected' : '' }}>
                                        Scrolling (Pratinjau Bergulir)
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="sort_order">Urutan Layanan</label>

                                <input
                                    type="number"
                                    id="sort_order"
                                    name="sort_order"
                                    value="{{ old('sort_order') }}"
                                    min="1"
                                    placeholder="Kosongkan untuk urutan otomatis"
                                >

                                <small>
                                    Kosongkan jika ingin menempatkan layanan
                                    setelah urutan terakhir.
                                </small>
                            </div>

                        </div>

                        {{-- PENGATURAN PUBLIKASI --}}
                        <div class="form-section service-form-section service-publication-section">

                            <div class="service-section-heading">
                                <h3>Pengaturan Publikasi</h3>
                                <p>
                                    Tentukan lokasi dan status penayangan layanan.
                                </p>
                            </div>

                            <div class="form-checkbox-group">

                                <label class="form-checkbox-item">
                                    <input
                                        type="checkbox"
                                        name="is_featured"
                                        value="1"
                                        {{ old('is_featured') ? 'checked' : '' }}
                                    >

                                    <span>
                                        <strong>Tampilkan di Beranda</strong>
                                        <small>
                                            Layanan akan ditampilkan pada bagian
                                            layanan unggulan halaman utama.
                                        </small>
                                    </span>
                                </label>

                                <label class="form-checkbox-item">
                                    <input
                                        type="checkbox"
                                        name="show_in_footer"
                                        value="1"
                                        {{ old('show_in_footer', '1') ? 'checked' : '' }}
                                    >

                                    <span>
                                        <strong>Tampilkan di Footer</strong>
                                        <small>
                                            Nama layanan akan ditampilkan pada
                                            bagian footer website.
                                        </small>
                                    </span>
                                </label>

                                <label class="form-checkbox-item">
                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', '1') ? 'checked' : '' }}
                                    >

                                    <span>
                                        <strong>Aktifkan Layanan</strong>
                                        <small>
                                            Layanan dapat ditampilkan pada website
                                            selama statusnya aktif.
                                        </small>
                                    </span>
                                </label>

                            </div>

                        </div>

                        {{-- TOMBOL FORM --}}
                        <div class="form-action service-form-action">

                            <a href="{{ route('admin.services-admin.index') }}"
                               class="management-cancel-button">
                                Batal
                            </a>

                            <button type="submit" class="management-primary-button">
                                Simpan Layanan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>

</div>

{{-- JAVASCRIPT PRATINJAU GAMBAR --}}
<script>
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
