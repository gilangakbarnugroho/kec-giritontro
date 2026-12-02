<?php $__env->startSection('title', auth()->user()->isDepartmentHead() ? 'Department Head Dashboard' : 'Staff Dashboard'); ?>
<?php $__env->startPush('styles'); ?>
<style>
    .dh-workspace a,
    .dh-workspace a:hover,
    .dh-workspace a:focus,
    .dh-workspace a:active,
    .dh-workspace a *,
    .dh-panel a,
    .dh-panel a *,
    .dh-report-row,
    .dh-report-row:hover,
    .dh-report-row *,
    .dh-panel-heading a,
    .dh-status,
    .dh-welcome a,
    .dh-button {
        text-decoration: none !important;
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<style>
    .dh-workspace a, .dh-workspace a *, .dh-report-row, .dh-report-row *, .dh-panel-heading a, .dh-status {
        text-decoration: none !important;
    }
</style>
<?php
    $statusLabels = \App\Models\Report::STATUS_LABELS;
?>
<div class="dh-workspace">
<?php echo $__env->make('administration.head.heading', ['heading' => 'Selamat datang, '.auth()->user()->name.'.', 'description' => 'Lihat perkembangan layanan dan tindak lanjuti tugas Anda hari ini.'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<section class="dh-welcome">
    <div>
        <span class="dh-eyebrow">WORKSPACE STAFF</span>
        <h2>Layanan terpadu.<br>Kinerja yang lebih baik.</h2>
        <p>Pantau laporan yang ditugaskan kepada Anda, selesaikan keluhan,<br class="d-none d-lg-block"> dan berikan pelayanan terbaik untuk masyarakat.</p>
        <a class="dh-button dh-button-white text-decoration-none" style="text-decoration: none !important;" href="<?php echo e(route('administration.reports')); ?>">Lihat tugas saya <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
    </div>
    <div class="dh-welcome-mark" aria-hidden="true"><div class="dh-orbit"><i class="fas fa-user-check"></i></div><span>GIRITONTRO / <?php echo e(now()->format('Y')); ?></span></div>
</section>

<div class="dh-metrics">
<?php $__currentLoopData = [
    ['total_reports','Total penugasan','fa-file-lines','Seluruh laporan untuk Anda'],
    ['pending_action','Perlu tindakan','fa-bell','Laporan yang butuh respons Anda'],
    ['in_progress_reports','Sedang ditangani','fa-arrows-spin','Laporan dalam pengerjaan'],
    ['resolved_reports','Sudah selesai','fa-circle-check','Laporan yang telah Anda tutup']
]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $icon, $hint]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="dh-metric">
    <div class="dh-metric-top"><span><?php echo e($label); ?></span><i class="fas <?php echo e($icon); ?>" aria-hidden="true"></i></div>
    <strong><?php echo e(number_format($stats[$key] ?? 0)); ?></strong>
    <small><?php echo e($hint); ?></small>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="dh-columns">
    <section class="dh-panel">
        <div class="dh-panel-heading">
            <div>
                <h2>Laporan terbaru</h2>
                <p>Perkembangan terbaru dari laporan yang masuk ke departemen Anda.</p>
            </div>
            <a href="<?php echo e(route('administration.reports')); ?>" class="text-decoration-none" style="text-decoration: none !important;">Lihat semua <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </div>
        
        <?php $__empty_1 = true; $__currentLoopData = $departmentReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a class="dh-report-row text-decoration-none" style="text-decoration: none !important;" href="<?php echo e(route('administration.reports', ['q' => $report->ticket_no])); ?>">
            <span class="dh-file-icon"><i class="far fa-file-lines" aria-hidden="true"></i></span>
            <div class="dh-row-main">
                <small><?php echo e($report->ticket_no); ?> · <?php echo e($report->created_at->translatedFormat('d M Y')); ?></small>
                <h3><?php echo e($report->title); ?></h3>
                <span><?php echo e($report->assignedUser?->name ?? 'Belum ada penanggung jawab'); ?></span>
            </div>
            <span class="dh-status dh-status-<?php echo e($report->status); ?>" style="text-decoration: none !important;"><?php echo e($statusLabels[$report->status] ?? $report->status); ?></span>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="dh-empty">
            <i class="far fa-folder-open" aria-hidden="true"></i>
            <h3>Belum ada laporan</h3>
            <p>Laporan yang ditugaskan kepada Anda akan tampil di sini.</p>
        </div>
        <?php endif; ?>
    </section>

    <div class="dh-side-panels">
        <section class="dh-panel dh-attention">
            <span class="dh-eyebrow">STATISTIK KELUHAN</span>
            <h2><?php echo e($stats['pending_complaints'] ?? 0); ?> keluhan baru</h2>
            <p>Tinjau dan tindak lanjuti keluhan masyarakat yang masuk ke departemen Anda.</p>
            <a href="<?php echo e(route('administration.complaints')); ?>">Lihat keluhan <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
        </section>

        <section class="dh-panel">
            <div class="dh-panel-heading">
                <div>
                    <h2>Rekan Tim</h2>
                    <p>Staf aktif di <?php echo e($department->name ?? 'Departemen'); ?>.</p>
                </div>
                <a href="<?php echo e(route('administration.staff')); ?>" aria-label="Lihat seluruh tim"><i class="fas fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <?php $__empty_1 = true; $__currentLoopData = $departmentStaff->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="dh-team-row">
                <span class="dh-avatar"><?php echo e(Str::upper(Str::substr($member->name, 0, 1))); ?></span>
                <div class="dh-row-main">
                    <strong><?php echo e($member->name); ?></strong>
                    <small><?php echo e($member->isDepartmentHead() ? 'Kepala Departemen' : 'Staf'); ?></small>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="dh-empty"><p>Belum ada staf aktif di departemen ini.</p></div>
            <?php endif; ?>
        </section>
    </div>
</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/administration/modern-dashboard.blade.php ENDPATH**/ ?>