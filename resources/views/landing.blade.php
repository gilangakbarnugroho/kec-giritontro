<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('giritontro.name') }}</title>
    <meta name="description" content="Portal resmi layanan terpadu Kecamatan Giritontro, Kabupaten Wonogiri: pengajuan surat pengantar (SKCK, Nikah, Kartu Keluarga), laporan masyarakat, pengaduan, dan pelacakan tiket.">
    <meta name="keywords" content="Kecamatan Giritontro, Wonogiri, Layanan Terpadu, Surat Pengantar SKCK, Surat Pengantar Nikah, Kartu Keluarga, Lapor Giritontro">
    <meta name="author" content="Pemerintah Kecamatan Giritontro, Kabupaten Wonogiri">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ config('giritontro.name') }}">
    <meta property="og:description" content="Ajukan surat pengantar SKCK, Nikah, dan KK serta sampaikan laporan dan pengaduan masyarakat di 7 desa/kelurahan se-Kecamatan Giritontro secara daring.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset(config('giritontro.logo_path')) }}">
    <meta name="twitter:card" content="summary">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset(config('giritontro.logo_path')) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/navigation.css') }}?v={{ filemtime(public_path('css/navigation.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/public-ui.css') }}?v={{ filemtime(public_path('css/public-ui.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/transparency.css') }}?v={{ filemtime(public_path('css/transparency.css')) }}">
