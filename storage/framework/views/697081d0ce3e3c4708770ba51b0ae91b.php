<?php $__env->startSection('title', 'Pengajuan Surat Pengantar'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.heading', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Total Permohonan</div>
            <div class="fs-3 fw-bold"><?php echo e($summary['total']); ?></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Menunggu Verifikasi</div>
            <div class="fs-3 fw-bold text-warning"><?php echo e($summary['diajukan']); ?></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Siap / Proses TTE</div>
            <div class="fs-3 fw-bold text-primary"><?php echo e($summary['siap_tte'] + $summary['diverifikasi_desa']); ?></div>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="small text-muted">Selesai (Ber-TTE)</div>
            <div class="fs-3 fw-bold text-success"><?php echo e($summary['selesai']); ?></div>
        </div></div>
    </div>
</div>

<form method="GET" action="<?php echo e(route('admin.letters')); ?>" class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Cari Tiket / Pemohon</label>
                <input type="search" name="q" value="<?php echo e(request('q')); ?>" class="form-control form-control-sm" placeholder="LTR-... atau nama pemohon">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Jenis Surat</label>
                <select name="letter_type" class="form-select form-select-sm">
                    <option value="">Semua jenis</option>
                    <?php $__currentLoopData = \App\Models\LetterRequest::TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php if(request('letter_type') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua status</option>
                    <?php $__currentLoopData = \App\Models\LetterRequest::STATUS_LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Desa/Kelurahan</label>
                <select name="department_id" class="form-select form-select-sm">
                    <option value="">Semua wilayah</option>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($dept->id); ?>" <?php if((string) request('department_id') === (string) $dept->id): echo 'selected'; endif; ?>><?php echo e($dept->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary flex-fill">Filter</button>
                <a href="<?php echo e(route('admin.letters')); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <?php if($letters->count() > 0): ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tiket</th>
                            <th>Jenis Surat</th>
                            <th>Pemohon</th>
                            <th>Desa / Kelurahan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $letters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $letter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><span class="font-monospace fw-semibold"><?php echo e($letter->ticket_no); ?></span></td>
                                <td><?php echo e(\App\Models\LetterRequest::TYPE_SHORT_LABELS[$letter->letter_type] ?? $letter->letter_type); ?></td>
                                <td><?php echo e($letter->applicant_name); ?></td>
                                <td><?php echo e($letter->department?->name ?? '-'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e(\App\Models\LetterRequest::statusBadgeColor($letter->status)); ?>">
                                        <?php echo e(\App\Models\LetterRequest::statusLabel($letter->status)); ?>

                                    </span>
                                </td>
                                <td class="small text-muted"><?php echo e($letter->created_at?->translatedFormat('d M Y, H:i')); ?></td>
                                <td>
                                    <a href="<?php echo e(route('admin.letters.show', $letter->id)); ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-folder-open me-1"></i> Kelola
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3"><?php echo e($letters->links()); ?></div>
        <?php else: ?>
            <div class="text-center py-5 text-muted">
                <i class="fas fa-envelope-open-text fa-2x mb-2 opacity-50"></i>
                <p class="mb-0">Belum ada pengajuan surat pengantar.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/admin/letters/index.blade.php ENDPATH**/ ?>