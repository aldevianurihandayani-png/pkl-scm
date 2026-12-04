<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - SCM Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    @include('admin.partials.sidebar')

    <main class="dashboard-main">

        @include('admin.partials.navbar', [
            'pageTitle' => 'Pesan Masuk',
            'pageDescription' => 'Kelola pesan dan konsultasi dari calon klien SCM.'
        ])

        <div class="dashboard-content">
            <section class="management-page">

                <div class="management-heading">
                    <div>
                        <h2>Daftar Pesan Masuk</h2>
                        <p>Pesan konsultasi yang dikirim melalui website SCM.</p>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="management-table-card">

                    <div class="management-summary">
    <h3>Daftar Pesan</h3>

    <span class="message-count">
        {{ $messages->count() }} Pesan
    </span>
</div>

                    <div class="table-responsive">
                        <table class="management-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Pengirim</th>
                                    <th>Perusahaan</th>
                                    <th>Layanan</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($messages as $message)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $message->name }}</strong>
                                            <br>
                                            <small>{{ $message->email }}</small>
                                        </td>
                                        <td>{{ $message->company ?: '-' }}</td>
                                        <td>{{ $message->service }}</td>
                                        <td>{{ $message->created_at->format('d/m/Y') }}</td>

                                        <td>
                                            @if ($message->status === 'baru')
                                                <span class="badge">Baru</span>
                                            @elseif ($message->status === 'diproses')
                                                <span class="badge">Diproses</span>
                                            @else
                                                <span class="badge">Selesai</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="table-actions">
                                                <a href="{{ route('admin.contact-messages.show', $message->id) }}"
                                                   class="btn-edit">
                                                    Detail
                                                </a>

                                                <form action="{{ route('admin.contact-messages.destroy', $message->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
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
                                        <td colspan="7" style="text-align: center; padding: 30px;">
                                            Belum ada pesan masuk.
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
