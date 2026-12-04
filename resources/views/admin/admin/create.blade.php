
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Admin | SCM</title>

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
        'pageTitle' => 'Tambah Admin',
        'pageDescription' => 'Buat akun administrator baru'
    ])

    <div class="admin-management-main">

        <header class="management-header">
            <div>
                <span class="management-eyebrow">ADMINISTRASI SCM</span>
                <h1>Tambah Admin</h1>
                <p>Buat akun administrator baru untuk website SCM.</p>
            </div>
        </header>

        <section class="management-form-card">

            <div class="management-card-heading">
                <div>
                    <h2>Informasi Akun Admin</h2>
                    <p>Lengkapi data berikut untuk membuat akun Admin baru.</p>
                </div>
            </div>

            <form action="{{ route('admin.admin.store') }}" method="POST">
                @csrf

                <div class="management-form-group">
                    <label for="name">Nama Lengkap</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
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
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        required
                    >

                    @error('email')
                        <small class="management-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="management-form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >

                    @error('password')
                        <small class="management-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="management-form-actions">
                    <button type="submit" class="management-primary-button">
                        Simpan Admin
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
