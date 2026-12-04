<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Unit Bisnis | SCM Admin</title>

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
            'pageTitle' => 'Tambah Unit Bisnis',
            'pageDescription' => 'Tambahkan logo unit bisnis Shafwah Group.'
        ])

        <div class="dashboard-content">
            <section class="management-page">

                <div class="management-heading">
                    <div>
                        <h1>Tambah Logo Unit Bisnis</h1>
                        <p>Masukkan nama dan unggah logo unit bisnis.</p>
                    </div>

                    <a href="{{ route('admin.business-units.index') }}"
   class="management-secondary-button business-unit-back-button">
    <span aria-hidden="true">&larr;</span>
    Kembali
</a>
                </div>

                <div class="management-table-card">

                    <form action="{{ route('admin.business-units.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="form-group">
                            <label for="name">Nama Unit Bisnis</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Shafwah Property"
                                required
                            >
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="logo">Upload Logo</label>
                            <input
                                type="file"
                                id="logo"
                                name="logo"
                                accept=".jpg,.jpeg,.png,.webp"
                                required
                            >
                            <small>Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                            @error('logo')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="sort_order">Urutan Tampilan</label>
                            <input
                                type="number"
                                id="sort_order"
                                name="sort_order"
                                value="{{ old('sort_order', 0) }}"
                                min="0"
                                placeholder="Contoh: 1"
                            >
                            <small>Angka lebih kecil akan ditampilkan lebih dahulu.</small>
                            @error('sort_order')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    checked
                                >
                                Tampilkan logo di website publik
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                Simpan Logo
                            </button>

                            <a href="{{ route('admin.business-units.index') }}" class="btn-secondary">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>

            </section>
        </div>

    </main>
</div>

</body>
</html>
