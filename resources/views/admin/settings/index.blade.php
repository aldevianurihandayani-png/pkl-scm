<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan | SCM Admin</title>

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    @include('admin.partials.sidebar')

    <main class="dashboard-main">

        @include('admin.partials.navbar', [
            'pageTitle' => 'Pengaturan',
            'pageDescription' => 'Kelola profil, keamanan akun, dan preferensi dashboard admin.'
        ])

        <div class="dashboard-content">
            <section class="management-page">

                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="form-feedback success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="form-feedback error">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Profil Admin --}}
                <div class="management-table-card settings-card">

                    <div class="management-table-header">
                        <div>
                            <h3>Profil Admin</h3>
                            <p>Informasi akun yang digunakan untuk mengakses dashboard SCM.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.settings.update-profile') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   placeholder="Masukkan nama lengkap"
                                   required>

                            @error('name')
                                <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Alamat Email</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email', auth()->user()->email) }}"
                                   placeholder="Masukkan alamat email"
                                   required>

                            @error('email')
                                <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn-edit">
                            Simpan Profil
                        </button>
                    </form>

                </div>

                {{-- Keamanan Akun --}}
                <div class="management-table-card settings-card">

                    <div class="management-table-header">
                        <div>
                            <h3>Keamanan Akun</h3>
                            <p>Perbarui kata sandi untuk menjaga keamanan akun admin.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.settings.update-password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Kata Sandi Saat Ini</label>
                            <input type="password"
                                   name="current_password"
                                   placeholder="Masukkan kata sandi saat ini"
                                   required>

                            @error('current_password')
                                <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Kata Sandi Baru</label>
                            <input type="password"
                                   name="password"
                                   placeholder="Minimal 8 karakter"
                                   required>

                            @error('password')
                                <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Kata Sandi Baru</label>
                            <input type="password"
                                   name="password_confirmation"
                                   placeholder="Ulangi kata sandi baru"
                                   required>
                        </div>

                        <button type="submit" class="btn-edit">
                            Ubah Kata Sandi
                        </button>
                    </form>

                </div>

                {{-- Preferensi Notifikasi --}}
                <div class="management-table-card settings-card">

                    <div class="management-table-header">
                        <div>
                            <h3>Preferensi Notifikasi</h3>
                            <p>Atur pemberitahuan aktivitas pada dashboard admin.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.settings.update-notifications') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="settings-option">
                            <div>
                                <strong>Pesan Masuk Baru</strong>
                                <p>Pemberitahuan ketika terdapat pesan konsultasi baru.</p>
                            </div>

                            <label class="settings-switch">
                                <input type="checkbox"
                                       name="notify_new_messages"
                                       value="1"
                                       {{ auth()->user()->notify_new_messages ? 'checked' : '' }}>
                                <span class="settings-switch-slider"></span>
                            </label>
                        </div>

                        <div class="settings-option">
                            <div>
                                <strong>Aktivitas Permintaan Layanan</strong>
                                <p>Pemberitahuan terkait perubahan permintaan layanan.</p>
                            </div>

                            <label class="settings-switch">
                                <input type="checkbox"
                                       name="notify_service_requests"
                                       value="1"
                                       {{ auth()->user()->notify_service_requests ? 'checked' : '' }}>
                                <span class="settings-switch-slider"></span>
                            </label>
                        </div>

                        <button type="submit" class="btn-edit" style="margin-top: 20px;">
                            Simpan Preferensi
                        </button>
                    </form>

                </div>

            </section>
        </div>

    </main>
</div>

</body>
</html>
