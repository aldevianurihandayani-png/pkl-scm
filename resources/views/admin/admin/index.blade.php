<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Admin | SCM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body class="dashboard-page admin-management-page">

    <div class="dashboard-layout">

        @include('admin.partials.sidebar')

        <main class="dashboard-main">

            @include('admin.partials.navbar', [
                'pageTitle' => 'Manajemen Admin',
                'pageDescription' => 'Kelola akun administrator website SCM'
            ])

            <div class="admin-management-main">

                <header class="management-header">
                    <div>
                        <span class="management-eyebrow">ADMINISTRASI SCM</span>
                        <h1>Manajemen Admin</h1>
                        <p>Kelola akun administrator website SCM.</p>
                    </div>

                    <a href="{{ route('admin.admin.create') }}" class="management-primary-button">
                        + Tambah Admin
                    </a>
                </header>

                @if (session('success'))
                    <div class="management-alert success-alert" id="successAlert">
                        <div class="alert-content">
                            <span class="alert-icon">✓</span>
                            <span>{{ session('success') }}</span>
                        </div>

                        <button type="button"
                                class="alert-close"
                                onclick="document.getElementById('successAlert').remove()">
                            &times;
                        </button>
                    </div>
                @endif

                
{{-- PENDAFTARAN MENUNGGU PERSETUJUAN --}}
<section class="management-card pending-registration-card">

    <div class="management-card-heading">
        <div>
            <h2>Pendaftaran Menunggu Persetujuan</h2>
            <p>Periksa dan tentukan hak akses akun yang mendaftar.</p>
        </div>

        <span class="admin-total">
            {{ $pendingAdmins->count() }} Menunggu
        </span>
    </div>

    <div class="management-table-wrapper">
        <table class="management-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pendaftar</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                    <th>Role yang Diberikan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($pendingAdmins as $pending)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="admin-name">
                            {{ $pending->name }}
                        </td>

                        <td>{{ $pending->email }}</td>

                        <td>
                            {{ $pending->created_at->format('d-m-Y') }}
                        </td>

                        <td>
                            <select
                                name="role"
                                form="approve-form-{{ $pending->id }}"
                                class="approval-role-select"
                                required
                            >
                                <option value="admin">Admin</option>
                                <option value="super_admin">Super Admin</option>
                            </select>
                        </td>

                        <td>
                            <div class="management-action-buttons approval-actions">

                                <form
                                    id="approve-form-{{ $pending->id }}"
                                    action="{{ route('admin.admin.approve', $pending->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Setujui pendaftaran {{ addslashes($pending->name) }}?')"
                                >
                                    @csrf

                                    <button type="submit" class="approval-approve-button">
                                        Setujui
                                    </button>
                                </form>

                                <form
                                    action="{{ route('admin.admin.reject', $pending->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Tolak pendaftaran {{ addslashes($pending->name) }}?')"
                                >
                                    @csrf

                                    <button type="submit" class="approval-reject-button">
                                        Tolak
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="empty-table">
                            Tidak ada pendaftaran yang menunggu persetujuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>

                {{-- DAFTAR ADMIN YANG SUDAH DISETUJUI --}}
                <section class="management-card">

                    <div class="management-card-heading">
                        <div>
                            <h2>Daftar Administrator</h2>
                            <p>Informasi akun yang memiliki akses sebagai Admin SCM.</p>
                        </div>

                        <span class="admin-total">
                            {{ $admins->count() }} Admin
                        </span>
                    </div>

                    <div class="management-table-wrapper">
                        <table class="management-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Admin</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Tanggal Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($admins as $admin)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td class="admin-name">
                                            {{ $admin->name }}
                                        </td>

                                        <td>{{ $admin->email }}</td>

                                        <td>
                                            <span class="role-badge">Admin</span>
                                        </td>

                                        <td>
                                            {{ $admin->created_at->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            <div class="management-action-buttons">

                                                <a href="{{ route('admin.admin.edit', $admin->id) }}"
                                                   class="management-edit-button">
                                                    Edit
                                                </a>

                                                <form action="{{ route('admin.admin.destroy', $admin->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus akun Admin {{ addslashes($admin->name) }}? Akun yang dihapus tidak dapat dikembalikan.')">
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
                                        <td colspan="6" class="empty-table">
                                            Belum ada akun Admin.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </section>

                <a href="{{ route('admin.dashboard') }}" class="management-back-link">
                    ← Kembali ke Dashboard
                </a>

            </div>

        </main>

    </div>

    <script>
        setTimeout(function () {
            const alert = document.getElementById('successAlert');

            if (alert) {
                alert.style.transition = 'opacity 0.4s ease';
                alert.style.opacity = '0';

                setTimeout(function () {
                    alert.remove();
                }, 400);
            }
        }, 4000);
    </script>

</body>
</html>
