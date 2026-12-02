<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?php echo e($title); ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; line-height: 1.55; color: #1e293b; font-size: 12px; }
        .header { background: #f8fafc; border-left: 4px solid #0f2e5a; border-bottom: 2px solid #c9932c; padding: 18px 20px; margin-bottom: 20px; }
        .header .org { font-size: 10px; font-weight: bold; letter-spacing: 1px; color: #0f2e5a; text-transform: uppercase; margin-bottom: 4px; }
        .header h1 { font-size: 20px; margin: 0 0 4px; color: #0f2e5a; }
        .header p { margin: 0; color: #64748b; font-size: 11px; }
        .section { margin: 18px 0; }
        .section h2 { font-size: 14px; color: #0f2e5a; border-bottom: 1px solid #cbd5e1; padding-bottom: 6px; margin-bottom: 10px; }
        .field { padding: 4px 0; }
        .label { font-weight: bold; color: #334155; display: inline-block; min-width: 150px; }
        .value { color: #1e293b; }
        .file-item { background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 12px; margin: 5px 0; border-radius: 4px; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; background: #eff6ff; color: #1e3a8a; }
    </style>
</head>
<body>
    <div class="header">
        <div class="org"><?php echo e(config('giritontro.regency')); ?> · <?php echo e(config('giritontro.short_name')); ?></div>
        <h1><?php echo e($title); ?></h1>
        <p>Dicetak pada: <?php echo e(now()->translatedFormat('d M Y, H:i')); ?> WIB</p>
    </div>

    <div class="section">
        <h2>Informasi Laporan</h2>
        <div class="field"><span class="label">Nomor Tiket:</span> <span class="value"><?php echo e($report->ticket_no); ?></span></div>
        <div class="field"><span class="label">Judul:</span> <span class="value"><?php echo e($report->title); ?></span></div>
        <div class="field"><span class="label">Kategori:</span> <span class="value"><?php echo e($report->category); ?></span></div>
        <div class="field"><span class="label">Status:</span> <span class="badge"><?php echo e(\App\Models\Report::statusLabel($report->status)); ?></span></div>
        <div class="field"><span class="label">Prioritas:</span> <span class="badge"><?php echo e(\App\Models\Report::priorityLabel($report->priority)); ?></span></div>
        <div class="field"><span class="label">Desa/Kelurahan:</span> <span class="value"><?php echo e($report->department->name ?? '-'); ?></span></div>
        <div class="field"><span class="label">Petugas Ditugaskan:</span> <span class="value"><?php echo e($report->assignedUser->name ?? 'Belum ditugaskan'); ?></span></div>
        <div class="field"><span class="label">Lokasi:</span> <span class="value"><?php echo e($report->location ?? '-'); ?></span></div>
        <div class="field"><span class="label">Uraian:</span><div class="value" style="margin-top:4px;"><?php echo e($report->description); ?></div></div>
    </div>

    <div class="section">
        <h2>Informasi Pelapor & Waktu</h2>
        <div class="field"><span class="label">Pelapor:</span> <span class="value"><?php echo e($report->user ? $report->user->name . ' (' . $report->user->email . ')' : ($report->reporter_name ?: 'Pelapor Publik')); ?></span></div>
        <div class="field"><span class="label">Tanggal Masuk:</span> <span class="value"><?php echo e($report->created_at->translatedFormat('d M Y, H:i')); ?> WIB</span></div>
        <div class="field"><span class="label">Pembaruan Terakhir:</span> <span class="value"><?php echo e($report->updated_at->translatedFormat('d M Y, H:i')); ?> WIB</span></div>
    </div>

    <?php if($report->attachments && count($report->attachments) > 0): ?>
    <div class="section">
        <h2>Lampiran (<?php echo e(count($report->attachments)); ?> berkas)</h2>
        <?php $__currentLoopData = $report->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="file-item"><strong><?php echo e(basename($file)); ?></strong></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    <?php if($report->resolution_notes || $report->completion_notes || $report->final_notes): ?>
    <div class="section">
        <h2>Catatan Penyelesaian</h2>
        <div class="value"><?php echo e($report->final_notes ?: ($report->completion_notes ?: $report->resolution_notes)); ?></div>
    </div>
    <?php endif; ?>

    <div class="section">
        <h2>Informasi SLA</h2>
        <div class="field"><span class="label">Tenggat SLA:</span> <span class="value"><?php echo e($report->sla_due_at ? $report->sla_due_at->translatedFormat('d M Y, H:i') . ' WIB' : '-'); ?></span></div>
        <div class="field"><span class="label">Eskalasi:</span> <span class="value"><?php echo e($report->is_escalated ? 'Ya' : 'Tidak'); ?></span></div>
        <div class="field"><span class="label">Jumlah Disposisi Ulang:</span> <span class="value"><?php echo e($report->reassign_count); ?></span></div>
    </div>
</body>
</html>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/admin/reports/pdf.blade.php ENDPATH**/ ?>