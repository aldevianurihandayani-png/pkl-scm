<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Portofolio | SCM Admin</title>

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
            'pageTitle' => 'Tambah Portofolio',
            'pageDescription' => 'Tambahkan hasil karya dan proyek kreatif SCM'
        ])

        <section class="dashboard-content">

            <div class="management-page">

                @if ($errors->any())
                    <div class="form-alert form-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="management-heading">
                    <div>
                        <h2>Tambah Portofolio</h2>
                        <p>Lengkapi informasi proyek yang akan dimasukkan ke dalam portofolio SCM.</p>
                    </div>

                    <a href="{{ route('admin.portfolios-admin.index') }}"
                       class="management-secondary-button portfolio-back-button">
                        <span aria-hidden="true">&larr;</span>
                        Kembali
                    </a>
                </div>

                <div class="management-table-card">

                    <form action="{{ route('admin.portfolios-admin.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="form-group">
                            <label for="title">Nama Proyek</label>
                            <input
                                type="text"
                                id="title"
                                name="title"
                                value="{{ old('title') }}"
                                placeholder="Contoh: Website Company Profile"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="category">Kategori Portofolio</label>
                            <select id="category" name="category" required>
                                <option value="">Pilih kategori</option>

                                <option value="desain-grafis" {{ old('category') == 'desain-grafis' ? 'selected' : '' }}>
                                    Desain Grafis
                                </option>

                                <option value="desain-logo" {{ old('category') == 'desain-logo' ? 'selected' : '' }}>
                                    Desain Logo
                                </option>

                                <option value="ads" {{ old('category') == 'ads' ? 'selected' : '' }}>
                                    Facebook & Instagram Ads
                                </option>

                                <option value="social-media" {{ old('category') == 'social-media' ? 'selected' : '' }}>
                                    Social Media
                                </option>

                                <option value="video" {{ old('category') == 'video' ? 'selected' : '' }}>
                                    Video TikTok & Reels
                                </option>

                                <option value="website" {{ old('category') == 'website' ? 'selected' : '' }}>
                                    Website
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="label">Label Portofolio</label>
                            <input
                                type="text"
                                id="label"
                                name="label"
                                value="{{ old('label') }}"
                                placeholder="Contoh: Website"
                            >
                            <small>Opsional. Jika kosong, label akan mengikuti kategori.</small>
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi Proyek</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                placeholder="Tuliskan deskripsi singkat proyek..."
                            >{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="image">Gambar Portofolio</label>
                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept=".jpg,.jpeg,.png,.webp"
                            >
                            <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                        </div>

                        <div class="form-group">
                            <label for="alt">Teks Alternatif Gambar</label>
                            <input
                                type="text"
                                id="alt"
                                name="alt"
                                value="{{ old('alt') }}"
                                placeholder="Deskripsi gambar untuk aksesibilitas"
                            >
                        </div>

                        <div class="form-group">
                            <label>
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                                >
                                Tampilkan portofolio di halaman publik
                            </label>
                        </div>

                        <div class="management-action-group">
                            <button type="submit" class="management-primary-button">
                                Simpan Portofolio
                            </button>

                            <a href="{{ route('admin.portfolios-admin.index') }}"
                               class="management-edit-button">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
