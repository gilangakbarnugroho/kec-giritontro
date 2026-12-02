<!-- Confirm and Forward Modal -->
<div class="modal fade" id="confirmForwardModal<?php echo e($report->id); ?>" tabindex="-1" aria-labelledby="confirmForwardModalLabel<?php echo e($report->id); ?>" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmForwardModalLabel<?php echo e($report->id); ?>">Konfirmasi & Kirim ke Kepala Departemen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('workflow.reports.staff_confirm_forward', $report->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Laporan akan dikonfirmasi dan dikirim ke Kepala Departemen: <strong><?php echo e($report->department->name ?? 'Departemen tidak ditemukan'); ?></strong>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Konfirmasi & Kirim</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/components/modals/confirm-forward.blade.php ENDPATH**/ ?>