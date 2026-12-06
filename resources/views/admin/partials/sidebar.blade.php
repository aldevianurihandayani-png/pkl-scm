<aside class="admin-sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-logo">
            <img src="{{ asset('assets/img/logo-scm-studio-light.png') }}" alt="Logo SCM">
        </div>
        <div>
            <h2>SCM Admin</h2>
            <p>Management Panel</p>
        </div>
    </div>

    <p class="sidebar-label">Menu Utama</p>

    <nav class="sidebar-menu">

        <a href="{{ auth()->user()->isSuperAdmin()
            ? route('admin.dashboard')
            : route('admin.dashboard-admin') }}"
           class="{{ request()->routeIs('admin.dashboard', 'admin.dashboard-admin') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="8" height="8" rx="1"/>
                <rect x="13" y="3" width="8" height="5" rx="1"/>
                <rect x="13" y="10" width="8" height="11" rx="1"/>
                <rect x="3" y="13" width="8" height="8" rx="1"/>
            </svg>
            Dashboard
        </a>

        @if (auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.company-profile.edit') }}"
               class="{{ request()->routeIs('admin.company-profile.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="16" rx="2"/>
                    <path d="M9 20V9h6v11M7 8h.01M17 8h.01M7 12h.01M17 12h.01"/>
                </svg>
                Profil Perusahaan
            </a>
        @endif

        <a href="{{ auth()->user()->isSuperAdmin()
        ? route('admin.services.index')
        : route('admin.services-admin.index') }}"
   class="{{ request()->routeIs('admin.services.*') || request()->routeIs('admin.services-admin.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="7" width="18" height="14" rx="2"/>
                <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"/>
            </svg>
            Layanan
        </a>

        <a href="{{ auth()->user()->isSuperAdmin()
        ? route('admin.portfolios.index')
        : route('admin.portfolios-admin.index') }}"
   class="{{ request()->routeIs('admin.portfolios.*') || request()->routeIs('admin.portfolios-admin.*') ? 'active' : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="3" width="18" height="18" rx="2"/>
        <circle cx="8.5" cy="8.5" r="1.5"/>
        <path d="m21 15-5-5L5 21"/>
    </svg>
    Manajemen Portofolio
</a>

        <a href="{{ route('admin.business-units.index') }}"
           class="{{ request()->routeIs('admin.business-units.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="5" r="3"/>
                <circle cx="5" cy="19" r="3"/>
                <circle cx="19" cy="19" r="3"/>
                <path d="M12 8v4M5 16v-2h14v2"/>
            </svg>
            Klien / Unit Bisnis
        </a>

        <a href="{{ route('admin.testimonials.index') }}"
           class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>
            </svg>
            Testimoni
        </a>

    </nav>

    <p class="sidebar-label">Komunikasi</p>

    <nav class="sidebar-menu">

        <a href="{{ route('admin.contact-messages.index') }}"
           class="{{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <path d="m3 7 9 6 9-6"/>
            </svg>
            Pesan Masuk
        </a>

        <a href="{{ route('admin.service-requests.index') }}"
           class="{{ request()->routeIs('admin.service-requests.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="5" y="4" width="14" height="18" rx="2"/>
                <path d="M9 4V2h6v2M9 10h6M9 14h6M9 18h3"/>
            </svg>
            Permintaan Layanan
        </a>

    </nav>

    @if (auth()->user()->isSuperAdmin())

        <p class="sidebar-label">Administrasi</p>

        <nav class="sidebar-menu">

            <a href="{{ route('admin.admin.index') }}"
               class="{{ request()->routeIs('admin.admin.index', 'admin.admin.create', 'admin.admin.edit') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="10" cy="7" r="4"/>
                    <path d="M20 8v6M23 11h-6"/>
                </svg>
                Manajemen Admin
            </a>

            <a href="{{ route('admin.settings.index') }}"
               class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.6a8 8 0 0 1-1.5.9L16 21h-3l-.3-2.1a8 8 0 0 1-1.5-.9l-1.7.6-1.4-2.4 1.4-1.1a8 8 0 0 1 0-1.8l-1.4-1.1 1.4-2.4 1.7.6a8 8 0 0 1 1.5-.9L13 7h3l.3 2.1a8 8 0 0 1 1.5.9l1.7-.6 1.4 2.4-1.4 1.1a8 8 0 0 1-.1 2.1Z"/>
                </svg>
                Pengaturan
            </a>

        </nav>

    @endif

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf

        <button type="submit" class="logout-button">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 17l5-5-5-5M15 12H3"/>
                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
            </svg>
            Keluar
        </button>
    </form>

</aside>
