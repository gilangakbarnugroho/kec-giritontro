<!-- Assign to Staff Modal -->
<div class="modal fade" id="assignStaffModal<?php echo e($report->id); ?>" tabindex="-1" aria-labelledby="assignStaffModalLabel<?php echo e($report->id); ?>" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignStaffModalLabel<?php echo e($report->id); ?>">Tugaskan laporan kepada staf</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route(auth()->user()->isDepartmentHead() ? 'administration.reports.assign' : 'workflow.reports.admin_assign_staff', $report->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="assigned_to<?php echo e($report->id); ?>" class="form-label">Pilih Staff:</label>
                        <select class="form-select" id="assigned_to<?php echo e($report->id); ?>" name="assigned_to" required>
                            <option value="">-- Pilih Staff --</option>
                            <?php 
                                // Match server assignment rules, including when a list was supplied by the page.
                                $allStaff = $staffList ?? \App\Models\User::where('role', 'staff')->where('is_active', true)
                                    ->when(auth()->user()->isDepartmentHead(), fn ($query) => $query->where('department_id', auth()->user()->department_id))
                                    ->with('department')->get();
                                $allStaff = $allStaff->where('role', 'staff')->where('is_active', true)
                                    ->filter(fn ($staff) => $report->department_id && (int) $staff->department_id === (int) $report->department_id);
                            ?>
                            
                            <?php if($allStaff->count() > 0): ?>
                                <?php $__currentLoopData = $allStaff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($staff->id); ?>"><?php echo e($staff->name); ?> (<?php echo e($staff->department->name ?? 'No Department'); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <option value="" disabled>-- Tidak ada staff tersedia --</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="notes<?php echo e($report->id); ?>" class="form-label">Catatan (Opsional):</label>
                        <textarea class="form-control" id="notes<?php echo e($report->id); ?>" name="notes" rows="3" placeholder="Tambahkan catatan untuk staff..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" <?php if($allStaff->isEmpty()): echo 'disabled'; endif; ?>>Simpan penugasan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/components/modals/assign-staff.blade.php ENDPATH**/ ?>