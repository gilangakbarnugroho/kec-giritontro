<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="description" content="Ajukan Surat Pengantar SKCK, Nikah, dan Kartu Keluarga secara daring di <?php echo e(config('giritontro.name')); ?>.">
    <title>Ajukan Surat Pengantar — <?php echo e(config('giritontro.short_name')); ?></title>
    <link rel="icon" type="image/jpeg" href="<?php echo e(asset(config('giritontro.logo_path'))); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; color: #1e293b; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .wrap { max-width: 900px; margin: 36px auto; padding: 0 16px; }
        .panel { background: #fff; border: 1px solid #dbe3ef; border-top: 4px solid #c9932c; border-radius: 16px; padding: 28px; box-shadow: 0 12px 35px rgba(15, 46, 90, 0.06); }
        .form-label { font-weight: 600; font-size: 0.9rem; }
        .required:after { content: ' *'; color: #b91c1c; }
        .text-primary { color: #0f2e5a !important; }
        .btn-primary { background: #0f2e5a; border-color: #0f2e5a; }
        .btn-primary:hover { background: #1e3a8a; border-color: #1e3a8a; }
        .letter-type-card { border-color: #dbe3ef !important; transition: all 0.15s ease; }
        .letter-type-card.is-selected { border-color: #0f2e5a !important; background: #eff6ff; box-shadow: 0 0 0 2px rgba(201, 147, 44, 0.35); }
        .badge-giri { background: #eff6ff; color: #0f2e5a; border: 1px solid #bfdbfe; }
    </style>
</head>
<body>
<main class="wrap">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="<?php echo e(route('landing')); ?>" class="text-decoration-none fw-semibold" style="color:#0f2e5a;">← Beranda <?php echo e(config('giritontro.short_name')); ?></a>
        <a href="<?php echo e(route('public.track')); ?>" class="text-decoration-none small fw-semibold" style="color:#b45309;">Lacak Status Surat →</a>
    </div>

    <div class="panel">
        <div class="d-flex align-items-center gap-3 mb-4">
            <img src="<?php echo e(asset(config('giritontro.logo_path'))); ?>" alt="Logo Kabupaten Wonogiri" style="width:48px;height:auto;">
            <div>
                <span class="badge badge-giri mb-1">LAYANAN SURAT PENGANTAR DARING</span>
                <h1 class="h4 fw-bold mb-1">Pengajuan Format Surat — <?php echo e(config('giritontro.short_name')); ?></h1>
                <p class="text-muted small mb-0">Ajukan Surat Pengantar SKCK, Nikah, atau Kartu Keluarga tanpa harus login. Simpan nomor tiket dan kode rahasia setelah pengiriman.</p>
            </div>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <strong>Periksa kembali isian formulir:</strong>
                <ul class="mb-0 mt-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('public.letters.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php echo $__env->make('letters.partials.form-fields', ['prefillUser' => auth()->user()], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button class="btn btn-primary px-4 fw-semibold" type="submit">Kirim Pengajuan Surat</button>
                <a class="btn btn-outline-secondary" href="<?php echo e(route('public.track')); ?>">Lacak Tiket</a>
            </div>
        </form>
    </div>

    <p class="small text-muted text-center mt-3 mb-0">
        <?php echo e(config('giritontro.name')); ?> · <?php echo e(config('giritontro.address')); ?> · Telp. <?php echo e(config('giritontro.phone')); ?>

    </p>
</main>
</body>
</html>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/public/letters/create.blade.php ENDPATH**/ ?>