<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['report', 'user', 'staffList' => null, 'mode' => 'dropdown']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['report', 'user', 'staffList' => null, 'mode' => 'dropdown']); ?>
<?php foreach (array_filter((['report', 'user', 'staffList' => null, 'mode' => 'dropdown']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div class="workflow-buttons mt-2">
    <?php if($mode === 'dropdown'): ?>
        <div class="dropdown">
            <button class="btn btn-sm btn-dark dropdown-toggle rounded-pill shadow-sm px-3" type="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                <i class="fas fa-tasks me-1"></i> Tindak Lanjut
            </button>
<style>
    .compact-dropdown {
        padding: 0.35rem;
    }
    .compact-dropdown .dropdown-item {
        padding-top: 0.35rem !important;
        padding-bottom: 0.35rem !important;
        font-size: 0.85rem;
        border-radius: 6px;
        margin-bottom: 2px;
    }
    .compact-dropdown .dropdown-header {
        padding: 0.25rem 0.75rem;
    }
</style>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 compact-dropdown" style="border-radius: 12px; min-width: 180px; margin-top: 8px;">
                <li class="dropdown-header text-uppercase fw-bold text-primary mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Status: <?php echo e(\App\Models\Report::statusLabel($report->status)); ?></li>
                
                <?php if($user->isAdmin()): ?>
                    
                    <?php if(in_array($report->status, ['submitted', 'pending', 'awaiting_info'])): ?>
                        <li>
                            <form action="<?php echo e(route('workflow.reports.verify', $report->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item py-2 text-success" data-confirm="Laporan akan ditandai layak dan siap untuk ditugaskan. Pastikan informasi laporan sudah diperiksa." data-confirm-title="Verifikasi laporan ini?" data-confirm-label="Ya, verifikasi">
                                    <i class="fas fa-check w-20px me-2"></i> Verifikasi (Layak)
                                </button>
                            </form>
                        </li>
                        <?php if($report->status !== 'awaiting_info'): ?>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-warning" data-bs-toggle="modal" data-bs-target="#awaitingInfoModal<?php echo e($report->id); ?>">
                                <i class="fas fa-question-circle w-20px me-2"></i> Minta Info Tambahan
                            </button>
                        </li>
                        <?php endif; ?>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-danger" data-bs-toggle="modal" data-bs-target="#rejectInitialModal<?php echo e($report->id); ?>">
                                <i class="fas fa-times w-20px me-2"></i> Tolak (Tidak Layak)
                            </button>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <button type="button" class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#assignStaffModal<?php echo e($report->id); ?>">
                                <i class="fas fa-user-plus text-primary w-20px me-2"></i> Disposisi ke Staf
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#assignHeadModal<?php echo e($report->id); ?>">
                                <i class="fas fa-user-tie text-info w-20px me-2"></i> Disposisi ke Kepala Dinas
                            </button>
                        </li>
                    <?php elseif($report->status === 'verified'): ?>
                        <li>
                            <button type="button" class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#assignHeadModal<?php echo e($report->id); ?>">
                                <i class="fas fa-user-tie text-info w-20px me-2"></i> Disposisi ke Kepala Dinas
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item py-2" data-bs-toggle="modal" data-bs-target="#assignStaffModal<?php echo e($report->id); ?>">
                                <i class="fas fa-user-plus text-primary w-20px me-2"></i> Tugaskan Staf Lapangan
                            </button>
                        </li>
                    <?php elseif($report->status === 'awaiting_admin_approval'): ?>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-success" data-bs-toggle="modal" data-bs-target="#approveModal<?php echo e($report->id); ?>">
                                <i class="fas fa-check w-20px me-2"></i> Setujui (Selesai)
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-warning" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo e($report->id); ?>">
                                <i class="fas fa-undo w-20px me-2"></i> Tolak / Perlu Revisi
                            </button>
                        </li>
                    <?php else: ?>
                        <li><span class="dropdown-item text-muted"><i class="fas fa-info-circle me-2"></i>Tidak ada aksi</span></li>
                    <?php endif; ?>

                <?php elseif($user->isStaff()): ?>
                    
                    <?php
                        $isAssignedStaff = (int) $report->assigned_to === (int) $user->id;
                        $isInDept = (int) $report->department_id === (int) $user->department_id;
                        $canAct = $isAssignedStaff || ($isInDept && ! $report->assigned_to);
                        // Mirror the controller guards so staff never see a button that would be rejected
                        $canStart = $canAct && in_array($report->status, ['assigned', 'reviewed', 'needs_revision']); // WorkflowController::startWork
                        $canAskInfo = $isAssignedStaff && in_array($report->status, ['assigned', 'in_progress']); // WorkflowController::setAwaitingInfo
                        $canSubmitResult = $canAct && in_array($report->status, ['assigned', 'reviewed', 'in_progress', 'needs_revision']); // staffConfirmToAdmin
                    ?>
                    <?php if($canStart || $canAskInfo || $canSubmitResult): ?>
                        <?php if($canStart): ?>
                        <li>
                            <form action="<?php echo e(route('workflow.reports.start_work', $report->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <?php if($report->status === 'needs_revision'): ?>
                                    <button type="submit" class="dropdown-item py-2 text-warning">
                                        <i class="fas fa-tools w-20px me-2"></i> Kerjakan Revisi
                                    </button>
                                <?php else: ?>
                                    <button type="submit" class="dropdown-item py-2 text-primary">
                                        <i class="fas fa-play w-20px me-2"></i> Mulai Kerjakan
                                    </button>
                                <?php endif; ?>
                            </form>
                        </li>
                        <?php endif; ?>
                        <?php if($canAskInfo): ?>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-warning" data-bs-toggle="modal" data-bs-target="#awaitingInfoModal<?php echo e($report->id); ?>">
                                <i class="fas fa-question-circle w-20px me-2"></i> Minta Info Tambahan
                            </button>
                        </li>
                        <?php endif; ?>
                        <?php if($canSubmitResult): ?>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-success" data-bs-toggle="modal" data-bs-target="#completeModal<?php echo e($report->id); ?>">
                                <i class="fas fa-check-circle w-20px me-2"></i> Ajukan Hasil & Bukti
                            </button>
                        </li>
                        <?php endif; ?>
                    <?php else: ?>
                        <li><span class="dropdown-item text-muted"><i class="fas fa-info-circle me-2"></i>Tidak ada aksi</span></li>
                    <?php endif; ?>

                <?php elseif($user->isDepartmentHead()): ?>
                    
                    <?php
                        $canHeadAct = ((int) $report->assigned_to === (int) $user->id) || ((int) $report->department_id === (int) $user->department_id);
                    ?>
                    <?php if($canHeadAct && in_array($report->status, ['submitted', 'pending', 'verified', 'assigned'])): ?>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-primary" data-bs-toggle="modal" data-bs-target="#assignStaffModal<?php echo e($report->id); ?>">
                                <i class="fas fa-user-plus w-20px me-2"></i> Disposisi ke Staf
                            </button>
                        </li>
                        <?php if(in_array($report->status, ['verified', 'assigned'])): ?>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-warning" data-bs-toggle="modal" data-bs-target="#reviewReturnModal<?php echo e($report->id); ?>">
                                <i class="fas fa-undo w-20px me-2 text-secondary"></i> Review / Kembalikan
                            </button>
                        </li>
                        <?php endif; ?>
                    <?php elseif($canHeadAct && in_array($report->status, ['in_progress', 'reviewed', 'needs_revision'])): ?>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-primary" data-bs-toggle="modal" data-bs-target="#assignStaffModal<?php echo e($report->id); ?>">
                                <i class="fas fa-user-plus w-20px me-2"></i> Alihkan ke Staf Lain
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-warning" data-bs-toggle="modal" data-bs-target="#reviewReturnModal<?php echo e($report->id); ?>">
                                <i class="fas fa-undo w-20px me-2"></i> Review & Kembalikan ke Staf
                            </button>
                        </li>
                    <?php elseif($canHeadAct && $report->status === 'awaiting_admin_approval'): ?>
                        <li>
                            <form action="<?php echo e(route('administration.reports.confirm_to_admin', $report->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item py-2 text-success" data-confirm="Hasil penanganan akan direkomendasikan kepada Admin Utama untuk persetujuan akhir." data-confirm-title="Rekomendasikan penyelesaian?" data-confirm-label="Ya, rekomendasikan">
                                    <i class="fas fa-check-circle w-20px me-2"></i> Rekomendasikan ke Admin
                                </button>
                            </form>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-danger" data-bs-toggle="modal" data-bs-target="#reviewReturnModal<?php echo e($report->id); ?>">
                                <i class="fas fa-undo w-20px me-2"></i> Kembalikan untuk Revisi Staf
                            </button>
                        </li>
                    <?php else: ?>
                        <li><span class="dropdown-item text-muted"><i class="fas fa-info-circle me-2"></i>Tidak ada aksi</span></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </div>
    <?php else: ?>
        
        <div class="d-flex flex-wrap gap-2">
            <?php if($user->isAdmin()): ?>
                <?php if(in_array($report->status, ['submitted', 'pending', 'awaiting_info'])): ?>
                    <form action="<?php echo e(route('workflow.reports.verify', $report->id)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-success btn-sm shadow-sm" data-confirm="Laporan akan ditandai layak dan siap untuk ditugaskan. Pastikan informasi laporan sudah diperiksa." data-confirm-title="Verifikasi laporan ini?" data-confirm-label="Ya, verifikasi">
                            <i class="fas fa-check me-1"></i> Verifikasi (Layak)
                        </button>
                    </form>
                    <?php if($report->status !== 'awaiting_info'): ?>
                    <button type="button" class="btn btn-warning btn-sm text-dark shadow-sm" data-bs-toggle="modal" data-bs-target="#awaitingInfoModal<?php echo e($report->id); ?>">
                        <i class="fas fa-question-circle me-1"></i> Minta Info
                    </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-danger btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#rejectInitialModal<?php echo e($report->id); ?>">
                        <i class="fas fa-times me-1"></i> Tolak (Tidak Layak)
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#assignStaffModal<?php echo e($report->id); ?>">
                        <i class="fas fa-user-plus me-1"></i> Disposisi ke Staf
                    </button>
                    <button type="button" class="btn btn-outline-info btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#assignHeadModal<?php echo e($report->id); ?>">
                        <i class="fas fa-user-tie me-1"></i> Disposisi ke Kepala Dinas
                    </button>
                <?php elseif($report->status === 'verified'): ?>
                    <button type="button" class="btn btn-info btn-sm text-white shadow-sm" data-bs-toggle="modal" data-bs-target="#assignHeadModal<?php echo e($report->id); ?>">
                        <i class="fas fa-user-tie me-1"></i> Disposisi ke Kepala Dinas
                    </button>
                    <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#assignStaffModal<?php echo e($report->id); ?>">
                        <i class="fas fa-user-plus me-1"></i> Tugaskan Staf Lapangan
                    </button>
                <?php elseif($report->status === 'awaiting_admin_approval'): ?>
                    <button type="button" class="btn btn-success btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#approveModal<?php echo e($report->id); ?>">
                        <i class="fas fa-check me-1"></i> Setujui (Selesai)
                    </button>
                    <button type="button" class="btn btn-warning btn-sm text-dark shadow-sm" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo e($report->id); ?>">
                        <i class="fas fa-undo me-1"></i> Perlu Revisi
                    </button>
                <?php endif; ?>
            <?php elseif($user->isStaff()): ?>
                <?php
                    $isAssignedStaff = (int) $report->assigned_to === (int) $user->id;
                    $isInDept = (int) $report->department_id === (int) $user->department_id;
                    $canAct = $isAssignedStaff || ($isInDept && ! $report->assigned_to);
                    // Same guards as the dropdown mode above
                    $canStart = $canAct && in_array($report->status, ['assigned', 'reviewed', 'needs_revision']);
                    $canAskInfo = $isAssignedStaff && in_array($report->status, ['assigned', 'in_progress']);
                    $canSubmitResult = $canAct && in_array($report->status, ['assigned', 'reviewed', 'in_progress', 'needs_revision']);
                ?>
                <?php if($canStart): ?>
                    <form action="<?php echo e(route('workflow.reports.start_work', $report->id)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <?php if($report->status === 'needs_revision'): ?>
                            <button type="submit" class="btn btn-warning btn-sm text-dark shadow-sm">
                                <i class="fas fa-tools me-1"></i> Kerjakan Revisi
                            </button>
                        <?php else: ?>
                            <button type="submit" class="btn btn-primary btn-sm shadow-sm">
                                <i class="fas fa-play me-1"></i> Mulai Kerjakan
                            </button>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
                <?php if($canAskInfo): ?>
                    <button type="button" class="btn btn-warning btn-sm text-dark shadow-sm" data-bs-toggle="modal" data-bs-target="#awaitingInfoModal<?php echo e($report->id); ?>">
                        <i class="fas fa-question-circle me-1"></i> Minta Info
                    </button>
                <?php endif; ?>
                <?php if($canSubmitResult): ?>
                    <button type="button" class="btn btn-success btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#completeModal<?php echo e($report->id); ?>">
                        <i class="fas fa-check-circle me-1"></i> Ajukan Hasil & Bukti
                    </button>
                <?php endif; ?>
            <?php elseif($user->isDepartmentHead()): ?>
                <?php
                    $canHeadAct = ((int) $report->assigned_to === (int) $user->id) || ((int) $report->department_id === (int) $user->department_id);
                ?>
                <?php if($canHeadAct && in_array($report->status, ['submitted', 'pending', 'verified', 'assigned'])): ?>
                    <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#assignStaffModal<?php echo e($report->id); ?>">
                        <i class="fas fa-user-plus me-1"></i> Disposisi ke Staf
                    </button>
                    <?php if(in_array($report->status, ['verified', 'assigned'])): ?>
                    <button type="button" class="btn btn-outline-secondary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#reviewReturnModal<?php echo e($report->id); ?>">
                        <i class="fas fa-undo me-1"></i> Kembalikan
                    </button>
                    <?php endif; ?>
                <?php elseif($canHeadAct && in_array($report->status, ['in_progress', 'reviewed', 'needs_revision'])): ?>
                    <button type="button" class="btn btn-outline-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#assignStaffModal<?php echo e($report->id); ?>">
                        <i class="fas fa-user-plus me-1"></i> Alihkan Staf
                    </button>
                    <button type="button" class="btn btn-warning btn-sm text-dark shadow-sm" data-bs-toggle="modal" data-bs-target="#reviewReturnModal<?php echo e($report->id); ?>">
                        <i class="fas fa-undo me-1"></i> Review & Kembalikan
                    </button>
                <?php elseif($canHeadAct && $report->status === 'awaiting_admin_approval'): ?>
                    <form action="<?php echo e(route('administration.reports.confirm_to_admin', $report->id)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-success btn-sm shadow-sm" data-confirm="Hasil penanganan akan direkomendasikan kepada Admin Utama untuk persetujuan akhir." data-confirm-title="Rekomendasikan penyelesaian?" data-confirm-label="Ya, rekomendasikan">
                            <i class="fas fa-check-circle me-1"></i> Rekomendasikan ke Admin
                        </button>
                    </form>
                    <button type="button" class="btn btn-warning btn-sm text-dark shadow-sm" data-bs-toggle="modal" data-bs-target="#reviewReturnModal<?php echo e($report->id); ?>">
                        <i class="fas fa-undo me-1"></i> Minta Revisi Staf
                    </button>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>


<?php if($user->isAdmin()): ?>
    <?php if (! $__env->hasRenderedOnce('workflow-modals-admin-'.$report->id)): $__env->markAsRenderedOnce('workflow-modals-admin-'.$report->id);
$__env->startPush('modals'); ?>
        <?php echo $__env->make('components.modals.assign-staff', ['report' => $report, 'staffList' => $staffList], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('components.modals.assign-head', ['report' => $report], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('components.modals.approve-report', ['report' => $report], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('components.modals.reject-report', ['report' => $report, 'staffList' => $staffList], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('components.modals.awaiting-info', ['report' => $report], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('components.modals.reject-initial', ['report' => $report], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php $__env->stopPush(); endif; ?>
<?php endif; ?>


<?php if($user->isStaff()): ?>
    <?php if (! $__env->hasRenderedOnce('workflow-modals-staff-'.$report->id)): $__env->markAsRenderedOnce('workflow-modals-staff-'.$report->id);
$__env->startPush('modals'); ?>
        <?php echo $__env->make('components.modals.confirm-forward', ['report' => $report], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('components.modals.complete-report', ['report' => $report], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('components.modals.awaiting-info', ['report' => $report], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php $__env->stopPush(); endif; ?>
<?php endif; ?>


<?php if($user->isDepartmentHead()): ?>
    <?php if (! $__env->hasRenderedOnce('workflow-modals-head-'.$report->id)): $__env->markAsRenderedOnce('workflow-modals-head-'.$report->id);
$__env->startPush('modals'); ?>
        <?php echo $__env->make('components.modals.assign-staff', ['report' => $report, 'staffList' => $staffList], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('components.modals.review-return', ['report' => $report], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php $__env->stopPush(); endif; ?>
<?php endif; ?>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/components/workflow-buttons.blade.php ENDPATH**/ ?>