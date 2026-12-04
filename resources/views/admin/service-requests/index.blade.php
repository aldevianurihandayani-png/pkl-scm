<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Layanan | SCM Admin</title>

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    @include('admin.partials.sidebar')

    <main class="dashboard-main">

        @include('admin.partials.navbar', [
            'pageTitle' => 'Permintaan Layanan',
            'pageDescription' => 'Kelola permintaan layanan dari calon klien SCM.'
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

                {{-- Ringkasan --}}
                <div class="management-stats">
                    <div class="management-stat-card">
                        <span>Total Permintaan</span>
                        <strong>{{ $serviceRequests->count() }}</strong>
                    </div>

                    <div class="management-stat-card">
                        <span>Menunggu</span>
                        <strong>{{ $serviceRequests->where('status', 'menunggu')->count() }}</strong>
                    </div>

                    <div class="management-stat-card">
                        <span>Sedang Berjalan</span>
                        <strong>{{ $serviceRequests->where('status', 'berjalan')->count() }}</strong>
                    </div>

                    <div class="management-stat-card">
                        <span>Selesai</span>
                        <strong>{{ $serviceRequests->where('status', 'selesai')->count() }}</strong>
                    </div>
                </div>

                {{-- Tabel Permintaan --}}
                <div class="management-table-card">

                    <div class="management-table-header">
                        <div>
                            <h3>Daftar Permintaan Layanan</h3>
                            <p>Data calon klien yang telah ditindaklanjuti dari pesan masuk.</p>
                        </div>
                    </div>

                    <div class="management-table-wrapper">
                        <table class="management-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Klien</th>
                                    <th>Perusahaan</th>
                                    <th>Layanan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($serviceRequests as $request)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <strong>{{ $request->contactMessage->name }}</strong>
                                        </td>

                                        <td>
                                            {{ $request->contactMessage->company ?: '-' }}
                                        </td>

                                        <td>
                                            {{ $request->contactMessage->service }}
                                        </td>

                                        <td>
                                            {{ $request->created_at->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            <span class="status-badge status-{{ $request->status }}">
                                                {{ ucfirst($request->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <div class="table-actions">
                                                <a href="{{ route('admin.service-requests.show', $request->id) }}"
                                                   class="btn-edit">
                                                    Detail
                                                </a>

                                                <form action="{{ route('admin.service-requests.destroy', $request->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus permintaan layanan ini?')">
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
                                        <td colspan="7" class="empty-state">
                                            Belum ada permintaan layanan.
                                            Silakan pilih pesan masuk yang ingin ditindaklanjuti.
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
