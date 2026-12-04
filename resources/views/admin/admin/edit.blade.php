<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Admin | SCM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body class="dashboard-page admin-management-page">

    <div class="dashboard-layout">

        @include('admin.partials.sidebar')

        <main class="dashboard-main">

            @include('admin.partials.navbar', [
                'pageTitle' => 'Edit Admin',
                'pageDescription' => 'Perbarui informasi akun administrator SCM'
            ])

            <div class="admin-management-main">

                <header class="management-header">
                    <div>
                        <span class="management-eyebrow">ADMINISTRASI SCM</span>
                        <h1>Edit Admin</h1>
                        <p>Perbarui informasi akun administrator website SCM.</p>
                    </div>
                </header>

                <section class="management-form-card">

                    <div class="management-card-heading">
                        <div>
                            <h2>Informasi Akun Admin</h2>
                            <p>Ubah data akun Admin yang dipilih.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.admin.update', $admin->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="management-form-group">
                            <label for="name">Nama Lengkap</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name', $admin->name) }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >

                            @error('name')
                                <small class="management-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="management-form-group">
                            <label for="email">Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $admin->email) }}"
                                placeholder="contoh@email.com"
                                required
                            >

                            @error('email')
                                <small class="management-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="management-form-group">
                            <label for="password">Password Baru</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Kosongkan jika tidak ingin mengganti password"
                                minlength="8"
                            >

                            <small class="management-error">
                                Password minimal 8 karakter. Kosongkan jika tidak ingin mengubah password.
                            </small>

                            @error('password')
                                <small class="management-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="management-form-actions">
                            <button type="submit" class="management-primary-button">
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('admin.admin.index') }}" class="management-secondary-button">
                                Batal
                            </a>
                        </div>

                    </form>

                </section>

                <a href="{{ route('admin.admin.index') }}" class="management-back-link">
                    ← Kembali ke Daftar Admin
                </a>

            </div>

        </main>

    </div>

</body>
</html>
