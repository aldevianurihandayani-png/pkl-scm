<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Admin - SCM</title>
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    @include('admin.partials.sidebar')

    <main class="dashboard-main">

        @include('admin.partials.navbar', [
            'pageTitle' => 'Notifikasi',
            'pageDescription' => 'Riwayat pemberitahuan aktivitas admin'
        ])

        <div class="dashboard-content">
            <section class="management-page">

                @if (session('success'))
                    <div class="form-feedback success">
                        {{ session('success') }}
                    </div>
                @endif

                <div style="
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    gap: 15px;
                    flex-wrap: wrap;
                    margin-bottom: 20px;
                ">
                    <div>
                        <h2>Semua Notifikasi</h2>
                        <p style="color: #777; margin-top: 5px;">
                            Berikut daftar pemberitahuan aktivitas website SCM.
                        </p>
                    </div>

                    @if ($notifications->whereNull('read_at')->count() > 0)
                        <form action="{{ route('admin.notifications.read-all') }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn-edit">
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    @endif
                </div>

                <div style="
                    background: white;
                    border-radius: 12px;
                    padding: 20px;
                ">

                    @forelse ($notifications as $notification)

                        <div style="
                            padding: 18px;
                            border-bottom: 1px solid #eee;
                            background: {{ $notification->read_at ? '#fff' : '#f5f3ff' }};
                            border-radius: 8px;
                            margin-bottom: 10px;
                        ">

                            <div style="
                                display: flex;
                                justify-content: space-between;
                                align-items: flex-start;
                                gap: 10px;
                            ">

                                <div>
                                    <strong style="color: #333;">
                                        {{ $notification->title }}
                                    </strong>

                                    @if (!$notification->read_at)
                                        <span style="
                                            background: #6d28d9;
                                            color: white;
                                            font-size: 10px;
                                            padding: 3px 8px;
                                            border-radius: 20px;
                                            margin-left: 5px;
                                        ">
                                            Baru
                                        </span>
                                    @endif

                                    <p style="
                                        color: #666;
                                        font-size: 14px;
                                        margin-top: 8px;
                                    ">
                                        {{ $notification->message }}
                                    </p>

                                    <small style="color: #999;">
                                        {{ $notification->created_at->format('d M Y, H:i') }}
                                    </small>
                                </div>

                                <a href="{{ route('admin.notifications.read', $notification->id) }}"
                                   style="
                                       color: #6d28d9;
                                       font-size: 13px;
                                       text-decoration: none;
                                       white-space: nowrap;
                                   ">
                                    {{ $notification->read_at ? 'Lihat Detail' : 'Buka Notifikasi' }}
                                </a>

                            </div>
                        </div>

                    @empty

                        <div style="
                            text-align: center;
                            padding: 50px 20px;
                            color: #999;
                        ">
                            <h3>Belum Ada Notifikasi</h3>
                            <p style="margin-top: 8px;">
                                Notifikasi aktivitas akan muncul di halaman ini.
                            </p>
                        </div>

                    @endforelse

                </div>

            </section>
        </div>

    </main>
</div>

</body>
</html>
