@php
    $adminSection = request()->route()->getName();
    $adminPages = [
        'admin.dashboard' => ['Ringkasan layanan', 'Pantau aktivitas laporan, pengaduan, dan pengajuan surat di Kecamatan Giritontro.'],
        'admin.reports' => ['Laporan masyarakat', 'Tinjau laporan masuk dan tentukan tindak lanjut ke desa/kelurahan terkait.'],
        'admin.complaints' => ['Keluhan & aspirasi', 'Kelola masukan warga untuk peningkatan pelayanan Kecamatan Giritontro.'],
        'admin.letters' => ['Pengajuan surat pengantar', 'Verifikasi, setujui, unduh draf Srikandi, dan unggah PDF ber-TTE untuk SKCK, Nikah, dan KK.'],
        'admin.users' => ['Manajemen pengguna & perangkat', 'Tambah, ubah peran, penempatan desa/kelurahan, dan status aktif akun.'],
        'admin.departments' => ['Wilayah desa & kelurahan', 'Kelola tujuh desa/kelurahan, penanggung jawab, dan informasi unit layanan.'],
        'admin.monitoring' => ['Monitoring & SLA', 'Tinjau batas waktu penanganan dan perkembangan setiap desa/kelurahan.'],
    ];
    [$adminTitle, $adminDescription] = $adminPages[$adminSection] ?? ['Panel Admin', 'Kelola layanan terpadu Kecamatan Giritontro.'];
@endphp
<div class="admin-page-heading">
    <div><span class="admin-eyebrow">RUANG KERJA KECAMATAN GIRITONTRO</span><h1>{{ $adminTitle }}</h1><p>{{ $adminDescription }}</p></div>
    @if($adminSection === 'admin.departments')
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDepartmentModal"><i class="fas fa-plus me-2" aria-hidden="true"></i>Tambah desa/kelurahan</button>
    @elseif($adminSection === 'admin.users')
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal"><i class="fas fa-user-plus me-2" aria-hidden="true"></i>Tambah akun</button>
    @else
        <span class="admin-date"><i class="far fa-calendar me-2" aria-hidden="true"></i>{{ now()->translatedFormat('d F Y') }}</span>
    @endif
</div>
@if(in_array($adminSection, ['admin.reports', 'admin.complaints', 'admin.users', 'admin.departments']))
<form method="GET" action="{{ route($adminSection) }}" class="admin-search-bar" role="search">
    <div><label for="admin-search">{{ $adminSection === 'admin.users' ? 'Cari nama atau email' : ($adminSection === 'admin.departments' ? 'Cari nama atau kode desa/kelurahan' : 'Cari judul atau nomor tiket') }}</label><div class="admin-search-input"><i class="fas fa-search" aria-hidden="true"></i><input class="form-control" type="search" id="admin-search" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci…" maxlength="100"></div></div>
    <button type="submit" class="btn btn-primary">Cari data</button>
    @if(request()->filled('q'))<a class="btn btn-outline-secondary" href="{{ route($adminSection) }}">Reset</a>@endif
</form>
@endif
