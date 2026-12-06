<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Layanan | SCM Admin</title>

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
            'pageTitle' => 'Kelola Layanan',
            'pageDescription' => 'Pengelolaan layanan oleh Admin SCM'
        ])

        <section class="dashboard-content">

            <div class="management-page service-management-page">

                @if (session('success'))
                    <div class="form-alert form-alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="form-alert form-alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="management-heading">
                    <div>
                        <h2>Kelola Layanan</h2>
                        <p>
                            Kelola informasi, deskripsi, dan tampilan layanan
                            Shafwah Creative Marketing.
                        </p>
                    </div>

                    <a href="{{ route('admin.services-admin.create') }}"
                       class="management-primary-button">
                        + Tambah Layanan
                    </a>
                </div>

                {{-- RINGKASAN LAYANAN --}}
                <div class="management-summary service-summary">

                    <div class="management-summary-card">
                        <span>Total Layanan</span>
                        <strong>{{ $services->count() }}</strong>
                    </div>

                    <div class="management-summary-card">
                        <span>Layanan Aktif</span>
                        <strong>{{ $services->where('is_active', true)->count() }}</strong>
                    </div>

                    <div class="management-summary-card">
                        <span>Ditampilkan di Beranda</span>
                        <strong>{{ $services->where('is_featured', true)->count() }}</strong>
                    </div>

                </div>

                {{-- DAFTAR LAYANAN --}}
                <div class="management-table-card">

                    <div class="management-table-heading">
                        <div>
                            <h3>Daftar Layanan</h3>
                            <p>
                                Informasi layanan yang dikelola oleh Admin
                                dan digunakan pada website publik SCM.
                            </p>
                        </div>
                    </div>

                    <div class="management-table-wrapper">

                        <table class="management-table service-management-table">

                            <colgroup>
                                <col style="width: 6%;">
                                <col style="width: 32%;">
                                <col style="width: 13%;">
                                <col style="width: 9%;">
                                <col style="width: 9%;">
                                <col style="width: 11%;">
                                <col style="width: 20%;">
                            </colgroup>

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Layanan</th>
                                    <th>Tipe Tampilan</th>
                                    <th>Beranda</th>
                                    <th>Footer</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($services as $index => $service)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            <div class="service-name-cell">
                                                <strong>{{ $service->name }}</strong>

                                                <span class="service-description">
                                                    {{ $service->short_description ?: 'Belum ada deskripsi singkat' }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="service-display-type">
                                                {{ ucfirst($service->display_type) }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($service->is_featured)
                                                <span class="management-status status-active">
                                                    Ya
                                                </span>
                                            @else
                                                <span class="management-status status-inactive">
                                                    Tidak
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($service->show_in_footer)
                                                <span class="management-status status-active">
                                                    Ya
                                                </span>
                                            @else
                                                <span class="management-status status-inactive">
                                                    Tidak
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($service->is_active)
                                                <span class="management-status status-active">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="management-status status-inactive">
                                                    Nonaktif
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="management-action-group">

                                                <a href="{{ route('admin.services-admin.edit', $service->id) }}"
                                                   class="management-edit-button">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.services-admin.destroy', $service->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="management-delete-button">
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7" class="management-empty">
                                            Belum ada data layanan.
                                            Silakan tambahkan layanan terlebih dahulu.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>

                    </div>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
