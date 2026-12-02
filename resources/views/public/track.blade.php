<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Lacak status pengajuan surat pengantar, laporan, atau keluhan Anda di {{ config('giritontro.name') }}.">
    <meta name="robots" content="noindex">
    <title>Lacak Tiket — {{ config('giritontro.short_name') }}</title>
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
    <header class="tp-simple-header">
        <nav class="home-container" aria-label="Navigasi utama">
            <a href="{{ url('/') }}" class="home-brand">
                <img src="{{ asset(config('giritontro.logo_path')) }}" alt="Logo Kabupaten Wonogiri">
                <span>Kecamatan Giritontro<span class="brand-dot">.</span></span>
            </a>
            <a href="{{ url('/') }}#transparansi" class="tp-back">← Kembali ke beranda</a>
        </nav>
    </header>
    <main id="main" class="home-container tp-track-page">
        <span class="home-eyebrow">LACAK TIKET LAYANAN</span>
        <h1>Pantau status permohonan &amp; laporan Anda.</h1>
        <p>Masukkan nomor tiket dan kode pelacakan rahasia yang diberikan setelah pengiriman (<strong>LTR-…</strong> untuk surat, <strong>RPT-…</strong> untuk laporan, atau <strong>CMP-…</strong> untuk pengaduan).</p>

        <form class="tp-form" action="{{ route('public.track.submit') }}" method="POST" role="search">
            @csrf
            <label for="track-ticket" class="visually-hidden">Nomor tiket</label>
            <input id="track-ticket" name="tiket" type="text" value="{{ $ticketNo }}" placeholder="Nomor tiket" autocomplete="off" required>
            <input name="kode" type="text" value="{{ $trackingCode }}" placeholder="Kode pelacakan" autocomplete="off" required>
            <button type="submit">Lacak</button>
        </form>

        @if($error)
            <div class="tp-alert" role="alert">{{ $error }}</div>
        @endif

        @if($ticket && session('submission_success'))
            <div class="tp-alert is-success" role="status">
                <strong>Pengiriman berhasil.</strong>
                Simpan nomor tiket (<strong>{{ $ticketNo }}</strong>) dan kode pelacakan rahasia Anda (<strong>{{ $trackingCode }}</strong>). Kode ini tidak ditampilkan kembali setelah halaman ditutup.
            </div>
        @endif

        @if($ticket)
            @php
                $isRejected = in_array($ticket['status'], ['rejected', 'ditolak'], true);
                $steps = $ticket['steps'] ?? ['Diterima', 'Diverifikasi', 'Ditangani', 'Selesai'];
                $totalSteps = count($steps);
                $chipClass = match (true) {
                    $isRejected => 'is-rejected',
                    $ticket['step'] === $totalSteps => 'is-done',
                    default => 'is-progress',
                };
                $slaLabels = [
                    'on_time' => ['Selesai tepat waktu', 'is-done'],
                    'late' => ['Selesai melewati tenggat', 'is-progress'],
                    'within' => ['Dalam tenggat', ''],
                    'overdue' => ['Melewati tenggat', 'is-overdue'],
                ];
            @endphp
            <section class="tp-result" aria-labelledby="ticket-heading" aria-live="polite">
                <div class="tp-result-head">
                    <div>
                        <span class="home-eyebrow">{{ strtoupper($ticket['type']) }}</span>
                        <h2 id="ticket-heading" class="tp-ticket-no">{{ $ticket['ticket_no'] }}</h2>
                    </div>
                    <span class="tp-chip {{ $chipClass }}">{{ $ticket['status_label'] }}</span>
                </div>

                @if($isRejected)
                    <p class="tp-note">
                        Permohonan/tiket ini ditolak.
                        @if(!empty($ticket['rejection_reason']))
                            <strong>Alasan:</strong> {{ $ticket['rejection_reason'] }}
                        @else
                            Hubungi desa/kelurahan tujuan atau kantor Kecamatan Giritontro untuk informasi lebih lanjut.
                        @endif
                    </p>
                @else
                    <ol class="tp-steps" aria-label="Tahapan penanganan">
                        @foreach($steps as $index => $label)
                            @php $number = $index + 1; @endphp
                            <li class="{{ $number < $ticket['step'] || $ticket['step'] === $totalSteps ? 'done' : ($number === $ticket['step'] ? 'current' : '') }}" @if($number === $ticket['step']) aria-current="step" @endif>{{ $label }}</li>
                        @endforeach
                    </ol>
                @endif

                <dl class="tp-meta">
                    <div><dt>Desa/Kelurahan</dt><dd>{{ $ticket['department'] }}</dd></div>
                    <div><dt>{{ ($ticket['kind'] ?? 'report') === 'letter' ? 'Jenis Surat' : 'Kategori' }}</dt><dd>{{ $ticket['category'] }}</dd></div>
                    <div><dt>Diterima</dt><dd>{{ $ticket['created_at'] }} WIB</dd></div>
                    <div><dt>Pembaruan terakhir</dt><dd>{{ $ticket['updated_at'] }} WIB</dd></div>
                    @if(!empty($ticket['sla_state']))
                        <div>
                            <dt>Tenggat SLA</dt>
                            <dd>{{ $ticket['sla_due_at'] }} WIB <span class="tp-chip {{ $slaLabels[$ticket['sla_state']][1] }}">{{ $slaLabels[$ticket['sla_state']][0] }}</span></dd>
                        </div>
                    @endif
                </dl>

                @if(!empty($ticket['can_download_signed']))
                    <div class="tp-download-box">
                        <div>
                            <strong style="display:block;font-size:13px;color:#0f2e5a;">Surat Pengantar Ber-TTE Siap Diunduh</strong>
                            <span style="font-size:11px;color:#475569;">Dokumen PDF telah ditandatangani secara elektronik melalui Srikandi.</span>
                        </div>
                        <a class="tp-download-btn" href="{{ route('public.letters.download', $ticket['ticket_no']) }}">
                            Unduh PDF Surat ↗
                        </a>
                    </div>
                @endif

                <p class="tp-note">
                    Demi privasi, halaman publik ini hanya menampilkan status dan tahapan.
                    Data NIK, isi laporan, dan kontak pemohon terlindungi. Simpan kode pelacakan Anda dan jangan bagikan kepada orang lain.
                </p>
            </section>
        @endif
    </main>
    <footer class="home-footer home-container">
        <a href="{{ url('/') }}" class="home-brand">
            <img src="{{ asset(config('giritontro.logo_path')) }}" alt="Logo Kabupaten Wonogiri">
            <span>{{ config('giritontro.name') }}</span>
        </a>
        <span>© {{ date('Y') }} {{ config('giritontro.short_name') }}</span>
        <a href="#main">Kembali ke atas ↑</a>
    </footer>
</body>
</html>
