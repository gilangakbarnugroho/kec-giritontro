<?php $__env->startSection('title', 'Ringkasan Departemen'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $statusLabels = \App\Models\Report::STATUS_LABELS;
    $priorityLabels = \App\Models\Report::PRIORITY_LABELS;
?>
<div class="dh-workspace">
<?php echo $__env->make('administration.head.heading', ['heading' => 'Selamat datang, '.auth()->user()->name.'.', 'description' => 'Lihat perkembangan layanan dan tentukan langkah tim hari ini.'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<section class="dh-welcome">
    <div><span class="dh-eyebrow">LAYANAN PUBLIK, LEBIH TERARAH</span><h2>Tim yang terhubung.<br>Pelayanan yang lebih baik.</h2><p>Pantau progres, atur penugasan, dan bantu setiap laporan<br class="d-none d-lg-block"> mendapatkan tindak lanjut yang tepat.</p><a class="dh-button dh-button-white" href="<?php echo e(route('administration.reports')); ?>">Kelola laporan <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
    <div class="dh-welcome-mark" aria-hidden="true"><div class="dh-orbit"><i class="fas fa-building-columns"></i></div><span>GIRITONTRO / <?php echo e(now()->format('Y')); ?></span></div>
</section>
<div class="dh-metrics">
<?php $__currentLoopData = [['total','Total laporan','fa-file-lines','Seluruh laporan departemen',[]],['assign','Siap ditugaskan','fa-user-plus','Tentukan staf penanggung jawab',['status'=>'verified']],['active','Sedang ditangani','fa-arrows-spin','Penugasan dan tindak lanjut',[]],['done','Sudah selesai','fa-circle-check','Laporan selesai dan ditutup',[]]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key,$label,$icon,$hint,$params]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="dh-metric"><div class="dh-metric-top"><span><?php echo e($label); ?></span><i class="fas <?php echo e($icon); ?>" aria-hidden="true"></i></div><strong><?php echo e(number_format($metrics[$key])); ?></strong><small><?php echo e($hint); ?></small></div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="dh-columns">
<section class="dh-panel"><div class="dh-panel-heading"><div><h2>Laporan terbaru</h2><p>Perkembangan terbaru dari masyarakat.</p></div><a href="<?php echo e(route('administration.reports')); ?>">Lihat semua <i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
<?php $__empty_1 = true; $__currentLoopData = $recentReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<a class="dh-report-row" href="<?php echo e(route('administration.reports', ['q' => $report->ticket_no])); ?>"><span class="dh-file-icon"><i class="far fa-file-lines" aria-hidden="true"></i></span><div class="dh-row-main"><small><?php echo e($report->ticket_no); ?> · <?php echo e($report->created_at->translatedFormat('d M Y')); ?></small><h3><?php echo e($report->title); ?></h3><span><?php echo e($report->assignedUser?->name ?? 'Belum ada penanggung jawab'); ?></span></div><span class="dh-status dh-status-<?php echo e($report->status); ?>"><?php echo e($statusLabels[$report->status] ?? $report->status); ?></span></a>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<div class="dh-empty"><i class="far fa-folder-open" aria-hidden="true"></i><h3>Belum ada laporan</h3><p>Laporan untuk departemen Anda akan tampil di sini.</p></div>
<?php endif; ?>
</section>
<div class="dh-side-panels"><section class="dh-panel dh-attention"><span class="dh-eyebrow">PERLU PERHATIAN</span><h2><?php echo e($metrics['overdue']); ?> laporan melewati SLA</h2><p>Tinjau kendala tim agar layanan kembali berjalan tepat waktu.</p><a href="<?php echo e(route('administration.reports', ['overdue' => 1])); ?>">Tinjau batas waktu <i class="fas fa-arrow-right" aria-hidden="true"></i></a></section>
<section class="dh-panel"><div class="dh-panel-heading"><div><h2>Aktivitas tim</h2><p>Beban laporan staf aktif.</p></div><a href="<?php echo e(route('administration.staff')); ?>" aria-label="Lihat seluruh tim"><i class="fas fa-arrow-right" aria-hidden="true"></i></a></div>
<?php $__empty_1 = true; $__currentLoopData = $team; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<div class="dh-team-row"><span class="dh-avatar"><?php echo e(Str::upper(Str::substr($member->name, 0, 1))); ?></span><div class="dh-row-main"><strong><?php echo e($member->name); ?></strong><small>Staf lapangan</small></div><span class="dh-task-count"><?php echo e($member->active_reports_count); ?> tugas</span></div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<div class="dh-empty"><p>Belum ada staf aktif di departemen ini.</p></div>
<?php endif; ?>
</section></div></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/administration/head/dashboard.blade.php ENDPATH**/ ?>