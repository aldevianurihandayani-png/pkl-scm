<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Super Admin | SCM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body class="dashboard-page">

@php
    $totalPesan = \App\Models\ContactMessage::count();
    $totalPermintaan = \App\Models\ServiceRequest::count();
    $totalPortofolio = \App\Models\Portfolio::count();
    $totalLayanan = \App\Models\Service::count();
@endphp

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

            {{-- Statistik Dashboard --}}
            <div class="summary-grid">

                <a href="{{ route('admin.contact-messages.index') }}"
                   class="summary-card"
                   style="text-decoration:none;color:inherit;">

                    <div class="summary-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                    </div>

                    <span>Total Pesan Masuk</span>
                    <h3>{{ $totalPesan }}</h3>
                </a>

                <a href="{{ route('admin.service-requests.index') }}"
                   class="summary-card"
                   style="text-decoration:none;color:inherit;">

                    <div class="summary-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M8 6h13M8 12h13M8 18h13"/>
                            <path d="M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </div>

                    <span>Permintaan Layanan</span>
                    <h3>{{ $totalPermintaan }}</h3>
                </a>

                <a href="{{ route('admin.portfolios.index') }}"
                   class="summary-card"
                   style="text-decoration:none;color:inherit;">

                    <div class="summary-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <path d="m21 15-5-5L5 21"/>
                        </svg>
                    </div>

                    <span>Total Portofolio</span>
                    <h3>{{ $totalPortofolio }}</h3>
                </a>

                <a href="{{ route('admin.services.index') }}"
                   class="summary-card"
                   style="text-decoration:none;color:inherit;">

                    <div class="summary-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="m12 3 2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3Z"/>
                            <path d="m19 16 1.2 2.3L22.5 19.5l-2.3 1.2L19 23l-1.2-2.3-2.3-1.2 2.3-1.2L19 16Z"/>
                        </svg>
                    </div>

                    <span>Total Layanan</span>
                    <h3>{{ $totalLayanan }}</h3>
                </a>

            </div>

            {{-- Panel Dashboard --}}
            <div class="dashboard-panels">

                <div class="dashboard-panel">
                    <h3>Aktivitas Website</h3>
                    <p>
                        Gunakan pintasan berikut untuk mengelola
                        konten dan aktivitas website SCM.
                    </p>

                    <div class="quick-menu">
                        <a href="{{ route('admin.services.index') }}">
                            Kelola Layanan
                        </a>

                        <a href="{{ route('admin.portfolios.index') }}">
                            Kelola Portofolio
                        </a>

                        <a href="{{ route('admin.contact-messages.index') }}">
                            Lihat Pesan Masuk
                        </a>

                        <a href="{{ route('admin.business-units.index') }}">
                            Kelola Klien / Unit Bisnis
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

                    <p>
                        <strong>Pengguna:</strong>
                        {{ auth()->user()->name }}
                    </p>

                    <p>
                        <strong>Hak Akses:</strong>
                        {{ auth()->user()->role === 'super_admin' ? 'Super Admin' : 'Admin' }}
                    </p>

                    <p>
                        <strong>Tanggal:</strong>
                        {{ now()->translatedFormat('d F Y') }}
                    </p>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
