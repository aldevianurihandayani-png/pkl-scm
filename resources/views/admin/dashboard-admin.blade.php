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

    @include('admin.partials.sidebar')

    <main class="dashboard-main">

        @include('admin.partials.navbar', [
    'pageTitle' => 'Dashboard',
    'pageDescription' => 'Shafwah Creative Marketing'
])

        <section class="dashboard-content">

            <div class="welcome-section">
                <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
                <p>Berikut ringkasan pengelolaan website SCM.</p>
            </div>

            <div class="summary-grid">

    {{-- Total Pesan Masuk --}}
    <div class="summary-card">
        <div class="summary-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <path d="m3 7 9 6 9-6"/>
            </svg>
        </div>
        <span>Total Pesan Masuk</span>
        <h3>{{ $totalPesanMasuk }}</h3>
    </div>

    {{-- Permintaan Layanan --}}
    <div class="summary-card">
        <div class="summary-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M8 6h13"/>
                <path d="M8 12h13"/>
                <path d="M8 18h13"/>
                <path d="M3 6h.01"/>
                <path d="M3 12h.01"/>
                <path d="M3 18h.01"/>
            </svg>
        </div>
        <span>Permintaan Layanan</span>
        <h3>{{ $totalPermintaanLayanan }}</h3>
    </div>

    {{-- Total Portofolio --}}
    <div class="summary-card">
        <div class="summary-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="16" rx="2"/>
                <circle cx="8.5" cy="9" r="1.5"/>
                <path d="m21 15-5-5L5 20"/>
            </svg>
        </div>
        <span>Total Portofolio</span>
        <h3>{{ $totalPortofolio }}</h3>
    </div>

    {{-- Total Layanan --}}
    <div class="summary-card">
        <div class="summary-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3v3"/>
                <path d="M12 18v3"/>
                <path d="M3 12h3"/>
                <path d="M18 12h3"/>
                <circle cx="12" cy="12" r="7"/>
                <path d="m9 12 2 2 4-4"/>
            </svg>
        </div>
        <span>Total Layanan</span>
        <h3>{{ $totalLayanan }}</h3>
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

    {{-- Kelola Layanan --}}
    <a href="{{ auth()->user()->isSuperAdmin()
        ? route('admin.services.index')
        : route('admin.services-admin.index') }}">
        Kelola Layanan
    </a>

    {{-- Kelola Portofolio --}}
    <a href="{{ auth()->user()->isSuperAdmin()
        ? route('admin.portfolios.index')
        : route('admin.portfolios-admin.index') }}">
        Kelola Portofolio
    </a>

    {{-- Pesan Masuk --}}
    <a href="{{ route('admin.contact-messages.index') }}">
        Lihat Pesan Masuk
    </a>

    {{-- Klien / Unit Bisnis --}}
    <a href="{{ route('admin.business-units.index') }}">
        Kelola Klien
    </a>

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
