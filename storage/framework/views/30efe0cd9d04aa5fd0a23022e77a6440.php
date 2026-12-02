<!-- Reject Initial Modal (Admin rejects report during verification) -->
<div class="modal fade" id="rejectInitialModal<?php echo e($report->id); ?>" tabindex="-1" aria-labelledby="rejectInitialModalLabel<?php echo e($report->id); ?>" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectInitialModalLabel<?php echo e($report->id); ?>">
                    <i class="fas fa-times-circle text-danger me-2"></i>Tolak Laporan (Tidak Layak)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('workflow.reports.reject', $report->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Laporan akan ditolak dan status diubah ke <strong>Ditolak (rejected)</strong>. Alasan penolakan akan dikirimkan kepada pelapor.
                    </div>
                    <div class="mb-3">
                        <label for="reject_reason<?php echo e($report->id); ?>" class="form-label">Alasan Penolakan:</label>
                        <textarea class="form-control" id="reject_reason<?php echo e($report->id); ?>" name="reason" rows="4" placeholder="Jelaskan alasan mengapa laporan ini tidak layak diproses..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-ban me-1"></i>Tolak Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/components/modals/reject-initial.blade.php ENDPATH**/ ?>