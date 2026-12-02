<!-- Review and Return Modal -->
<div class="modal fade" id="reviewReturnModal<?php echo e($report->id); ?>" tabindex="-1" aria-labelledby="reviewReturnModalLabel<?php echo e($report->id); ?>" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reviewReturnModalLabel<?php echo e($report->id); ?>">Review & Kembalikan ke Staff</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('workflow.reports.head_review_return', $report->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Laporan akan dikembalikan ke staff untuk tindak lanjut.
                    </div>
                    <div class="mb-3">
                        <label for="review_assigned_to<?php echo e($report->id); ?>" class="form-label">Kembalikan ke Staff:</label>
                        <select class="form-select" id="review_assigned_to<?php echo e($report->id); ?>" name="assigned_to" required>
                            <option value="">-- Pilih Staff --</option>
                            <?php
                                $targetDeptId = $report->department_id ?: (auth()->check() ? auth()->user()->department_id : null);
                                $deptStaffList = \App\Models\User::where('role', 'staff')
                                    ->where('is_active', true)
                                    ->where('department_id', $targetDeptId)
                                    ->whereRaw($targetDeptId ? '1 = 1' : '1 = 0')
                                    ->get();
                            ?>
                            <?php $__currentLoopData = $deptStaffList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($staff->id); ?>" <?php echo e((int) $report->assigned_to === (int) $staff->id ? 'selected' : ''); ?>>
                                    <?php echo e($staff->name); ?> (<?php echo e($staff->email); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="review_notes<?php echo e($report->id); ?>" class="form-label">Catatan Review (Opsional):</label>
                        <textarea class="form-control" id="review_notes<?php echo e($report->id); ?>" name="notes" rows="3" placeholder="Tambahkan catatan review..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" <?php if($deptStaffList->isEmpty()): echo 'disabled'; endif; ?>>Review & Kembalikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/components/modals/review-return.blade.php ENDPATH**/ ?>