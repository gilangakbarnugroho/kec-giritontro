<?php $__env->startSection('title', $isReport ? 'Laporan Departemen' : 'Keluhan Departemen'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $statusLabels = \App\Models\Report::STATUS_LABELS;
    $priorityLabels = \App\Models\Report::PRIORITY_LABELS;
?>
<div class="dh-workspace">
<?php echo $__env->make('administration.head.heading', ['heading' => $isReport ? 'Laporan masyarakat' : 'Keluhan & aspirasi', 'description' => $isReport ? 'Pantau setiap laporan, tentukan penanggung jawab, dan tindak lanjuti progresnya.' : 'Dengarkan kebutuhan masyarakat dan koordinasikan penanganannya bersama tim.'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="dh-tabs" aria-label="Filter status">
<a class="<?php echo e(!request('status') && !request('overdue') ? 'is-active' : ''); ?>" href="<?php echo e(route('administration.'.$type)); ?>">Semua <span><?php echo e($statusCounts->sum()); ?></span></a>
<?php $__currentLoopData = ($isReport ? ['verified','in_progress','resolved'] : ['submitted','investigating','resolved']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<a class="<?php echo e(request('status') === $status ? 'is-active' : ''); ?>" href="<?php echo e(route('administration.'.$type, ['status' => $status])); ?>"><?php echo e($statusLabels[$status]); ?> <span><?php echo e($statusCounts->get($status, 0)); ?></span></a>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<section class="dh-panel">
<form class="dh-filters" method="GET" action="<?php echo e(route('administration.'.$type)); ?>">
<div class="dh-search"><label for="ticket-search">Cari <?php echo e($isReport ? 'laporan' : 'keluhan'); ?></label><div><i class="fas fa-search" aria-hidden="true"></i><input id="ticket-search" name="q" value="<?php echo e(request('q')); ?>" maxlength="150" placeholder="Judul, nomor tiket, atau nama pelapor"></div></div>
<div><label for="ticket-status">Status</label><select id="ticket-status" name="status" class="form-select"><option value="">Semua status</option><?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('status') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
<div><label for="ticket-priority">Prioritas</label><select id="ticket-priority" name="priority" class="form-select"><option value="">Semua prioritas</option><?php $__currentLoopData = $priorityLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(request('priority') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
<div><label for="ticket-date-from">Dari tanggal</label><input id="ticket-date-from" type="date" name="date_from" class="form-control" value="<?php echo e(request('date_from')); ?>"></div>
<div><label for="ticket-date-to">Sampai tanggal</label><input id="ticket-date-to" type="date" name="date_to" class="form-control" value="<?php echo e(request('date_to')); ?>"></div>
<?php if(request('overdue')): ?><input type="hidden" name="overdue" value="1"><?php endif; ?>
<button class="dh-button" type="submit">Terapkan</button>
<?php if(request()->hasAny(['q','status','priority','overdue','date_from','date_to'])): ?><a class="dh-reset" href="<?php echo e(route('administration.'.$type)); ?>">Reset</a><?php endif; ?>
</form>
<div class="dh-results"><span><?php echo e(number_format($tickets->total())); ?> <?php echo e($isReport ? 'laporan' : 'keluhan'); ?> ditemukan <?php if(request('overdue')): ?> · Melewati SLA <?php endif; ?></span><span>Terbaru lebih dahulu</span></div>
<div class="dh-table-wrap"><table class="dh-table"><thead><tr><th scope="col"><?php echo e($isReport ? 'Laporan' : 'Keluhan'); ?></th><th scope="col">Status & prioritas</th><th scope="col">Penanggung jawab</th><th scope="col">Tanggal masuk</th><th scope="col">Tindakan</th></tr></thead><tbody>
<?php $__empty_1 = true; $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<tr><td><small class="dh-ticket-no"><?php echo e($ticket->ticket_no); ?></small><button class="dh-title-button" data-bs-toggle="modal" data-bs-target="#ticketDetail<?php echo e($ticket->id); ?>"><?php echo e($ticket->title); ?></button><span class="dh-muted"><?php echo e($ticket->user?->name ?? 'Pengguna dihapus'); ?> · <?php echo e($ticket->category); ?></span></td><td><span class="dh-status dh-status-<?php echo e($ticket->status); ?>"><?php echo e($statusLabels[$ticket->status] ?? $ticket->status); ?></span><small class="dh-priority dh-priority-<?php echo e($ticket->priority); ?>"><i class="fas fa-circle" aria-hidden="true"></i> <?php echo e($priorityLabels[$ticket->priority] ?? $ticket->priority); ?></small></td><td><span class="dh-assignee"><?php echo e($ticket->assignedUser?->name ?? 'Belum ditugaskan'); ?></span><?php if($ticket->sla_due_at && !in_array($ticket->status, ['resolved','closed','rejected'])): ?><small class="<?php echo e($ticket->sla_due_at->isPast() ? 'text-danger' : 'dh-muted'); ?>">SLA <?php echo e($ticket->sla_due_at->translatedFormat('d M, H:i')); ?></small><?php endif; ?></td><td class="text-nowrap"><?php echo e($ticket->created_at->translatedFormat('d M Y')); ?><small class="dh-muted"><?php echo e($ticket->created_at->format('H:i')); ?> WIB</small></td><td><div class="d-flex align-items-center gap-2 flex-wrap"><?php if($isReport): ?><?php if (isset($component)) { $__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.workflow-buttons','data' => ['report' => $ticket,'user' => auth()->user(),'staffList' => $staffList,'mode' => 'buttons']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('workflow-buttons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['report' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ticket),'user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'staff-list' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($staffList),'mode' => 'buttons']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5)): ?>
<?php $attributes = $__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5; ?>
<?php unset($__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5)): ?>
<?php $component = $__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5; ?>
<?php unset($__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5); ?>
<?php endif; ?><?php endif; ?><button class="dh-button dh-button-outline" data-bs-toggle="modal" data-bs-target="#ticketDetail<?php echo e($ticket->id); ?>">Lihat detail <i class="fas fa-arrow-right" aria-hidden="true"></i></button></div></td></tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<tr><td colspan="5"><div class="dh-empty"><i class="fas fa-magnifying-glass" aria-hidden="true"></i><h3><?php echo e(request()->hasAny(['q','status','priority','overdue','date_from','date_to']) ? 'Tidak ada hasil yang cocok' : 'Belum ada data'); ?></h3><p>Coba ubah filter atau periksa kembali nanti.</p><a href="<?php echo e(route('administration.'.$type)); ?>">Tampilkan semua <?php echo e($isReport ? 'laporan' : 'keluhan'); ?></a></div></td></tr>
<?php endif; ?>
</tbody></table></div>
<div class="dh-pagination"><?php echo e($tickets->links('pagination::bootstrap-5')); ?></div>
</section></div>
<?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php $__env->startPush('modals'); ?>
<div class="modal fade dh-detail" id="ticketDetail<?php echo e($ticket->id); ?>" tabindex="-1" aria-labelledby="ticketTitle<?php echo e($ticket->id); ?>" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
<div class="modal-header"><div><small class="dh-ticket-no"><?php echo e($ticket->ticket_no); ?></small><h2 class="modal-title fs-5" id="ticketTitle<?php echo e($ticket->id); ?>"><?php echo e($ticket->title); ?></h2></div><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
<div class="modal-body"><div class="d-flex gap-2 mb-3"><span class="dh-status dh-status-<?php echo e($ticket->status); ?>"><?php echo e($statusLabels[$ticket->status] ?? $ticket->status); ?></span><span class="dh-status">Prioritas <?php echo e($priorityLabels[$ticket->priority] ?? $ticket->priority); ?></span></div>
<?php if($isReport): ?>
<div class="dh-action-box mb-4" style="background: rgba(159, 36, 52, 0.08); border: 2px solid rgba(159, 36, 52, 0.35); border-radius: 12px; padding: 16px 20px;">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h3 class="fs-6 mb-1 text-main font-weight-bold" style="font-size: 0.95rem;"><i class="fas fa-bolt text-danger me-2"></i>Tindak Lanjut Penanganan</h3>
            <p class="dh-muted mb-0" style="font-size: 0.8rem;">Aksi penanganan untuk status: <strong class="badge bg-secondary text-uppercase"><?php echo e($statusLabels[$ticket->status] ?? $ticket->status); ?></strong></p>
        </div>
        <div>
            <?php if (isset($component)) { $__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.workflow-buttons','data' => ['report' => $ticket,'user' => auth()->user(),'staffList' => $staffList,'mode' => 'buttons']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('workflow-buttons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['report' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ticket),'user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'staff-list' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($staffList),'mode' => 'buttons']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5)): ?>
<?php $attributes = $__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5; ?>
<?php unset($__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5)): ?>
<?php $component = $__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5; ?>
<?php unset($__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5); ?>
<?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>
<div class="dh-detail-grid"><div><small>PELAPOR</small><p><?php echo e($ticket->user?->name ?? 'Pengguna dihapus'); ?></p></div><div><small>PENANGGUNG JAWAB</small><p><?php echo e($ticket->assignedUser?->name ?? 'Belum ditugaskan'); ?></p></div><div><small>LOKASI</small><p><?php echo e($ticket->location ?: 'Tidak disebutkan'); ?></p></div><div><small>KATEGORI</small><p><?php echo e($ticket->category); ?></p></div></div>
<h3 class="fs-6">Deskripsi <?php echo e($isReport ? 'laporan' : 'keluhan'); ?></h3><p class="dh-description"><?php echo e($ticket->description); ?></p>
<?php if($ticket->completion_notes || $ticket->resolution_notes): ?><h3 class="fs-6">Catatan penanganan</h3><p class="dh-description"><?php echo e($ticket->completion_notes ?: $ticket->resolution_notes); ?></p><?php endif; ?>
<div class="d-flex gap-2 flex-wrap mb-4"><?php if($ticket->attachments): ?><a class="dh-button dh-button-outline" href="<?php echo e(route('files.view', [$isReport ? 'report' : 'complaint', $ticket->id])); ?>"><i class="fas fa-paperclip" aria-hidden="true"></i> Lihat <?php echo e(count($ticket->attachments)); ?> lampiran</a><?php endif; ?>
<?php if($isReport): ?><a class="dh-button dh-button-outline" href="<?php echo e(route('reports.download_pdf', $ticket->id)); ?>"><i class="fas fa-download" aria-hidden="true"></i> Unduh PDF</a><?php endif; ?></div>
<?php if($isReport): ?>
<div class="dh-action-box"><h3 class="fs-6">Tindak lanjut</h3><p class="dh-muted">Tindakan yang tersedia menyesuaikan status laporan.</p><?php if (isset($component)) { $__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.workflow-buttons','data' => ['report' => $ticket,'user' => auth()->user(),'staffList' => $staffList,'mode' => 'buttons']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('workflow-buttons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['report' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ticket),'user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'staff-list' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($staffList),'mode' => 'buttons']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5)): ?>
<?php $attributes = $__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5; ?>
<?php unset($__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5)): ?>
<?php $component = $__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5; ?>
<?php unset($__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5); ?>
<?php endif; ?></div>
<?php elseif(in_array($ticket->status, ['submitted', 'pending', 'investigating', 'in_progress'])): ?>
<div class="dh-action-box mb-3">
    <h3 class="fs-6 mb-2">Tugaskan kepada staf</h3>
    <form class="mb-3" action="<?php echo e(route('administration.complaints.assign', $ticket->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="d-flex gap-2">
            <select class="form-select" name="assigned_to" id="complaintStaff<?php echo e($ticket->id); ?>" required>
                <option value="">Pilih staf aktif</option>
                <?php $__currentLoopData = $staffList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($member->id); ?>" <?php if($ticket->assigned_to == $member->id): echo 'selected'; endif; ?>><?php echo e($member->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="dh-button" style="white-space: nowrap;" <?php if($staffList->isEmpty()): echo 'disabled'; endif; ?>>Simpan</button>
        </div>
    </form>
    <?php if($ticket->canBeResolved()): ?>
    <form action="<?php echo e(route('administration.complaints.resolve', $ticket->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <label for="complaintResolution<?php echo e($ticket->id); ?>" class="form-label font-weight-bold">Tandai Selesai</label>
        <textarea class="form-control mb-2" id="complaintResolution<?php echo e($ticket->id); ?>" name="resolution_notes" rows="2" placeholder="Catatan hasil penanganan keluhan masyarakat..." required></textarea>
        <button class="dh-button text-success" style="background: rgba(16, 185, 129, 0.15); border: 1px solid #10b981;"><i class="fas fa-check-circle me-1"></i> Selesaikan Keluhan</button>
    </form>
    <?php else: ?>
    <p class="dh-muted mb-0">Tugaskan keluhan ke staf terlebih dahulu. Keluhan dapat diselesaikan setelah masuk tahap investigasi.</p>
    <?php endif; ?>
</div>
<?php endif; ?>
</div><div class="modal-footer d-flex justify-content-between align-items-center flex-wrap gap-2"><div><?php if($isReport): ?><?php if (isset($component)) { $__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.workflow-buttons','data' => ['report' => $ticket,'user' => auth()->user(),'staffList' => $staffList,'mode' => 'buttons']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('workflow-buttons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['report' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ticket),'user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'staff-list' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($staffList),'mode' => 'buttons']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5)): ?>
<?php $attributes = $__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5; ?>
<?php unset($__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5)): ?>
<?php $component = $__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5; ?>
<?php unset($__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5); ?>
<?php endif; ?><?php endif; ?></div><button type="button" class="dh-button dh-button-outline" data-bs-dismiss="modal">Tutup detail</button></div>
</div></div></div>
<?php $__env->stopPush(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/administration/head/tickets.blade.php ENDPATH**/ ?>