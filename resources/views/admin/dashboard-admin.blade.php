<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | SCM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body class="dashboard-page">

<div class="dashboard-layout">

    <aside class="admin-sidebar">

        <div class="sidebar-brand">
            <div class="sidebar-logo">
    <img src="{{ asset('assets/img/logo-scm-studio-light.png') }}" alt="Logo SCM">
</div>
            <div>
                <h2>SCM Admin</h2>
                <p>Management Panel</p>
            </div>
        </div>

        <p class="sidebar-label">Menu Utama</p>

        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="active">▦ Dashboard</a>
            <a href="#">▣ Profil Perusahaan</a>
            <a href="#">✦ Layanan</a>
            <a href="#">▧ Portofolio</a>
            <a href="#">♧ Klien / Unit Bisnis</a>
            <a href="#">☆ Testimoni</a>
        </nav>

        <p class="sidebar-label">Komunikasi</p>

        <nav class="sidebar-menu">
            <a href="#">✉ Pesan Masuk</a>
            <a href="#">▤ Permintaan Layanan</a>
        </nav>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">
                ↪ Keluar
            </button>
        </form>

    </aside>

    <main class="dashboard-main">

        <header class="dashboard-header">
            <div>
                <h1>Dashboard</h1>
                <p>Shafwah Creative Marketing</p>
            </div>

            <div class="admin-profile">
                <strong>{{ auth()->user()->name }}</strong>
                <span>
                    {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}
                </span>
            </div>
        </header>

        <section class="dashboard-content">

            <div class="welcome-section">
                <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
                <p>Berikut ringkasan pengelolaan website SCM.</p>
            </div>

            <div class="summary-grid">

                <div class="summary-card">
                    <div class="summary-icon">✉</div>
                    <span>Total Pesan Masuk</span>
                    <h3>0</h3>
                </div>

                <div class="summary-card">
                    <div class="summary-icon">▤</div>
                    <span>Permintaan Layanan</span>
                    <h3>0</h3>
                </div>

                <div class="summary-card">
                    <div class="summary-icon">▧</div>
                    <span>Total Portofolio</span>
                    <h3>0</h3>
                </div>

                <div class="summary-card">
                    <div class="summary-icon">✦</div>
                    <span>Total Layanan</span>
                    <h3>0</h3>
                </div>

            </div>

            <div class="dashboard-panels">

                <div class="dashboard-panel">
                    <h3>Aktivitas Website</h3>
                    <p>
                        Ringkasan aktivitas dan informasi pengelolaan website
                        akan ditampilkan di bagian ini.
                    </p>

                    <div class="quick-menu">
                        <a href="#">Kelola Layanan</a>
                        <a href="#">Kelola Portofolio</a>
                        <a href="#">Lihat Pesan Masuk</a>
                        <a href="#">Kelola Klien</a>
                    </div>
                </div>

                <div class="dashboard-panel">
                    <h3>Informasi Sistem</h3>
                    <p>
                        Pengelolaan website Shafwah Creative Marketing
                        melalui Content Management System.
                    </p>
                    <br>
                    <p><strong>Pengguna:</strong> {{ auth()->user()->name }}</p>
                    <p><strong>Hak Akses:</strong>
                        {{ auth()->user()->role }}
                    </p>
                    <p><strong>Tanggal:</strong>
                        {{ now()->translatedFormat('d F Y') }}
                    </p>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
