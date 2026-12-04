<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Unit Bisnis | SCM Admin</title>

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
            'pageTitle' => 'Edit Unit Bisnis',
            'pageDescription' => 'Perbarui informasi logo unit bisnis Shafwah Group.'
        ])

        <div class="dashboard-content">
            <section class="management-page">

                <div class="management-heading">
                    <div>
                        <h1>Edit Logo Unit Bisnis</h1>
                        <p>Perbarui nama, logo, dan pengaturan tampilan.</p>
                    </div>

                    <a href="{{ route('admin.business-units.index') }}"
   class="management-secondary-button business-unit-back-button">
    <span aria-hidden="true">&larr;</span>
    Kembali
</a>
                </div>

                <div class="management-table-card">

                    <form action="{{ route('admin.business-units.update', $businessUnit->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Nama Unit Bisnis</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $businessUnit->name) }}"
                                required
                            >
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Logo Saat Ini</label>
                            <div>
                                <img
                                    src="{{ asset('storage/' . $businessUnit->logo) }}"
                                    alt="{{ $businessUnit->name }}"
                                    style="width: 160px; height: 100px; object-fit: contain;"
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="logo">Ganti Logo (Opsional)</label>
                            <input
                                type="file"
                                id="logo"
                                name="logo"
                                accept=".jpg,.jpeg,.png,.webp"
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
                                value="{{ old('sort_order', $businessUnit->sort_order) }}"
                                min="0"
                            >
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
                                    {{ old('is_active', $businessUnit->is_active) ? 'checked' : '' }}
                                >
                                Tampilkan logo di website publik
                            </label>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">
                                Simpan Perubahan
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
