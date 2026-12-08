<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Shafwah Creative Marketing</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="login-page">

    <div class="login-container">

        <div class="login-brand">
            <div class="brand-logo">
                <img src="{{ asset('assets/img/logo-scm-studio.png') }}" alt="Logo SCM">
            </div>
            <h1>Shafwah Creative Marketing</h1>
            <p>Content Management System</p>
        </div>

        <div class="login-heading">
            <h2>Selamat Datang!</h2>
            <p>Silakan masuk menggunakan akun Admin atau Super Admin.</p>
        </div>

        @if ($errors->any())
            <div class="login-alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                >
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                    >
                        Lihat
                    </button>
                </div>

                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="login-button">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="login-footer">
            Belum memiliki akun?
            <a href="{{ route('register') }}">Daftar di sini</a>
            <br><br>
            &copy; {{ date('Y') }} Shafwah Creative Marketing.
            <br>
            All Rights Reserved.
        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Sembunyikan';
            } else {
                password.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>

</body>
</html>
