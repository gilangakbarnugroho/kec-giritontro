<?php $__env->startSection('title', 'Laporan Saya'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $statusLabels = \App\Models\Report::STATUS_LABELS;
    $priorityLabels = \App\Models\Report::PRIORITY_LABELS;
?>
<div class="dh-workspace">
<?php echo $__env->make('administration.head.heading', ['heading' => 'Laporan Saya', 'description' => 'Lihat dan kelola semua laporan yang telah Anda buat.'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<section class="dh-panel">
    <form method="GET" action="<?php echo e(route('citizen.reports.index')); ?>" class="dh-filters mb-4">
        <div><label for="my-status">Status</label><select id="my-status" name="status" class="form-select"><option value="">Semua status</option><?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label for="my-priority">Prioritas</label><select id="my-priority" name="priority" class="form-select"><option value="">Semua prioritas</option><?php $__currentLoopData = $priorityLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if(request('priority') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
        <div><label for="my-date-from">Dari tanggal</label><input id="my-date-from" type="date" name="date_from" class="form-control" value="<?php echo e(request('date_from')); ?>"></div>
        <div><label for="my-date-to">Sampai tanggal</label><input id="my-date-to" type="date" name="date_to" class="form-control" value="<?php echo e(request('date_to')); ?>"></div>
        <button class="dh-button" type="submit">Terapkan</button><?php if(request()->hasAny(['status','priority','date_from','date_to'])): ?><a class="dh-reset" href="<?php echo e(route('citizen.reports.index')); ?>">Reset</a><?php endif; ?>
    </form>
    <div class="dh-panel-heading mb-4">
        <div>
            <h2>Daftar Laporan</h2>
        </div>
        <a class="dh-button" href="<?php echo e(route('citizen.reports.create')); ?>"><i class="fas fa-plus" aria-hidden="true"></i> Buat Laporan</a>
    </div>
    
    <div class="dh-table-wrap">
        <table class="dh-table">
            <thead>
                <tr>
                    <th scope="col">Laporan</th>
                    <th scope="col">Status & prioritas</th>
                    <th scope="col">Kategori & Departemen</th>
                    <th scope="col">Tanggal masuk</th>
                    <th scope="col">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <small class="dh-ticket-no"><?php echo e($ticket->ticket_no); ?></small>
                        <a class="dh-title-button d-inline-block" href="<?php echo e(route('citizen.reports.show', $ticket->id)); ?>"><?php echo e($ticket->title); ?></a>
                    </td>
                    <td>
                        <span class="dh-status dh-status-<?php echo e($ticket->status); ?>"><?php echo e($statusLabels[$ticket->status] ?? $ticket->status); ?></span>
                        <small class="dh-priority dh-priority-<?php echo e($ticket->priority); ?>"><i class="fas fa-circle" aria-hidden="true"></i> <?php echo e($priorityLabels[$ticket->priority] ?? $ticket->priority); ?></small>
                    </td>
                    <td>
                        <span class="dh-assignee"><?php echo e($ticket->department?->name ?? 'Umum'); ?></span>
                        <small class="dh-muted"><?php echo e(ucfirst($ticket->category)); ?></small>
                    </td>
                    <td class="text-nowrap">
                        <?php echo e($ticket->created_at->translatedFormat('d M Y')); ?>

                        <small class="dh-muted"><?php echo e($ticket->created_at->format('H:i')); ?> WIB</small>
                    </td>
                    <td>
                        <a class="dh-button dh-button-outline" href="<?php echo e(route('citizen.reports.show', $ticket->id)); ?>">Lihat detail <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5">
                        <div class="dh-empty">
                            <i class="fas fa-file-alt" aria-hidden="true"></i>
                            <h3>Belum Ada Laporan</h3>
                            <p>Anda belum membuat laporan apapun.</p>
                            <a class="dh-button mt-2" href="<?php echo e(route('citizen.reports.create')); ?>">Buat laporan pertama Anda</a>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="dh-pagination">
        <?php echo e($reports->links('pagination::bootstrap-5')); ?>

    </div>
</section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/citizen/reports/index.blade.php ENDPATH**/ ?>