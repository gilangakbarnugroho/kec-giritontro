<!-- Reject Report Modal -->
<div class="modal fade" id="rejectModal<?php echo e($report->id); ?>" tabindex="-1" aria-labelledby="rejectModalLabel<?php echo e($report->id); ?>" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel<?php echo e($report->id); ?>">Reject Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('workflow.reports.admin_reject_staff', $report->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        Laporan akan ditolak dan dikembalikan ke staff untuk revisi.
                    </div>
                    <div class="mb-3">
                        <label for="reject_assigned_to<?php echo e($report->id); ?>" class="form-label">Kembalikan ke Staff:</label>
                        <select class="form-select" id="reject_assigned_to<?php echo e($report->id); ?>" name="assigned_to" required>
                            <option value="">-- Pilih Staff --</option>
                            <?php
                                $previousStaffId = $report->assignments()->whereNotNull('assigned_to')->latest()->value('assigned_to') ?? $report->assigned_to;
                                $targetStaffs = (isset($staffList) && $staffList->isNotEmpty())
                                    ? $staffList->where('department_id', $report->department_id)
                                    : \App\Models\User::where('role', 'staff')->where('department_id', $report->department_id)->get();
                                $targetStaffs = $targetStaffs->where('role', 'staff')->where('is_active', true)
                                    ->filter(fn ($staff) => $report->department_id && (int) $staff->department_id === (int) $report->department_id);
                            ?>
                            <?php $__currentLoopData = $targetStaffs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($staff->id); ?>" <?php echo e((int) $previousStaffId === (int) $staff->id ? 'selected' : ''); ?>>
                                    <?php echo e($staff->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="rejection_reason<?php echo e($report->id); ?>" class="form-label">Alasan Penolakan:</label>
                        <textarea class="form-control" id="rejection_reason<?php echo e($report->id); ?>" name="rejection_reason" rows="3" placeholder="Jelaskan alasan penolakan..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" <?php if($targetStaffs->isEmpty()): echo 'disabled'; endif; ?>>Reject & Kembalikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/components/modals/reject-report.blade.php ENDPATH**/ ?>