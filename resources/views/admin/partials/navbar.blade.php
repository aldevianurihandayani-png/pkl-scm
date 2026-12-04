<header class="dashboard-header">
    <div>
        <h1>{{ $pageTitle ?? 'Dashboard' }}</h1>
        <p>{{ $pageDescription ?? 'Shafwah Creative Marketing' }}</p>
    </div>

    <div style="display: flex; align-items: center; gap: 24px;">

        {{-- Notifikasi Admin --}}
        <div style="position: relative;">
            @php
                $unreadCount = auth()->user()
                    ->adminNotifications()
                    ->whereNull('read_at')
                    ->count();

                $notifications = auth()->user()
                    ->adminNotifications()
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp

            <details style="position: relative;">
                
<summary style="
    list-style: none;
    cursor: pointer;
    position: relative;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f3eaff;
    border: 1px solid #eadcff;
    border-radius: 12px;
    color: #6d28d9;
    transition: all 0.2s ease;
">
    <svg xmlns="http://www.w3.org/2000/svg"
         width="21"
         height="21"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round">
        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
        <path d="M10 21h4"/>
    </svg>

    @if ($unreadCount > 0)
        <span style="
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            border: 2px solid white;
            border-radius: 50%;
            min-width: 18px;
            height: 18px;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 3px;
        ">
            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
        </span>
    @endif
</summary>


                {{-- Dropdown Notifikasi --}}
                <div style="
                    position: absolute;
                    top: 40px;
                    right: 0;
                    width: 320px;
                    max-width: 85vw;
                    background: white;
                    border: 1px solid #e5e7eb;
                    border-radius: 12px;
                    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
                    z-index: 1000;
                    overflow: hidden;
                ">

                    <div style="
                        padding: 15px;
                        border-bottom: 1px solid #e5e7eb;
                        font-weight: 600;
                        color: #1f2937;
                    ">
                        Notifikasi
                    </div>

                    @forelse ($notifications as $notification)
                        <a href="{{ route('admin.notifications.read', $notification->id) }}"
                           style="
                               display: block;
                               padding: 13px 15px;
                               text-decoration: none;
                               color: #374151;
                               border-bottom: 1px solid #f1f1f1;
                               background: {{ $notification->read_at ? '#ffffff' : '#f5f3ff' }};
                           ">

                            <strong style="font-size: 13px;">
                                {{ $notification->title }}
                            </strong>

                            <p style="
                                font-size: 12px;
                                margin: 5px 0;
                                color: #6b7280;
                            ">
                                {{ $notification->message }}
                            </p>

                            <small style="color: #9ca3af;">
                                {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </a>
                    @empty
                        <p style="
                            padding: 20px;
                            text-align: center;
                            color: #9ca3af;
                            font-size: 13px;
                        ">
                            Belum ada notifikasi.
                        </p>
                    @endforelse

                    {{-- Link Semua Notifikasi --}}
                    <div style="
                        padding: 12px;
                        text-align: center;
                        border-top: 1px solid #e5e7eb;
                    ">
                        <a href="{{ route('admin.notifications.index') }}"
                           style="
                               color: #6d28d9;
                               text-decoration: none;
                               font-size: 13px;
                               font-weight: 600;
                           ">
                            Lihat Semua Notifikasi
                        </a>
                    </div>

                </div>
            </details>
        </div>

        {{-- Profil Admin --}}
        <div class="admin-profile">
            <strong>{{ auth()->user()->name }}</strong>
            <span>
                {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}
            </span>
        </div>

    </div>
</header>
