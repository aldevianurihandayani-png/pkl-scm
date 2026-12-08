<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Shafwah Creative Marketing</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="login-page register-page">

    <div class="register-container">

        <div class="register-brand">
            <div class="brand-logo">
                <img src="{{ asset('assets/img/logo-scm-studio.png') }}" alt="Logo SCM">
            </div>
            <h2>Shafwah Creative Marketing</h2>
            <p>Content Management System</p>
        </div>

        <div class="register-heading">
            <h2>Daftar Akun Internal</h2>
            <p>Silakan isi formulir untuk mengajukan akses ke sistem SCM.</p>
        </div>

        @if ($errors->any())
            <div class="register-alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <div class="form-group">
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
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email aktif"
                    required
                >
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                >
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit" class="register-button">
                Daftar Akun
            </button>
        </form>

        <div class="register-notice">
            Pendaftaran hanya untuk tim internal SCM. Akun harus mendapat persetujuan Super Admin sebelum dapat digunakan.
        </div>

        <div class="register-footer">
            Sudah memiliki akun?
            <a href="{{ route('admin.login') }}">Masuk di sini</a>
        </div>

    </div>

</body>
</html>
