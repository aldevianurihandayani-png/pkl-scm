<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Testimoni | SCM Admin</title>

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
            'pageTitle' => 'Tambah Testimoni',
            'pageDescription' => 'Tambahkan pengalaman dan testimoni klien SCM.'
        ])

        <div class="dashboard-content">

            <section class="management-page">

                <div class="management-heading">
                    <div>
                        <h1>Tambah Testimoni</h1>
                        <p>Lengkapi informasi proyek dan pemberi testimoni.</p>
                    </div>

                    <a href="{{ route('admin.testimonials.index') }}"
   class="management-secondary-button testimonial-back-button">
    <span aria-hidden="true">&larr;</span>
    Kembali
</a>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="testimonial-form-card">

                    <form action="{{ route('admin.testimonials.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="form-section">
                            <h3>Informasi Proyek</h3>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>Nama Proyek <span class="required">*</span></label>
                                    <input type="text" name="project_name"
                                           value="{{ old('project_name') }}"
                                           placeholder="Contoh: Dispora Kabupaten Tapin"
                                           required>
                                </div>

                                <div class="form-group">
                                    <label>Kategori Layanan</label>
                                    <input type="text" name="service_category"
                                           value="{{ old('service_category') }}"
                                           placeholder="Contoh: Web App & Portal Inkubasi">
                                </div>

                                <div class="form-group full-width">
                                    <label>Deskripsi Proyek</label>
                                    <textarea name="project_description"
                                              placeholder="Tuliskan deskripsi singkat proyek...">{{ old('project_description') }}</textarea>
                                </div>

                                <div class="form-group full-width">
                                    <label>Foto Proyek</label>
                                    <input type="file" name="project_image"
                                           accept=".jpg,.jpeg,.png,.webp">
                                    <small>Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                                </div>

                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Statistik Proyek</h3>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>Nilai Statistik</label>
                                    <input type="text" name="statistic_value"
                                           value="{{ old('statistic_value') }}"
                                           placeholder="Contoh: 900+ atau +60%">
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi Statistik</label>
                                    <input type="text" name="statistic_description"
                                           value="{{ old('statistic_description') }}"
                                           placeholder="Contoh: Pemuda & wirausaha terfasilitasi">
                                </div>

                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Isi Testimoni</h3>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>Rating <span class="required">*</span></label>
                                    <select name="rating" required>
                                        @for($i = 5; $i >= 1; $i--)
                                            <option value="{{ $i }}"
                                                {{ old('rating', 5) == $i ? 'selected' : '' }}>
                                                {{ $i }} Bintang
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="form-group full-width">
                                    <label>Isi Testimoni <span class="required">*</span></label>
                                    <textarea name="testimonial"
                                              placeholder="Tuliskan pengalaman atau pendapat klien..."
                                              required>{{ old('testimonial') }}</textarea>
                                </div>

                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Informasi Pemberi Testimoni</h3>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>Nama Klien <span class="required">*</span></label>
                                    <input type="text" name="client_name"
                                           value="{{ old('client_name') }}"
                                           placeholder="Nama pemberi testimoni"
                                           required>
                                </div>

                                <div class="form-group">
                                    <label>Jabatan / Posisi</label>
                                    <input type="text" name="client_position"
                                           value="{{ old('client_position') }}"
                                           placeholder="Jabatan atau posisi klien">
                                </div>

                                <div class="form-group full-width">
                                    <label>Foto Klien</label>
                                    <input type="file" name="client_photo"
                                           accept=".jpg,.jpeg,.png,.webp">
                                    <small>Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB. Boleh dikosongkan.</small>
                                </div>

                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Pengaturan Tampilan</h3>

                            <div class="form-grid">

                                <div class="form-group">
                                    <label>Urutan Tampilan</label>
                                    <input type="number" name="sort_order"
                                           value="{{ old('sort_order', 0) }}"
                                           min="0">
                                </div>

                                <div class="form-group">
                                    <label>Status</label>
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="is_active" value="1"
                                               {{ old('is_active', '1') ? 'checked' : '' }}>
                                        <span>Aktifkan testimoni</span>
                                    </div>
                                </div>

                                <div class="form-group full-width">
                                    <div class="checkbox-group">
                                        <input type="checkbox" name="is_verified" value="1"
                                               {{ old('is_verified') ? 'checked' : '' }}>
                                        <span>Tandai sebagai klien terverifikasi</span>
                                    </div>
                                    <small>Centang hanya jika testimoni berasal dari klien yang benar-benar terverifikasi.</small>
                                </div>

                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="{{ route('admin.testimonials.index') }}"
                               class="btn-secondary">
                                Batal
                            </a>

                            <button type="submit" class="btn-primary">
                                Simpan Testimoni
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
