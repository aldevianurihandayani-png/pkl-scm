<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Unit Bisnis | SCM Admin</title>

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
            'pageTitle' => 'Manajemen Unit Bisnis',
            'pageDescription' => 'Kelola logo unit bisnis Shafwah Group.'
        ])

        <div class="dashboard-content">

            <section class="management-page business-units-page">

                {{-- Heading --}}
                <div class="management-heading">
                    <div>
                        <h1>Manajemen Unit Bisnis</h1>
                        <p>Kelola logo unit bisnis yang ditampilkan pada website SCM.</p>
                    </div>

                    <a href="{{ route('admin.business-units.create') }}"
                       class="btn-primary">
                        + Tambah Logo
                    </a>
                </div>

                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Ringkasan Unit Bisnis --}}
                <div class="management-summary business-units-summary">

                    <div class="management-summary-card">
                        <span>Total Unit Bisnis</span>
                        <strong>{{ $businessUnits->count() }}</strong>
                    </div>

                    <div class="management-summary-card">
                        <span>Aktif</span>
                        <strong>{{ $businessUnits->where('is_active', true)->count() }}</strong>
                    </div>

                    <div class="management-summary-card">
                        <span>Nonaktif</span>
                        <strong>{{ $businessUnits->where('is_active', false)->count() }}</strong>
                    </div>

                </div>

                {{-- Daftar Unit Bisnis --}}
                <div class="management-table-card business-units-table-card">

                    <div class="management-table-heading">
                        <div>
                            <h3>Daftar Unit Bisnis</h3>
                            <p>Seluruh logo unit bisnis Shafwah Group yang dikelola melalui CMS.</p>
                        </div>
                    </div>

                    <div class="management-table-wrapper business-units-table-wrapper">

                        <table class="management-table business-units-table">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Logo</th>
                                    <th>Nama Unit Bisnis</th>
                                    <th>Urutan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($businessUnits as $businessUnit)
                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <img
                                                src="{{ asset('storage/' . $businessUnit->logo) }}"
                                                alt="{{ $businessUnit->name }}"
                                                class="business-unit-table-logo"
                                            >
                                        </td>

                                        <td>
                                            <span class="business-unit-name">
                                                {{ $businessUnit->name }}
                                            </span>
                                        </td>

                                        <td>{{ $businessUnit->sort_order }}</td>

                                        <td>
                                            @if ($businessUnit->is_active)
                                                <span class="status-active">Aktif</span>
                                            @else
                                                <span class="status-inactive">Nonaktif</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="table-actions business-unit-actions">

                                                <a href="{{ route('admin.business-units.edit', $businessUnit->id) }}"
                                                   class="btn-edit">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.business-units.destroy', $businessUnit->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus logo unit bisnis ini?')">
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
                                        <td colspan="6" class="business-unit-empty">
                                            Belum ada logo unit bisnis.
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
