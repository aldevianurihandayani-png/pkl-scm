<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Portofolio | SCM Admin</title>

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
            'pageTitle' => 'Kelola Portofolio',
            'pageDescription' => 'Atur hasil karya dan proyek kreatif Shafwah Creative Marketing'
        ])

        <section class="dashboard-content">

            <div class="management-page portfolio-management-page">

                {{-- Pesan Notifikasi --}}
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

                {{-- Heading --}}
                <div class="management-heading">
                    <div>
                        <h2>Kelola Portofolio</h2>
                        <p>Atur informasi dan hasil proyek kreatif SCM yang ditampilkan kepada pengunjung.</p>
                    </div>

                    <a href="{{ route('admin.portfolios.create') }}"
                       class="management-primary-button">
                        + Tambah Portofolio
                    </a>
                </div>

                {{-- Ringkasan Portofolio --}}
                <div class="management-summary portfolio-summary">

                    <div class="management-summary-card">
                        <span>Total Portofolio</span>
                        <strong>{{ $portfolios->count() }}</strong>
                    </div>

                    <div class="management-summary-card">
                        <span>Portofolio Aktif</span>
                        <strong>{{ $portfolios->where('is_active', true)->count() }}</strong>
                    </div>

                    <div class="management-summary-card">
                        <span>Portofolio Nonaktif</span>
                        <strong>{{ $portfolios->where('is_active', false)->count() }}</strong>
                    </div>

                </div>

                {{-- Tabel Portofolio --}}
                <div class="management-table-card portfolio-table-card">

                    <div class="management-table-heading">
                        <div>
                            <h3>Daftar Portofolio</h3>
                            <p>Seluruh hasil karya dan proyek yang dikelola melalui CMS.</p>
                        </div>
                    </div>

                    <div class="management-table-wrapper portfolio-table-wrapper">

                        <table class="management-table portfolio-management-table">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Gambar</th>
                                    <th>Nama Proyek</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($portfolios as $index => $portfolio)
                                    <tr>

                                        <td>{{ $index + 1 }}</td>

                                        <td>
                                            @if ($portfolio->image)
                                                <img
                                                    src="{{ asset('storage/' . $portfolio->image) }}"
                                                    alt="{{ $portfolio->alt ?: $portfolio->title }}"
                                                    class="portfolio-table-image"
                                                >
                                            @else
                                                <span class="portfolio-no-image">-</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="service-name-cell portfolio-name-cell">
                                                <strong>{{ $portfolio->title }}</strong>

                                                <span>
                                                    {{ $portfolio->description ?: 'Belum ada deskripsi' }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <span class="service-display-type">
                                                {{ $portfolio->label ?: ucfirst(str_replace('-', ' ', $portfolio->category)) }}
                                            </span>
                                        </td>

                                        <td>
                                            @if ($portfolio->is_active)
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
                                            <div class="management-action-group portfolio-action-group">

                                                <a href="{{ route('admin.portfolios.edit', $portfolio->id) }}"
                                                   class="management-edit-button">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.portfolios.destroy', $portfolio->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="management-delete-button">
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="6" class="management-empty">
                                            Belum ada data portofolio. Silakan tambahkan portofolio terlebih dahulu.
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
