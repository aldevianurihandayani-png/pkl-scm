<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCM System | Shafwah Creative Marketing</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/sistem.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <header class="system-navbar">
        <div class="navbar-container">
            <a href="{{ route('sistem') }}" class="system-logo">
                <img src="{{ asset('assets/img/logo-scm-studio.png') }}" alt="SCM Logo">
            </a>

            <nav class="navbar-menu">
                <a href="#beranda" class="active">Beranda</a>
                <a href="#tentang">Tentang Sistem</a>
                <a href="#fitur">Fitur</a>
            </nav>

            <div class="navbar-actions">
                <a href="{{ route('admin.login') }}" class="btn-login">Masuk</a>
                <a href="{{ route('register') }}" class="btn-register">Daftar Akun</a>
            </div>
        </div>
    </header>

    <main>

        <!-- HERO -->
        <section class="system-hero" id="beranda">
            <div class="hero-container">

                <div class="hero-content">
                    <span class="hero-label">
                        SHAFWAH CREATIVE MARKETING
                    </span>

                    <h1>
                        Kelola Kebutuhan Digital Bisnis Anda
                        <span>dalam Satu Sistem.</span>
                    </h1>

                    <p>
                        Platform pengelolaan layanan digital SCM yang membantu
                        tim bekerja lebih terstruktur, memantau permintaan layanan,
                        dan mengelola kebutuhan bisnis secara terintegrasi.
                    </p>

                    <div class="hero-buttons">
                        <a href="{{ route('admin.login') }}" class="btn-primary">
                            Masuk ke Sistem
                            <span>→</span>
                        </a>

                        <a href="{{ route('register') }}" class="btn-secondary">
                            Daftar Akun
                        </a>
                    </div>

                    <div class="hero-note">
                        <span class="note-dot"></span>
                        Sistem internal Shafwah Creative Marketing
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="visual-decoration decoration-one"></div>
                    <div class="visual-decoration decoration-two"></div>

                    <div class="dashboard-preview">
                        <div class="preview-header">
                            <div class="preview-brand">
                                <span class="preview-icon">S</span>
                                <div>
                                    <strong>SCM System</strong>
                                    <small>Management Dashboard</small>
                                </div>
                            </div>

                            <span class="preview-status">● Online</span>
                        </div>

                        <div class="preview-welcome">
                            <small>WELCOME TO SCM SYSTEM</small>
                            <h3>Dashboard Overview</h3>
                            <p>Kelola aktivitas dan kebutuhan layanan Anda.</p>
                        </div>

                        <div class="preview-stats">
                            <div class="stat-card">
                                <span class="stat-icon purple">▣</span>
                                <small>Permintaan Layanan</small>
                                <strong>24</strong>
                                <span class="stat-caption">Data permintaan</span>
                            </div>

                            <div class="stat-card">
                                <span class="stat-icon pink">✉</span>
                                <small>Pesan Masuk</small>
                                <strong>12</strong>
                                <span class="stat-caption">Pesan diterima</span>
                            </div>
                        </div>

                        <div class="preview-activity">
                            <div class="activity-heading">
                                <strong>Aktivitas Sistem</strong>
                                <span>Terbaru</span>
                            </div>

                            <div class="activity-item">
                                <span class="activity-marker"></span>
                                <div>
                                    <strong>Permintaan layanan diterima</strong>
                                    <small>Pengajuan layanan baru</small>
                                </div>
                                <span class="activity-time">Baru</span>
                            </div>

                            <div class="activity-item">
                                <span class="activity-marker second"></span>
                                <div>
                                    <strong>Pesan konsultasi masuk</strong>
                                    <small>Konsultasi pelanggan</small>
                                </div>
                                <span class="activity-time">Baru</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- TENTANG SISTEM -->
        <section class="system-about" id="tentang">
            <div class="section-container">
                <div class="section-heading">
                    <span class="section-label">TENTANG SISTEM</span>
                    <h2>Satu Platform untuk Pengelolaan yang Lebih Terarah</h2>
                    <p>
                        SCM System merupakan platform internal yang dirancang
                        untuk mendukung pengelolaan aktivitas dan layanan
                        Shafwah Creative Marketing secara lebih efektif.
                    </p>
                </div>

                <div class="about-highlight">
                    <div class="highlight-icon">✦</div>
                    <div>
                        <h3>Pengelolaan Terintegrasi</h3>
                        <p>
                            Menghubungkan pengelolaan permintaan layanan,
                            komunikasi, dan administrasi website dalam satu
                            platform yang mudah digunakan.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- FITUR -->
        <section class="system-features" id="fitur">
            <div class="section-container">
                <div class="section-heading">
                    <span class="section-label">FITUR SISTEM</span>
                    <h2>Fitur untuk Mendukung Aktivitas SCM</h2>
                    <p>
                        Berbagai fitur yang membantu proses pengelolaan
                        layanan dan operasional menjadi lebih terstruktur.
                    </p>
                </div>

                <div class="feature-grid">

                    <div class="feature-card">
                        <div class="feature-icon purple-icon">▤</div>
                        <h3>Manajemen Layanan</h3>
                        <p>
                            Mengelola informasi layanan digital yang tersedia
                            pada website SCM.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon pink-icon">✉</div>
                        <h3>Pesan Masuk</h3>
                        <p>
                            Memantau dan mengelola pesan yang dikirimkan
                            melalui formulir konsultasi.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon blue-icon">▣</div>
                        <h3>Permintaan Layanan</h3>
                        <p>
                            Mengelola pengajuan layanan serta memantau
                            perkembangan permintaan.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon green-icon">◉</div>
                        <h3>Manajemen Konten</h3>
                        <p>
                            Mengatur konten website seperti portofolio,
                            testimoni, dan informasi perusahaan.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon yellow-icon">♙</div>
                        <h3>Manajemen Admin</h3>
                        <p>
                            Mengelola akun pengguna dan mengatur hak akses
                            sesuai peran masing-masing.
                        </p>
                    </div>

                    <div class="feature-card">
                        <div class="feature-icon violet-icon">⚙</div>
                        <h3>Pengaturan Sistem</h3>
                        <p>
                            Mengelola informasi profil perusahaan dan
                            pengaturan sistem.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="system-cta">
            <div class="cta-container">
                <span class="section-label">MULAI SEKARANG</span>
                <h2>Siap Mengelola Aktivitas SCM?</h2>
                <p>
                    Masuk ke sistem untuk mulai mengakses fitur pengelolaan
                    sesuai dengan hak akses akun Anda.
                </p>

                <a href="{{ route('admin.login') }}" class="btn-cta">
                    Masuk ke Sistem <span>→</span>
                </a>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="system-footer">
        <div class="footer-container">
            <div class="footer-brand">
                <img src="{{ asset('assets/img/logo-scm-studio.png') }}" alt="SCM Logo">
                <p>Shafwah Creative Marketing</p>
            </div>

            <div class="footer-copy">
                &copy; {{ date('Y') }} Shafwah Creative Marketing.
                All Rights Reserved.
            </div>
        </div>
    </footer>

</body>
</html>
