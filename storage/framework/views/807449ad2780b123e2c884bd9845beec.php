<?php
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
?>
<div class="admin-page-heading">
    <div><span class="admin-eyebrow">RUANG KERJA KECAMATAN GIRITONTRO</span><h1><?php echo e($adminTitle); ?></h1><p><?php echo e($adminDescription); ?></p></div>
    <?php if($adminSection === 'admin.departments'): ?>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createDepartmentModal"><i class="fas fa-plus me-2" aria-hidden="true"></i>Tambah desa/kelurahan</button>
    <?php elseif($adminSection === 'admin.users'): ?>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal"><i class="fas fa-user-plus me-2" aria-hidden="true"></i>Tambah akun</button>
    <?php else: ?>
        <span class="admin-date"><i class="far fa-calendar me-2" aria-hidden="true"></i><?php echo e(now()->translatedFormat('d F Y')); ?></span>
    <?php endif; ?>
</div>
<?php if(in_array($adminSection, ['admin.reports', 'admin.complaints', 'admin.users', 'admin.departments'])): ?>
<form method="GET" action="<?php echo e(route($adminSection)); ?>" class="admin-search-bar" role="search">
    <div><label for="admin-search"><?php echo e($adminSection === 'admin.users' ? 'Cari nama atau email' : ($adminSection === 'admin.departments' ? 'Cari nama atau kode desa/kelurahan' : 'Cari judul atau nomor tiket')); ?></label><div class="admin-search-input"><i class="fas fa-search" aria-hidden="true"></i><input class="form-control" type="search" id="admin-search" name="q" value="<?php echo e(request('q')); ?>" placeholder="Ketik kata kunci…" maxlength="100"></div></div>
    <button type="submit" class="btn btn-primary">Cari data</button>
    <?php if(request()->filled('q')): ?><a class="btn btn-outline-secondary" href="<?php echo e(route($adminSection)); ?>">Reset</a><?php endif; ?>
</form>
<?php endif; ?>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/admin/heading.blade.php ENDPATH**/ ?>