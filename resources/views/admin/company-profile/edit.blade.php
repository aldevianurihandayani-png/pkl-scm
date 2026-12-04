<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Perusahaan | SCM Admin</title>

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
            'pageTitle' => 'Profil Perusahaan',
            'pageDescription' => 'Kelola informasi perusahaan Shafwah Creative Marketing'
        ])

        <section class="dashboard-content">

            <div class="management-page company-profile-page">

                <div class="management-heading">
                    <div>
                        <h2>Profil Perusahaan</h2>
                        <p>Kelola informasi perusahaan dan seluruh konten halaman Tentang Kami.</p>
                    </div>
                </div>

                @if (session('success'))
                    <div class="form-alert form-alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="form-alert form-alert-error">
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="management-form-card">

                    <form action="{{ route('admin.company-profile.update') }}" method="POST">

                        @csrf
                        @method('PUT')

                        {{-- IDENTITAS PERUSAHAAN --}}
                        <div class="form-section">

                            <h3>Identitas Perusahaan</h3>
                            <p>Informasi dasar yang menggambarkan identitas SCM.</p>

                            <div class="form-group">
                                <label for="company_name">Nama Perusahaan <span>*</span></label>
                                <input
                                    type="text"
                                    id="company_name"
                                    name="company_name"
                                    value="{{ old('company_name', $companyProfile->company_name) }}"
                                    placeholder="Contoh: Shafwah Creative Marketing"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="tagline">Tagline Perusahaan</label>
                                <input
                                    type="text"
                                    id="tagline"
                                    name="tagline"
                                    value="{{ old('tagline', $companyProfile->tagline) }}"
                                    placeholder="Masukkan tagline perusahaan"
                                >
                            </div>

                        </div>

                        {{-- DESKRIPSI PERUSAHAAN --}}
                        <div class="form-section">

                            <h3>Deskripsi Perusahaan</h3>
                            <p>Informasi singkat dan penjelasan lengkap mengenai SCM.</p>

                            <div class="form-group">
                                <label for="short_description">Deskripsi Singkat</label>
                                <textarea
                                    id="short_description"
                                    name="short_description"
                                    rows="3"
                                    placeholder="Tuliskan gambaran singkat perusahaan..."
                                >{{ old('short_description', $companyProfile->short_description) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="description">Profil Lengkap Perusahaan</label>
                                <textarea
                                    id="description"
                                    name="description"
                                    rows="6"
                                    placeholder="Tuliskan profil lengkap perusahaan..."
                                >{{ old('description', $companyProfile->description) }}</textarea>
                            </div>

                        </div>

                        {{-- VISI DAN MISI --}}
                        <div class="form-section">

                            <h3>Visi dan Misi</h3>
                            <p>Kelola visi dan poin-poin misi perusahaan yang ditampilkan pada halaman Tentang Kami.</p>

                            <div class="form-group">
                                <label for="vision">Visi Perusahaan</label>
                                <textarea
                                    id="vision"
                                    name="vision"
                                    rows="3"
                                    placeholder="Tuliskan visi perusahaan..."
                                >{{ old('vision', $companyProfile->vision) }}</textarea>
                            </div>

                            @php
                                $missions = old('missions', $companyProfile->missions ?? [
                                    '', '', '', ''
                                ]);
                            @endphp

                            @foreach ($missions as $index => $mission)
                                <div class="form-group">
                                    <label for="mission_{{ $index }}">Misi {{ $index + 1 }}</label>
                                    <textarea
                                        id="mission_{{ $index }}"
                                        name="missions[]"
                                        rows="2"
                                        placeholder="Tuliskan misi perusahaan..."
                                    >{{ $mission }}</textarea>
                                </div>
                            @endforeach

                        </div>

                        {{-- CORE VALUES --}}
                        <div class="form-section company-repeater-section">

                            <h3>Core Values</h3>
                            <p>Kelola delapan nilai utama yang menjadi pedoman SCM.</p>

                            @php
                                $coreValues = old('core_values', $companyProfile->core_values ?? [
                                    ['title' => 'Integritas', 'description' => ''],
                                    ['title' => 'Kualitas', 'description' => ''],
                                    ['title' => 'Komitmen Pelanggan', 'description' => ''],
                                    ['title' => 'Kerja Sama', 'description' => ''],
                                    ['title' => 'Personal Accountability', 'description' => ''],
                                    ['title' => 'Agen Perubahan', 'description' => ''],
                                    ['title' => 'Menjunjung Keragaman', 'description' => ''],
                                    ['title' => 'Keinginan Untuk Menang', 'description' => ''],
                                ]);
                            @endphp

                            @foreach ($coreValues as $index => $value)
                                <div class="form-group">
                                    <label>Nilai {{ $index + 1 }} - Nama Nilai</label>
                                    <input
                                        type="text"
                                        name="core_values[{{ $index }}][title]"
                                        value="{{ $value['title'] ?? '' }}"
                                        placeholder="Nama nilai"
                                    >

                                    <label>Deskripsi Nilai {{ $index + 1 }}</label>
                                    <textarea
                                        name="core_values[{{ $index }}][description]"
                                        rows="2"
                                        placeholder="Jelaskan nilai tersebut..."
                                    >{{ $value['description'] ?? '' }}</textarea>
                                </div>
                            @endforeach

                        </div>

                        {{-- KEUNGGULAN SCM --}}
                        <div class="form-section company-repeater-section">

                            <h3>Keunggulan SCM</h3>
                            <p>Kelola keunggulan yang ditampilkan pada bagian Mengapa Memilih SCM.</p>

                            @php
                                $advantages = old('advantages', $companyProfile->advantages ?? [
                                    ['title' => 'Tim Profesional', 'description' => ''],
                                    ['title' => 'Strategi Tepat Sasaran', 'description' => ''],
                                    ['title' => 'Hasil Terukur', 'description' => ''],
                                    ['title' => 'Kreatif & Inovatif', 'description' => ''],
                                ]);
                            @endphp

                            @foreach ($advantages as $index => $advantage)
                                <div class="form-group">
                                    <label>Keunggulan {{ $index + 1 }} - Judul</label>
                                    <input
                                        type="text"
                                        name="advantages[{{ $index }}][title]"
                                        value="{{ $advantage['title'] ?? '' }}"
                                        placeholder="Judul keunggulan"
                                    >

                                    <label>Deskripsi Keunggulan {{ $index + 1 }}</label>
                                    <textarea
                                        name="advantages[{{ $index }}][description]"
                                        rows="2"
                                        placeholder="Jelaskan keunggulan SCM..."
                                    >{{ $advantage['description'] ?? '' }}</textarea>
                                </div>
                            @endforeach

                        </div>

                        {{-- ALUR KERJA --}}
                        <div class="form-section company-repeater-section">

                            <h3>Alur Kerja</h3>
                            <p>Kelola lima tahapan proses kerja SCM. Gambar alur kerja tetap menggunakan aset yang sudah tersedia.</p>

                            @php
                                $workflows = old('workflows', $companyProfile->workflows ?? [
                                    ['title' => 'Konsultasi Awal', 'description' => ''],
                                    ['title' => 'Perencanaan Strategi', 'description' => ''],
                                    ['title' => 'Produksi & Implementasi', 'description' => ''],
                                    ['title' => 'Review & Penyesuaian', 'description' => ''],
                                    ['title' => 'Go Live & Evaluasi', 'description' => ''],
                                ]);
                            @endphp

                            @foreach ($workflows as $index => $workflow)
                                <div class="form-group">
                                    <label>Tahapan {{ $index + 1 }} - Judul</label>
                                    <input
                                        type="text"
                                        name="workflows[{{ $index }}][title]"
                                        value="{{ $workflow['title'] ?? '' }}"
                                        placeholder="Nama tahapan"
                                    >

                                    <label>Deskripsi Tahapan {{ $index + 1 }}</label>
                                    <textarea
                                        name="workflows[{{ $index }}][description]"
                                        rows="2"
                                        placeholder="Jelaskan tahapan kerja..."
                                    >{{ $workflow['description'] ?? '' }}</textarea>
                                </div>
                            @endforeach

                        </div>

                        {{-- INFORMASI KONTAK --}}
                        <div class="form-section">

                            <h3>Informasi Kontak</h3>
                            <p>Informasi yang dapat digunakan pengunjung untuk menghubungi SCM.</p>

                            <div class="form-group">
                                <label for="address">Alamat Perusahaan</label>
                                <textarea
                                    id="address"
                                    name="address"
                                    rows="3"
                                    placeholder="Masukkan alamat lengkap perusahaan..."
                                >{{ old('address', $companyProfile->address) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="phone">Nomor Telepon</label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $companyProfile->phone) }}"
                                    placeholder="Contoh: 08xxxxxxxxxx"
                                >
                            </div>

                            <div class="form-group">
                                <label for="whatsapp">Nomor WhatsApp</label>
                                <input
                                    type="text"
                                    id="whatsapp"
                                    name="whatsapp"
                                    value="{{ old('whatsapp', $companyProfile->whatsapp) }}"
                                    placeholder="Contoh: 628xxxxxxxxxx"
                                >
                            </div>

                            <div class="form-group">
                                <label for="email">Email Perusahaan</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $companyProfile->email) }}"
                                    placeholder="Contoh: info@shafwah.com"
                                >
                            </div>

                            <div class="form-group">
                                <label for="website">Website Perusahaan</label>
                                <input
                                    type="text"
                                    id="website"
                                    name="website"
                                    value="{{ old('website', $companyProfile->website) }}"
                                    placeholder="Contoh: https://www.shafwah.com"
                                >
                            </div>

                        </div>

                        {{-- MEDIA SOSIAL --}}
                        <div class="form-section">

                            <h3>Media Sosial</h3>
                            <p>Masukkan tautan akun media sosial resmi perusahaan.</p>

                            <div class="form-group">
                                <label for="instagram">Instagram</label>
                                <input
                                    type="text"
                                    id="instagram"
                                    name="instagram"
                                    value="{{ old('instagram', $companyProfile->instagram) }}"
                                    placeholder="https://www.instagram.com/..."
                                >
                            </div>

                            <div class="form-group">
                                <label for="facebook">Facebook</label>
                                <input
                                    type="text"
                                    id="facebook"
                                    name="facebook"
                                    value="{{ old('facebook', $companyProfile->facebook) }}"
                                    placeholder="https://www.facebook.com/..."
                                >
                            </div>

                            <div class="form-group">
                                <label for="tiktok">TikTok</label>
                                <input
                                    type="text"
                                    id="tiktok"
                                    name="tiktok"
                                    value="{{ old('tiktok', $companyProfile->tiktok) }}"
                                    placeholder="https://www.tiktok.com/@..."
                                >
                            </div>

                            <div class="form-group">
                                <label for="youtube">YouTube</label>
                                <input
                                    type="text"
                                    id="youtube"
                                    name="youtube"
                                    value="{{ old('youtube', $companyProfile->youtube) }}"
                                    placeholder="https://www.youtube.com/@..."
                                >
                            </div>

                        </div>

                        {{-- TOMBOL --}}
                        <div class="form-action">

                            <a href="{{ route('admin.dashboard') }}"
                               class="management-cancel-button">
                                Batal
                            </a>

                            <button type="submit" class="management-primary-button">
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
