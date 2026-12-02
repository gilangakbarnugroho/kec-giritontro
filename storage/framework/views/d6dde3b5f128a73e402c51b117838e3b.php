<?php $__env->startSection('title', 'Tim Departemen'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $total = $staff->total();
?>
<div class="dh-workspace">
<?php echo $__env->make('administration.head.heading', ['heading' => 'Tim Departemen', 'description' => 'Kenali anggota tim dan pantau rekan kerja Anda.'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="dh-team-summary">
    <span><strong><?php echo e($total); ?></strong> anggota tim</span>
</div>

<section class="dh-panel">
    <div class="dh-team-grid mt-3">
        <?php $__empty_1 = true; $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <article class="dh-member">
            <div class="d-flex justify-content-between align-items-start">
                <span class="dh-avatar dh-avatar-large"><?php echo e(Str::upper(Str::substr($member->name, 0, 1))); ?></span>
                <span class="dh-status dh-status-resolved">Aktif</span>
            </div>
            <h2><?php echo e($member->name); ?></h2>
            <p><?php echo e($member->isDepartmentHead() ? 'Kepala Departemen' : 'Staf'); ?></p>
            <a class="dh-member-email" href="mailto:<?php echo e($member->email); ?>"><?php echo e($member->email); ?></a>
            <div class="dh-member-stats">
                <div>
                    <strong>-</strong>
                    <small>Tugas</small>
                </div>
            </div>
            <button class="dh-button dh-button-outline w-100" data-bs-toggle="modal" data-bs-target="#member<?php echo e($member->id); ?>">Lihat profil <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
        </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="dh-empty">
            <i class="fas fa-users" aria-hidden="true"></i>
            <h3>Anggota tim tidak ditemukan</h3>
            <p>Belum ada staf yang terdaftar.</p>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="dh-pagination mt-4">
        <?php echo e($staff->links('pagination::bootstrap-5')); ?>

    </div>
</section>

</div>

<?php $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php $__env->startPush('modals'); ?>
<div class="modal fade" id="member<?php echo e($member->id); ?>" tabindex="-1" aria-labelledby="memberTitle<?php echo e($member->id); ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="memberTitle<?php echo e($member->id); ?>">Profil anggota tim</h2>
                <button class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <span class="dh-avatar dh-avatar-large mb-3"><?php echo e(Str::upper(Str::substr($member->name, 0, 1))); ?></span>
                <h3 class="fs-5"><?php echo e($member->name); ?></h3>
                <p class="dh-muted"><?php echo e($member->isDepartmentHead() ? 'Kepala Departemen' : 'Staf'); ?> · Aktif</p>
                <dl class="dh-profile-details">
                    <dt>Email</dt><dd><?php echo e($member->email); ?></dd>
                    <dt>Telepon</dt><dd><?php echo e($member->phone ?: 'Belum ditambahkan'); ?></dd>
                    <dt>Bergabung</dt><dd><?php echo e($member->created_at->translatedFormat('d M Y')); ?></dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button class="dh-button dh-button-outline" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopPush(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/administration/staff.blade.php ENDPATH**/ ?>