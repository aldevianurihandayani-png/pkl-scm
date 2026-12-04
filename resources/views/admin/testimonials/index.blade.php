<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Testimoni | SCM Admin</title>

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
            'pageTitle' => 'Manajemen Testimoni',
            'pageDescription' => 'Kelola testimoni dan pengalaman klien SCM.'
        ])

        <div class="dashboard-content">

            <section class="management-page testimonials-page">

                <div class="management-heading">
                    <div>
                        <h1>Manajemen Testimoni</h1>
                        <p>Kelola testimoni yang ditampilkan pada halaman publik SCM.</p>
                    </div>

                    <a href="{{ route('admin.testimonials.create') }}"
                       class="btn-primary">
                        + Tambah Testimoni
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="management-summary testimonials-summary">

                    <div class="management-summary-card">
                        <span>Total Testimoni</span>
                        <strong>{{ $testimonials->count() }}</strong>
                    </div>

                    <div class="management-summary-card">
                        <span>Aktif</span>
                        <strong>{{ $testimonials->where('is_active', true)->count() }}</strong>
                    </div>

                    <div class="management-summary-card">
                        <span>Terverifikasi</span>
                        <strong>{{ $testimonials->where('is_verified', true)->count() }}</strong>
                    </div>

                </div>

                <div class="management-table-card testimonials-table-card">

                    <div class="management-table-wrapper testimonials-table-wrapper">

                        <table class="management-table testimonials-management-table">

                            <thead>
                                <tr>
                                    <th class="testimonial-col-number">No.</th>
                                    <th class="testimonial-col-project">Proyek</th>
                                    <th class="testimonial-col-client">Klien</th>
                                    <th class="testimonial-col-content">Testimoni</th>
                                    <th class="testimonial-col-rating">Rating</th>
                                    <th class="testimonial-col-status">Status</th>
                                    <th class="testimonial-col-order">Urutan</th>
                                    <th class="testimonial-col-action">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($testimonials as $testimonial)

                                    <tr>

                                        <td class="testimonial-number">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            <div class="testimonial-project-cell">

                                                @if($testimonial->project_image)
                                                    <img
                                                        src="{{ asset('storage/' . $testimonial->project_image) }}"
                                                        alt="{{ $testimonial->project_name }}"
                                                        class="testimonial-project-image">
                                                @else
                                                    <div class="testimonial-project-placeholder"></div>
                                                @endif

                                                <div class="testimonial-project-info">
                                                    <strong>{{ $testimonial->project_name }}</strong>
                                                    <small>{{ $testimonial->service_category ?? '-' }}</small>
                                                </div>

                                            </div>
                                        </td>

                                        <td>
                                            <div class="testimonial-client-cell">

                                                @if($testimonial->client_photo)
                                                    <img
                                                        src="{{ asset('storage/' . $testimonial->client_photo) }}"
                                                        alt="{{ $testimonial->client_name }}"
                                                        class="testimonial-client-image">
                                                @else
                                                    <div class="testimonial-client-placeholder">
                                                        {{ strtoupper(substr($testimonial->client_name, 0, 1)) }}
                                                    </div>
                                                @endif

                                                <div class="testimonial-client-info">
                                                    <strong>{{ $testimonial->client_name }}</strong>
                                                    <small>{{ $testimonial->client_position ?? '-' }}</small>

                                                    @if($testimonial->is_verified)
                                                        <span class="testimonial-verified">
                                                            ✓ Terverifikasi
                                                        </span>
                                                    @else
                                                        <span class="testimonial-unverified">
                                                            Contoh Testimoni
                                                        </span>
                                                    @endif
                                                </div>

                                            </div>
                                        </td>

                                        <td>
                                            <div class="testimonial-content">
                                                {{ \Illuminate\Support\Str::limit($testimonial->testimonial, 100) }}
                                            </div>
                                        </td>

                                        <td>
                                            <span class="testimonial-rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    {{ $i <= $testimonial->rating ? '★' : '☆' }}
                                                @endfor
                                            </span>
                                        </td>

                                        <td>
                                            @if($testimonial->is_active)
                                                <span class="status-active">Aktif</span>
                                            @else
                                                <span class="status-inactive">Nonaktif</span>
                                            @endif
                                        </td>

                                        <td class="testimonial-order">
                                            {{ $testimonial->sort_order }}
                                        </td>

                                        <td>
                                            <div class="table-actions">

                                                <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}"
                                                   class="btn-edit">
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ route('admin.testimonials.destroy', $testimonial->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn-delete">
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="testimonial-empty">
                                            <strong>Belum Ada Testimoni</strong>
                                            <p>Silakan tambahkan testimoni pertama untuk ditampilkan di sini.</p>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

        </div>

    </main>

</div>

</body>
</html>