</head>
<body class="landing-ui home-page">
    <a class="skip-link" href="#main">Lewati ke konten</a>
    <header class="home-header">
        <nav aria-label="Navigasi utama">
            <a href="{{ url('/') }}" class="home-brand">
                <img src="{{ asset(config('giritontro.logo_path')) }}" alt="Logo Kabupaten Wonogiri">
                <span>
                    <span class="home-brand-sub">{{ config('giritontro.regency') }}</span>
                    Kecamatan Giritontro<span class="brand-dot">.</span>
                </span>
            </a>
            <button class="site-menu-toggle" type="button" data-site-menu aria-controls="landingNavigation" aria-expanded="false" aria-label="Buka navigasi">☰ <span>Menu</span></button>
            <div id="landingNavigation" class="site-navigation">
                <div class="home-links">
                    <a href="#platform">Cara kerja</a>
                    <a href="#features">Layanan</a>
                    <a href="{{ route('public.letters.create') }}">Ajukan surat</a>
                    <a href="{{ route('public.reports.create') }}">Kirim laporan</a>
                    <a href="#berita">Berita</a>
                    <a href="#ppid">PPID</a>
                    <a href="#transparansi">Transparansi</a>
                    <a href="{{ route('public.track') }}">Lacak tiket</a>
                </div>
                <div class="home-actions">
                    @auth
                        <a href="{{ route('home') }}" class="home-button small">Buka dashboard <span aria-hidden="true">↗</span></a>
                    @else
                        <a href="{{ route('login') }}" class="home-login">Masuk</a>
                        <a href="{{ route('register') }}" class="home-button small">Daftar akun <span aria-hidden="true">↗</span></a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main id="main">
        <section class="home-hero home-container" aria-labelledby="hero-title">
            <div class="hero-copy">
                <span class="home-eyebrow"><span class="live-dot"></span> SISTEM LAYANAN TERPADU · KABUPATEN WONOGIRI</span>
                <h1 id="hero-title">Pelayanan publik<br>Kecamatan <em>Giritontro</em><br>dalam satu pintu.</h1>
                <p>Ajukan surat pengantar SKCK, Nikah, maupun Kartu Keluarga, atau sampaikan laporan dan aspirasi Anda untuk tujuh desa dan kelurahan di Kecamatan Giritontro secara transparan.</p>
                <div class="hero-actions">
                    <a href="{{ route('public.letters.create') }}" class="home-button">Ajukan surat pengantar <span aria-hidden="true">↗</span></a>
                    <a href="{{ route('public.reports.create') }}" class="home-secondary">Sampaikan laporan <span aria-hidden="true">→</span></a>
                </div>
                <div class="hero-note">
                    <span>✓</span> Tanpa wajib login
                    <span>✓</span> Terhubung ke 7 Desa/Kelurahan
                    <span>✓</span> TTE Srikandi &amp; pelacakan kode rahasia
                </div>
            </div>

            <div class="hero-art" aria-label="Ilustrasi alur layanan Kecamatan Giritontro">
                <div class="art-grid" aria-hidden="true"></div>
                <span class="art-caption">KECAMATAN GIRITONTRO · LAYANAN TERINTEGRASI</span>
                <div class="report-preview">
                    <div class="preview-top">
                        <span><span class="preview-icon" aria-hidden="true">✉</span> Surat Pengantar &amp; Aduan</span>
                        <span class="example-label">SIMULASI ALUR</span>
                    </div>
                    <div class="preview-body">
                        <span class="preview-category">SKCK · NIKAH · KARTU KELUARGA</span>
                        <h2>Proses jelas dari Desa<br>hingga TTE Kecamatan.</h2>
                        <p>Verifikasi wilayah desa/kelurahan, persetujuan Kecamatan, hingga berkas PDF bertanda tangan elektronik siap unduh.</p>
                        <div class="preview-meta">
                            <span>◎ &nbsp; 7 Desa &amp; Kelurahan</span>
                            <span class="preview-status">Proses TTE Srikandi</span>
                        </div>
                    </div>
                    <ol class="preview-progress">
                        <li class="done"><span>✓</span>Diajukan</li>
                        <li class="done"><span>✓</span>Desa</li>
                        <li class="current"><span>3</span>Kecamatan</li>
                        <li><span>4</span>Selesai</li>
                    </ol>
                </div>
                <div class="art-note">
                    <span class="note-icon" aria-hidden="true">✓</span>
                    <div>
                        <strong>Nomor Tiket &amp; Kode Rahasia</strong>
                        <span>Data pribadi dilindungi enkripsi, status dapat dipantau kapan saja.</span>
                    </div>
                </div>
                <span class="art-bottom">JALAN RAYA GIRITONTRO – WONOGIRI 57676 <span aria-hidden="true">↗</span></span>
            </div>
        </section>

        <div class="service-strip">
            <div class="home-container">
                <span>Satu portal untuk<br><strong>warga Giritontro.</strong></span>
                <span>01 &nbsp; Pengantar SKCK, Nikah, KK</span>
                <span>02 &nbsp; Laporan &amp; Pengaduan Warga</span>
                <span>03 &nbsp; Verifikasi Desa &amp; Kecamatan</span>
                <span>04 &nbsp; Lacak Tiket Rahasia</span>
            </div>
        </div>

        <section id="platform" class="home-section home-container">
            <div class="section-heading">
                <div>
                    <span class="home-eyebrow">CARA KERJA LAYANAN</span>
                    <h2>Mudah diajukan.<br>Terpantau di setiap tahap.</h2>
                </div>
                <p>Baik pengajuan surat pengantar maupun laporan wilayah, seluruh alur tercatat rapi dari desa/kelurahan hingga kecamatan.</p>
            </div>
            <div class="steps-grid">
                <article>
                    <span class="step-number">01</span>
                    <h3>Isi formulir &amp; pilih wilayah</h3>
                    <p>Pilih jenis layanan (Pengantar SKCK, Nikah, KK, Laporan, atau Pengaduan) dan tentukan desa/kelurahan tujuan atau asal domisili Anda.</p>
                </article>
                <article>
                    <span class="step-number">02</span>
                    <h3>Simpan tiket &amp; kode rahasia</h3>
                    <p>Sistem menerbitkan nomor tiket beserta kode pelacakan 12 karakter. Simpan keduanya untuk mengecek progres dan mengunduh surat final.</p>
                </article>
                <article>
                    <span class="step-number">03</span>
                    <h3>Verifikasi hingga selesai</h3>
                    <p>Desa/Kelurahan dan Kecamatan memeriksa pengajuan. Untuk surat, dokumen ber-TTE Camat Giritontro dapat diunduh langsung dari halaman lacak.</p>
                </article>
            </div>
        </section>

        <section id="features" class="home-section features-section">
            <div class="home-container">
                <div class="section-heading">
                    <div>
                        <span class="home-eyebrow">LAYANAN UTAMA KECAMATAN</span>
                        <h2>Pilih layanan yang<br>Anda butuhkan.</h2>
                    </div>
                    <p>Seluruh layanan dapat diakses warga tanpa wajib membuat akun, atau masuk ke akun untuk menyimpan riwayat pribadi.</p>
                </div>
                <div class="features-grid">
                    <article class="feature-featured">
                        <span class="feature-symbol" aria-hidden="true">✉</span>
                        <h3>Pengajuan Format Surat Pengantar</h3>
                        <p>Buat pengajuan Surat Pengantar SKCK, Surat Pengantar Nikah (KUA), dan Surat Pengantar Permohonan Kartu Keluarga (KK) dengan alur verifikasi Desa dan TTE Camat Giritontro.</p>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px;">
                            <a href="{{ route('public.letters.create', 'skck') }}" style="background:rgba(255,255,255,0.14);color:#fbbf24;padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;">SKCK</a>
                            <a href="{{ route('public.letters.create', 'nikah') }}" style="background:rgba(255,255,255,0.14);color:#fbbf24;padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;">Nikah</a>
                            <a href="{{ route('public.letters.create', 'kk') }}" style="background:rgba(255,255,255,0.14);color:#fbbf24;padding:6px 12px;border-radius:6px;font-size:11px;font-weight:700;">Kartu Keluarga</a>
                        </div>
                        <a href="{{ route('public.letters.create') }}">Mulai ajukan surat <span aria-hidden="true">→</span></a>
                    </article>
                    <article>
                        <span class="feature-symbol" aria-hidden="true">↗</span>
                        <h3>Laporan Masyarakat</h3>
                        <p>Laporkan kondisi jalan rusak, drainase, penerangan jalan, fasilitas umum, atau kebutuhan penanganan lingkungan di wilayah desa/kelurahan Anda.</p>
                        <a href="{{ route('public.reports.create') }}">Kirim laporan <span aria-hidden="true">→</span></a>
                    </article>
                    <article>
                        <span class="feature-symbol" aria-hidden="true">◎</span>
                        <h3>Keluhan &amp; Aspirasi Pelayanan</h3>
                        <p>Sampaikan masukan, kendala pelayanan publik, maupun saran perbaikan untuk Pemerintah Kecamatan Giritontro dan tujuh desa/kelurahan.</p>
                        <a href="{{ route('public.complaints.create') }}">Kirim pengaduan <span aria-hidden="true">→</span></a>
                    </article>
                    <article>
                        <span class="feature-symbol" aria-hidden="true">≡</span>
                        <h3>Portal Akun &amp; Riwayat Terpadu</h3>
                        <p>Masuk dengan akun warga untuk melihat seluruh pengajuan surat, laporan, unduhan PDF ber-TTE, dan riwayat penanganan dalam satu dashboard.</p>
                        <a href="{{ auth()->check() ? route('home') : route('login') }}">{{ auth()->check() ? 'Buka dashboard saya' : 'Masuk ke portal akun' }} <span aria-hidden="true">→</span></a>
                    </article>
                </div>
            </div>
        </section>

        <section id="berita" class="home-section home-container" aria-labelledby="berita-title">
            <div class="section-heading">
                <div>
                    <span class="home-eyebrow">KABAR KECAMATAN (WORDPRESS)</span>
                    <h2 id="berita-title">Berita, Pengumuman &amp;<br>Agenda Kegiatan.</h2>
                </div>
                <p>Informasi resmi terbaru yang disinkronkan dari portal utama Kecamatan Giritontro (<a href="{{ config('giritontro.website_url') }}" target="_blank" rel="noopener" style="color:#0f2e5a;font-weight:700;">{{ config('giritontro.website') }}</a>).</p>
            </div>

            @if(!empty($wpFeed['berita']))
                <div class="wp-news-grid">
                    @foreach($wpFeed['berita'] as $post)
                        <article class="wp-news-card">
                            @if(!empty($post['image']))
                                <img class="wp-news-thumb" src="{{ $post['image'] }}" alt="{{ $post['title'] }}" loading="lazy">
                            @else
                                <div class="wp-news-thumb-placeholder" aria-hidden="true">KG</div>
                            @endif
                            <div class="wp-news-body">
                                @if(!empty($post['date']))
                                    <span class="wp-news-date">{{ $post['date'] }}</span>
                                @endif
                                <h3>{{ $post['title'] }}</h3>
                                <p>{{ $post['excerpt'] }}</p>
                                <a class="wp-news-more" href="{{ $post['link'] }}" target="_blank" rel="noopener">Baca selengkapnya →</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="profile-card">
                    <p style="margin:0;font-size:13px;color:#475569;">
                        Berita terbaru akan tampil otomatis di sini saat terhubung ke WordPress REST API (<a href="{{ config('giritontro.website_url') }}" target="_blank" rel="noopener" style="color:#0f2e5a;font-weight:700;">{{ config('giritontro.website') }}</a>).
                    </p>
                </div>
            @endif

            @if(!empty($wpFeed['pengumuman']) || !empty($wpFeed['agenda']))
                <div class="wp-two-panels">
                    <div class="wp-panel">
                        <div class="wp-panel-head">
                            <h3>Pengumuman</h3>
                            <a href="{{ config('giritontro.website_url') }}" target="_blank" rel="noopener">Lihat semua</a>
                        </div>
                        @if(!empty($wpFeed['pengumuman']))
                            <ul class="wp-list">
                                @foreach($wpFeed['pengumuman'] as $item)
                                    <li>
                                        <a href="{{ $item['link'] }}" target="_blank" rel="noopener">
                                            <span>{{ $item['title'] }}</span>
                                            @if(!empty($item['date']))<time>{{ $item['date'] }}</time>@endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p style="margin:0;font-size:12px;color:#64748b;">Belum ada pengumuman terbaru.</p>
                        @endif
                    </div>
                    <div class="wp-panel">
                        <div class="wp-panel-head">
                            <h3>Agenda Kegiatan</h3>
                            <a href="{{ config('giritontro.website_url') }}" target="_blank" rel="noopener">Lihat semua</a>
                        </div>
                        @if(!empty($wpFeed['agenda']))
                            <ul class="wp-list">
                                @foreach($wpFeed['agenda'] as $item)
                                    <li>
                                        <a href="{{ $item['link'] }}" target="_blank" rel="noopener">
                                            <span>{{ $item['title'] }}</span>
                                            @if(!empty($item['date']))<time>{{ $item['date'] }}</time>@endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p style="margin:0;font-size:12px;color:#64748b;">Belum ada agenda kegiatan terbaru.</p>
                        @endif
                    </div>
                </div>
            @endif
        </section>

        <section id="ppid" class="home-section features-section" aria-labelledby="ppid-title">
            <div class="home-container">
                <div class="section-heading">
                    <div>
                        <span class="home-eyebrow">KETERBUKAAN INFORMASI PUBLIK</span>
                        <h2 id="ppid-title">PPID Pembantu<br>Kecamatan Giritontro.</h2>
                    </div>
                    <p>Akses dokumen informasi publik, daftar informasi berkala, dan halaman resmi PPID Pembantu Kecamatan Giritontro.</p>
                </div>
                <div class="ppid-grid">
                    @forelse($wpFeed['ppid'] ?? [] as $ppidItem)
                        <article class="ppid-card">
                            <div>
                                @if(!empty($ppidItem['date']))
                                    <span class="wp-news-date">{{ $ppidItem['date'] }}</span>
                                @endif
                                <h3>{{ $ppidItem['title'] }}</h3>
                                <p>{{ $ppidItem['excerpt'] ?: 'Dokumen informasi publik Kecamatan Giritontro.' }}</p>
                            </div>
                            <a href="{{ $ppidItem['link'] }}" target="_blank" rel="noopener">Buka dokumen PPID →</a>
                        </article>
                    @empty
                        <article class="ppid-card">
                            <div>
                                <span class="wp-news-date">PORTAL PPID PEMBANTU</span>
                                <h3>Daftar Informasi Publik Kecamatan Giritontro</h3>
                                <p>Informasi berkala, serta-merta, dan setiap saat yang dikelola oleh PPID Pembantu Kecamatan Giritontro.</p>
                            </div>
                            <a href="{{ config('giritontro.ppid_url') }}" target="_blank" rel="noopener">Kunjungi Halaman PPID Pembantu →</a>
                        </article>
                        <article class="ppid-card">
                            <div>
                                <span class="wp-news-date">PERMOHONAN INFORMASI</span>
                                <h3>Sampaikan Permohonan atau Keberatan Informasi</h3>
                                <p>Warga dapat mengajukan permohonan informasi publik atau menyampaikan aduan layanan melalui kanal terpadu Kecamatan Giritontro.</p>
                            </div>
                            <a href="{{ route('public.complaints.create') }}">Ajukan lewat kanal layanan →</a>
                        </article>
                    @endforelse
                </div>
            </div>
        </section>

        @php $overall = $transparency['overall']; @endphp
        <section id="transparansi" class="home-section tp-section" aria-labelledby="transparency-title">
            <div class="home-container">
                <div class="section-heading">
                    <div>
                        <span class="home-eyebrow">TRANSPARANSI 7 WILAYAH</span>
                        <h2 id="transparency-title">Kinerja penanganan,<br>terbuka untuk warga.</h2>
                    </div>
                    <p>Rekapitulasi otomatis penanganan laporan masyarakat pada tujuh desa dan kelurahan di wilayah Kecamatan Giritontro.</p>
                </div>
                <div class="tp-kpis">
                    <div class="tp-kpi">
                        <span class="tp-kpi-label">Laporan diterima</span>
                        <span class="tp-kpi-value">{{ number_format($overall['total'], 0, ',', '.') }}</span>
                        <span class="tp-kpi-note">{{ number_format($overall['in_progress'], 0, ',', '.') }} sedang ditangani</span>
                    </div>
                    <div class="tp-kpi">
                        <span class="tp-kpi-label">Tuntas ditangani</span>
                        <span class="tp-kpi-value">@if($overall['completion_rate'] !== null){{ $overall['completion_rate'] }}<small>%</small>@else<span class="tp-muted">–</span>@endif</span>
                        <span class="tp-kpi-note">{{ number_format($overall['completed'], 0, ',', '.') }} laporan selesai</span>
                    </div>
                    <div class="tp-kpi is-accent">
                        <span class="tp-kpi-label">Selesai tepat waktu</span>
                        <span class="tp-kpi-value">@if($overall['on_time_rate'] !== null){{ $overall['on_time_rate'] }}<small>%</small>@else<span class="tp-muted">–</span>@endif</span>
                        <span class="tp-kpi-note">diselesaikan sebelum tenggat SLA</span>
                    </div>
                </div>
                <div class="tp-body">
                    <div class="tp-table">
                        <div class="tp-row tp-head" aria-hidden="true">
                            <span>Desa / Kelurahan</span>
                            <span class="tp-num">Laporan</span>
                            <span>Tuntas</span>
                            <span class="tp-num">Tepat waktu</span>
                        </div>
                        @forelse($transparency['departments'] as $dept)
                            <div class="tp-row">
                                <span class="tp-dept">{{ $dept['name'] }}</span>
                                <span class="tp-num" data-label="Laporan">{{ number_format($dept['total'], 0, ',', '.') }}</span>
                                <span class="tp-bar" data-label="Tuntas">
                                    <span class="tp-bar-track" role="presentation"><span class="tp-bar-fill" style="width: {{ $dept['completion_rate'] ?? 0 }}%"></span></span>
                                    <span class="tp-bar-value">{{ $dept['completion_rate'] !== null ? $dept['completion_rate'].'%' : '–' }}</span>
                                </span>
                                <span class="tp-num tp-ontime" data-label="Tepat waktu">{{ $dept['on_time_rate'] !== null ? $dept['on_time_rate'].'%' : '–' }}</span>
                            </div>
                        @empty
                            <p class="tp-empty">Belum ada desa/kelurahan aktif.</p>
                        @endforelse
                        @if($overall['total'] === 0)
                            <p class="tp-empty">Belum ada laporan masuk. Statistik akan terisi otomatis begitu warga mulai melapor.</p>
                        @endif
                        <p class="tp-foot">Diperbarui {{ $transparency['generated_at'] }} WIB · "Tuntas" tidak menghitung laporan yang ditolak.</p>
                    </div>
                    <div class="tp-track-card">
                        <span class="home-eyebrow">LACAK TIKET</span>
                        <h3>Cek status surat atau laporan Anda.</h3>
                        <p>Masukkan nomor tiket (<strong>LTR-…</strong>, <strong>RPT-…</strong>, atau <strong>CMP-…</strong>) beserta kode pelacakan rahasia Anda.</p>
                        <form class="tp-form" action="{{ route('public.track.submit') }}" method="POST" role="search">
                            @csrf
                            <label for="landing-ticket" class="visually-hidden">Nomor tiket</label>
                            <input id="landing-ticket" name="tiket" type="text" placeholder="Nomor tiket" autocomplete="off" required>
                            <input name="kode" type="password" placeholder="Kode pelacakan" autocomplete="off" required>
                            <button type="submit">Lacak</button>
                        </form>
                        <span class="tp-privacy">Privasi terjaga: data NIK, isi laporan, dan kontak pemohon tidak ditampilkan di halaman publik.</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="profil" class="home-section home-container" aria-labelledby="profil-title">
            <div class="section-heading">
                <div>
                    <span class="home-eyebrow">PROFIL KANTOR KECAMATAN</span>
                    <h2 id="profil-title">Informasi resmi &amp;<br>wilayah pelayanan.</h2>
                </div>
                <p>Hubungi kantor Kecamatan Giritontro untuk verifikasi berkas fisik, konsultasi layanan surat, maupun koordinasi pemerintahan wilayah.</p>
            </div>
            <div class="profile-grid">
                <div class="profile-card">
                    <span class="home-eyebrow">KANTOR KECAMATAN GIRITONTRO</span>
                    <h3>Identitas &amp; Kontak Resmi</h3>
                    <ul class="profile-list">
                        <li><span>Instansi</span><strong>{{ config('giritontro.regency') }}</strong></li>
                        <li><span>Alamat Kantor</span><strong>{{ config('giritontro.address') }}</strong></li>
                        <li><span>Telepon</span><strong>{{ config('giritontro.phone') }}</strong></li>
                        <li><span>Faksimile</span><strong>{{ config('giritontro.fax') }}</strong></li>
                        <li><span>Email Resmi</span><strong>{{ config('giritontro.email') }}</strong></li>
                        <li><span>Portal Utama</span><strong><a href="{{ config('giritontro.website_url') }}" target="_blank" rel="noopener">{{ config('giritontro.website') }}</a></strong></li>
                        <li><span>Jam Layanan</span><strong>{{ config('giritontro.service_hours') }}</strong></li>
                    </ul>
                </div>
                <div class="profile-card is-navy">
                    <span class="home-eyebrow" style="color:#fbbf24;">CAKUPAN WILAYAH LAYANAN</span>
                    <h3>7 Desa &amp; Kelurahan</h3>
                    <p style="font-size:13px;color:#dbeafe;line-height:1.8;">Seluruh pengajuan surat pengantar dan laporan warga terhubung langsung dengan unit layanan desa dan kelurahan berikut:</p>
                    <div class="desa-chips">
                        @foreach($transparency['departments'] as $dept)
                            <span class="desa-chip">{{ $dept['name'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section id="questions" class="home-section home-container faq-section">
            <div>
                <span class="home-eyebrow">SEBELUM MEMULAI</span>
                <h2>Pertanyaan yang<br>sering diajukan.</h2>
                <p>Panduan ringkas pengajuan format surat pengantar dan penyampaian laporan di Kecamatan Giritontro.</p>
            </div>
            <div class="faq-list">
                <details>
                    <summary>Surat pengantar apa saja yang dapat diajukan secara daring?</summary>
                    <p>Saat ini tersedia pengajuan format Surat Pengantar SKCK, Surat Pengantar Nikah (KUA), dan Surat Pengantar Permohonan Kartu Keluarga (KK). Surat yang disetujui akan diproses TTE Camat Giritontro melalui Srikandi.</p>
                </details>
                <details>
                    <summary>Apakah saya harus membuat akun terlebih dahulu?</summary>
                    <p>Tidak wajib. Warga dapat langsung mengajukan surat, laporan, atau pengaduan tanpa login dan memantau statusnya menggunakan nomor tiket dan kode pelacakan rahasia. Jika memiliki akun, riwayat tersimpan otomatis di dashboard Anda.</p>
                </details>
                <details>
                    <summary>Bagaimana cara mengunduh surat yang sudah selesai?</summary>
                    <p>Buka halaman Lacak Tiket, masukkan nomor tiket (LTR-…) dan kode pelacakan rahasia. Ketika status sudah Selesai (Siap Diunduh), tombol unduh PDF ber-TTE akan muncul secara otomatis.</p>
                </details>
                <details>
                    <summary>Bagaimana perlindungan data NIK dan Nomor KK saya?</summary>
                    <p>Data NIK, Nomor KK, dan kontak pemohon disimpan dalam kondisi terenkripsi di database dan tidak pernah ditampilkan pada halaman pelacakan publik.</p>
                </details>
            </div>
        </section>

        <section class="home-container">
            <div class="closing-banner">
                <div>
                    <span class="home-eyebrow">KECAMATAN GIRITONTRO · KABUPATEN WONOGIRI</span>
                    <h2>Layanan administrasi lebih tertib,<br>aspirasi warga lebih dekat.</h2>
                </div>
                <a href="{{ route('public.letters.create') }}" class="home-button light">Ajukan Surat Sekarang <span aria-hidden="true">↗</span></a>
            </div>
        </section>
    </main>

    <footer class="home-footer home-container">
        <a href="{{ url('/') }}" class="home-brand">
            <img src="{{ asset(config('giritontro.logo_path')) }}" alt="Logo Kabupaten Wonogiri">
            <span>{{ config('giritontro.name') }}</span>
        </a>
        <span>© {{ date('Y') }} {{ config('giritontro.short_name') }} · {{ config('giritontro.address') }}</span>
        <a href="#main">Kembali ke atas ↑</a>
    </footer>
    <script src="{{ asset('js/navigation.js') }}?v={{ filemtime(public_path('js/navigation.js')) }}" defer></script>
</body>
</html>
