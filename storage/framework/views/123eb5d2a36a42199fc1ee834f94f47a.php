<?php $__env->startSection('title', 'Keluhan Masyarakat'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $statusLabels = \App\Models\Report::STATUS_LABELS;
    $priorityLabels = \App\Models\Report::PRIORITY_LABELS;
?>
<div class="dh-workspace">
<?php echo $__env->make('administration.head.heading', ['heading' => 'Keluhan & Aspirasi', 'description' => 'Dengarkan kebutuhan masyarakat dan koordinasikan penanganannya.'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<section class="dh-panel">
    <form class="dh-filters" method="GET" action="<?php echo e(route('administration.complaints')); ?>">
        <div class="dh-search">
            <label for="ticket-search">Cari keluhan</label>
            <div>
                <i class="fas fa-search" aria-hidden="true"></i>
                <input id="ticket-search" name="q" value="<?php echo e(request('q')); ?>" maxlength="150" placeholder="Judul, nomor tiket, atau nama pelapor">
            </div>
        </div>
        <div>
            <label for="ticket-status">Status</label>
            <select id="ticket-status" name="status" class="form-select">
                <option value="">Semua status</option>
                <?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if(request('status') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label for="ticket-priority">Prioritas</label>
            <select id="ticket-priority" name="priority" class="form-select">
                <option value="">Semua prioritas</option>
                <?php $__currentLoopData = $priorityLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($value); ?>" <?php if(request('priority') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <button class="dh-button" type="submit">Terapkan</button>
        <?php if(request()->hasAny(['q','status','priority'])): ?>
            <a class="dh-reset" href="<?php echo e(route('administration.complaints')); ?>">Reset</a>
        <?php endif; ?>
    </form>
    
    <div class="dh-results">
        <span><?php echo e(number_format($complaints->total())); ?> keluhan ditemukan</span>
        <span>Terbaru lebih dahulu</span>
    </div>
    
    <div class="dh-table-wrap">
        <table class="dh-table">
            <thead>
                <tr>
                    <th scope="col">Keluhan</th>
                    <th scope="col">Status & prioritas</th>
                    <th scope="col">Penanggung jawab</th>
                    <th scope="col">Tanggal masuk</th>
                    <th scope="col">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <small class="dh-ticket-no"><?php echo e($ticket->ticket_no); ?></small>
                        <button class="dh-title-button" data-bs-toggle="modal" data-bs-target="#ticketDetail<?php echo e($ticket->id); ?>"><?php echo e($ticket->title); ?></button>
                        <span class="dh-muted"><?php echo e($ticket->user?->name ?? 'Pengguna dihapus'); ?> · <?php echo e($ticket->category); ?></span>
                    </td>
                    <td>
                        <span class="dh-status dh-status-<?php echo e($ticket->status); ?>"><?php echo e($statusLabels[$ticket->status] ?? $ticket->status); ?></span>
                        <small class="dh-priority dh-priority-<?php echo e($ticket->priority); ?>"><i class="fas fa-circle" aria-hidden="true"></i> <?php echo e($priorityLabels[$ticket->priority] ?? $ticket->priority); ?></small>
                    </td>
                    <td>
                        <span class="dh-assignee"><?php echo e($ticket->assignedUser?->name ?? 'Belum ditugaskan'); ?></span>
                        <?php if($ticket->sla_due_at && !in_array($ticket->status, ['resolved','closed','rejected'])): ?>
                            <small class="<?php echo e($ticket->sla_due_at->isPast() ? 'text-danger' : 'dh-muted'); ?>">SLA <?php echo e($ticket->sla_due_at->translatedFormat('d M, H:i')); ?></small>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <?php echo e($ticket->created_at->translatedFormat('d M Y')); ?>

                        <small class="dh-muted"><?php echo e($ticket->created_at->format('H:i')); ?> WIB</small>
                    </td>
                    <td>
                        <button class="dh-button dh-button-outline" data-bs-toggle="modal" data-bs-target="#ticketDetail<?php echo e($ticket->id); ?>">Lihat detail <i class="fas fa-arrow-right" aria-hidden="true"></i></button>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5">
                        <div class="dh-empty">
                            <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                            <h3><?php echo e(request()->hasAny(['q','status','priority']) ? 'Tidak ada hasil yang cocok' : 'Belum ada data'); ?></h3>
                            <p>Coba ubah filter atau periksa kembali nanti.</p>
                            <a href="<?php echo e(route('administration.complaints')); ?>">Tampilkan semua keluhan</a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="dh-pagination">
        <?php echo e($complaints->links('pagination::bootstrap-5')); ?>

    </div>
</section>
</div>

<?php $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php $__env->startPush('modals'); ?>
<div class="modal fade dh-detail" id="ticketDetail<?php echo e($ticket->id); ?>" tabindex="-1" aria-labelledby="ticketTitle<?php echo e($ticket->id); ?>" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <small class="dh-ticket-no"><?php echo e($ticket->ticket_no); ?></small>
                    <h2 class="modal-title fs-5" id="ticketTitle<?php echo e($ticket->id); ?>"><?php echo e($ticket->title); ?></h2>
                </div>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex gap-2 mb-4">
                    <span class="dh-status dh-status-<?php echo e($ticket->status); ?>"><?php echo e($statusLabels[$ticket->status] ?? $ticket->status); ?></span>
                    <span class="dh-status">Prioritas <?php echo e($priorityLabels[$ticket->priority] ?? $ticket->priority); ?></span>
                </div>
                <div class="dh-detail-grid">
                    <div><small>PELAPOR</small><p><?php echo e($ticket->user?->name ?? 'Pengguna dihapus'); ?></p></div>
                    <div><small>PENANGGUNG JAWAB</small><p><?php echo e($ticket->assignedUser?->name ?? 'Belum ditugaskan'); ?></p></div>
                    <div><small>LOKASI</small><p><?php echo e($ticket->location ?: 'Tidak disebutkan'); ?></p></div>
                    <div><small>KATEGORI</small><p><?php echo e($ticket->category); ?></p></div>
                </div>
                
                <h3 class="fs-6">Deskripsi keluhan</h3>
                <p class="dh-description"><?php echo e($ticket->description); ?></p>
                
                <?php if($ticket->completion_notes || $ticket->resolution_notes): ?>
                    <h3 class="fs-6">Catatan penanganan</h3>
                    <p class="dh-description"><?php echo e($ticket->completion_notes ?: $ticket->resolution_notes); ?></p>
                <?php endif; ?>
                
                <div class="d-flex gap-2 flex-wrap mb-4">
                    <?php if($ticket->attachments): ?>
                        <a class="dh-button dh-button-outline" href="<?php echo e(route('files.view', ['complaint', $ticket->id])); ?>"><i class="fas fa-paperclip" aria-hidden="true"></i> Lihat <?php echo e(count($ticket->attachments)); ?> lampiran</a>
                    <?php endif; ?>
                </div>
                
                <?php if(in_array($ticket->status, ['submitted','pending']) && (!$ticket->assigned_to || (int) $ticket->assigned_to === (int) auth()->id())): ?>
                <form class="dh-action-box" action="<?php echo e(route('administration.complaints.assign', $ticket->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <h3 class="fs-6">Tugaskan kepada staf</h3>
                    <label for="complaintStaff<?php echo e($ticket->id); ?>" class="form-label">Penanggung jawab</label>
                    <select class="form-select mb-3" name="assigned_to" id="complaintStaff<?php echo e($ticket->id); ?>" required>
                        <option value="">Pilih staf aktif</option>
                        <?php $__currentLoopData = $staffList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($ticket->assigned_to || (int) $member->id === (int) auth()->id()): ?>
                            <option value="<?php echo e($member->id); ?>"><?php echo e($member->name); ?></option>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php if($staffList->isEmpty()): ?>
                        <p class="dh-muted">Belum ada staf aktif. Hubungi administrator untuk menambahkan staf.</p>
                    <?php endif; ?>
                    <button class="dh-button" <?php if($staffList->isEmpty()): echo 'disabled'; endif; ?>>Simpan penugasan</button>
                </form>
                <?php endif; ?>
                <?php if($ticket->canBeResolved() && (int) $ticket->assigned_to === (int) auth()->id()): ?>
                <form class="dh-action-box" action="<?php echo e(route('administration.complaints.resolve', $ticket->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <h3 class="fs-6">Selesaikan keluhan</h3>
                    <label for="complaintResolution<?php echo e($ticket->id); ?>" class="form-label">Catatan hasil penanganan</label>
                    <textarea class="form-control mb-3" id="complaintResolution<?php echo e($ticket->id); ?>" name="resolution_notes" rows="3" maxlength="1000" required><?php echo e(old('resolution_notes')); ?></textarea>
                    <button class="dh-button" type="submit">Selesaikan Keluhan</button>
                </form>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="dh-button dh-button-outline" data-bs-dismiss="modal">Tutup detail</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopPush(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/administration/complaints.blade.php ENDPATH**/ ?>