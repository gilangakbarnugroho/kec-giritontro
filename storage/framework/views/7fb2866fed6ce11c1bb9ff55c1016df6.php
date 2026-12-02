<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="description" content="<?php echo e($type === 'report' ? 'Kirim laporan infrastruktur atau pelayanan publik' : 'Kirim pengaduan atau aspirasi'); ?> di <?php echo e(config('giritontro.name')); ?>.">
    <title><?php echo e($type === 'report' ? 'Kirim Laporan' : 'Kirim Pengaduan'); ?> — <?php echo e(config('giritontro.short_name')); ?></title>
    <link rel="icon" type="image/jpeg" href="<?php echo e(asset(config('giritontro.logo_path'))); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f4f7fb;color:#1e293b;font-family:'Plus Jakarta Sans',system-ui,-apple-system,Segoe UI,sans-serif}
        .wrap{max-width:860px;margin:36px auto;padding:0 16px}
        .panel{background:#fff;border:1px solid #dbe3ef;border-top:4px solid #c9932c;border-radius:16px;padding:28px;box-shadow:0 12px 35px rgba(15,46,90,0.06)}
        .form-label{font-weight:600;font-size:.9rem}
        .muted{color:#64748b}
        .required:after{content:' *';color:#b91c1c}
        .btn-primary{background:#0f2e5a;border-color:#0f2e5a}
        .btn-primary:hover{background:#1e3a8a;border-color:#1e3a8a}
        .badge-giri{background:#eff6ff;color:#0f2e5a;border:1px solid #bfdbfe}
    </style>
</head>
<body>
<main class="wrap">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="<?php echo e(route('landing')); ?>" class="text-decoration-none fw-semibold" style="color:#0f2e5a;">← Beranda <?php echo e(config('giritontro.short_name')); ?></a>
        <a href="<?php echo e(route('public.letters.create')); ?>" class="text-decoration-none small fw-semibold" style="color:#b45309;">Ajukan Surat Pengantar →</a>
    </div>
    <div class="panel">
        <div class="d-flex align-items-center gap-3 mb-4">
            <img src="<?php echo e(asset(config('giritontro.logo_path'))); ?>" alt="Logo Kabupaten Wonogiri" style="width:48px;height:auto;">
            <div>
                <span class="badge badge-giri mb-1">LAYANAN PUBLIK KECAMATAN GIRITONTRO</span>
                <h1 class="h4 fw-bold mb-1"><?php echo e($type === 'report' ? 'Kirim Laporan Masyarakat' : 'Kirim Pengaduan &amp; Aspirasi'); ?></h1>
                <p class="muted small mb-0">Tidak perlu membuat akun. Isi data dengan benar. Setelah terkirim, simpan nomor tiket dan kode pelacakan yang diberikan.</p>
            </div>
        </div>
        <?php if($errors->any()): ?>
            <div class="alert alert-danger"><strong>Periksa kembali isian:</strong><ul class="mb-0 mt-1"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data" action="<?php echo e($type === 'report' ? route('public.reports.store') : route('public.complaints.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label required">Nama lengkap pelapor</label><input class="form-control" name="reporter_name" value="<?php echo e(old('reporter_name')); ?>" maxlength="150" required></div>
                <div class="col-md-6"><label class="form-label required">Nomor HP/WhatsApp</label><input class="form-control" name="reporter_phone" value="<?php echo e(old('reporter_phone')); ?>" maxlength="30" required></div>
                <div class="col-12"><label class="form-label">Email (opsional)</label><input type="email" class="form-control" name="reporter_email" value="<?php echo e(old('reporter_email')); ?>" maxlength="190"></div>
                <div class="col-12"><hr class="my-1"><h2 class="h6 fw-bold" style="color:#0f2e5a;"><?php echo e($type === 'report' ? 'Informasi laporan' : 'Informasi pengaduan'); ?></h2></div>
                <div class="col-12"><label class="form-label required">Judul</label><input class="form-control" name="title" value="<?php echo e(old('title')); ?>" maxlength="255" required></div>
                <div class="col-md-6"><label class="form-label required">Desa/Kelurahan tujuan</label><select class="form-select" name="department_id" required><option value="">Pilih wilayah tujuan</option><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($department->id); ?>" <?php if(old('department_id') == $department->id): echo 'selected'; endif; ?>><?php echo e($department->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="col-md-6"><label class="form-label required">Kategori</label><select class="form-select" name="category" required><option value="">Pilih kategori</option><?php $__currentLoopData = ($type === 'report' ? ['Infrastruktur/Jalan','Drainase dan Lingkungan','Penerangan Jalan','Fasilitas Umum','Lainnya'] : ['Pelayanan Administrasi','Pelayanan Publik','Bantuan Sosial','Aspirasi dan Saran','Lainnya']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($category); ?>" <?php if(old('category') === $category): echo 'selected'; endif; ?>><?php echo e($category); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="col-12"><label class="form-label">Lokasi kejadian (opsional)</label><input class="form-control" name="location" value="<?php echo e(old('location')); ?>" maxlength="255" placeholder="Dusun, RT/RW, patokan lokasi"></div>
                <div class="col-12"><label class="form-label required">Uraian / kronologi</label><textarea class="form-control" name="description" rows="5" minlength="20" maxlength="10000" required><?php echo e(old('description')); ?></textarea><div class="form-text">Minimal 20 karakter. Jelaskan waktu kejadian dan kondisi yang dialami.</div></div>
                <div class="col-12"><label class="form-label">Lampiran bukti (opsional, maksimal 5 file)</label><input class="form-control" type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx"><div class="form-text">Maksimal 5 MB per file. Hindari mengunggah dokumen yang memuat data pribadi sensitif.</div></div>
                <div class="d-none" aria-hidden="true"><label>Website</label><input name="website" tabindex="-1" autocomplete="off"></div>
                <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="consent" required><label class="form-check-label" for="consent">Saya menyatakan informasi yang disampaikan benar dan bersedia dihubungi untuk klarifikasi.</label></div></div>
                <div class="col-12 d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary px-4 fw-semibold" type="submit">Kirim <?php echo e($type === 'report' ? 'Laporan' : 'Pengaduan'); ?></button><a class="btn btn-outline-secondary" href="<?php echo e(route('public.track')); ?>">Lacak tiket</a></div>
            </div>
        </form>
    </div>
    <p class="small muted text-center mt-3"><?php echo e(config('giritontro.name')); ?> · <?php echo e(config('giritontro.address')); ?></p>
</main>
</body>
</html>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/public/submit.blade.php ENDPATH**/ ?>