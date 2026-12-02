<?php $__env->startSection('title', 'Laporan Admin'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.heading', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<!-- Reports Container -->
<div class="card border-0 shadow-sm rounded-4 mb-4" style="overflow: visible !important;">
    <div class="card-header bg-white py-4 px-4 d-flex justify-content-between align-items-center border-bottom-0 rounded-top-4">
        <h5 class="m-0 fw-bold text-dark"><i class="fas fa-list me-2 text-muted"></i>Daftar Laporan Masuk</h5>
        <span class="badge bg-light text-dark border rounded-pill px-3 py-2 shadow-sm fw-semibold" style="font-size: 0.85rem;"><?php echo e($reports->total()); ?> Total Laporan</span>
    </div>
    
    <div class="card-body p-4 bg-light rounded-bottom-4" style="overflow: visible !important; padding-bottom: 2rem !important;">
        <form method="GET" action="<?php echo e(route('admin.reports')); ?>" class="card card-body border-0 shadow-sm mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-lg-3"><label class="form-label" for="filter-q">Kata kunci</label><input id="filter-q" class="form-control" name="q" value="<?php echo e(request('q')); ?>" placeholder="Judul / nomor tiket"></div>
                <div class="col-md-6 col-lg-2"><label class="form-label" for="filter-status">Status</label><select id="filter-status" class="form-select" name="status"><option value="">Semua status</option><?php $__currentLoopData = \App\Models\Report::STATUS_LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if(request('status') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="col-md-6 col-lg-2"><label class="form-label" for="filter-priority">Prioritas</label><select id="filter-priority" class="form-select" name="priority"><option value="">Semua prioritas</option><?php $__currentLoopData = \App\Models\Report::PRIORITY_LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($key); ?>" <?php if(request('priority') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="col-md-6 col-lg-2"><label class="form-label" for="filter-department">Wilayah</label><select id="filter-department" class="form-select" name="department_id"><option value="">Semua wilayah</option><?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($dept->id); ?>" <?php if((string)request('department_id') === (string)$dept->id): echo 'selected'; endif; ?>><?php echo e($dept->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="col-md-6 col-lg-1"><label class="form-label" for="date-from">Dari</label><input id="date-from" class="form-control" type="date" name="date_from" value="<?php echo e(request('date_from')); ?>"></div>
                <div class="col-md-6 col-lg-1"><label class="form-label" for="date-to">Sampai</label><input id="date-to" class="form-control" type="date" name="date_to" value="<?php echo e(request('date_to')); ?>"></div>
                <div class="col-md-6 col-lg-1 d-flex gap-2"><button class="btn btn-primary flex-grow-1">Filter</button><a class="btn btn-outline-secondary" href="<?php echo e(route('admin.reports')); ?>" title="Reset filter"><i class="fas fa-rotate-left"></i></a></div>
            </div>
        </form>
        <div class="reports-list">
            <?php $__empty_1 = true; $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card report-card border-0 mb-3 rounded-4 shadow-sm bg-white overflow-visible" style="position: relative;">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <!-- User & Ticket -->
                        <div class="col-md-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 border border-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 48px; height: 48px; font-weight: bold; font-size: 1.2rem;">
                                    <?php echo e(substr($report->user ? $report->user->name : 'N', 0, 1)); ?>

                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold text-dark"><?php echo e($report->user ? $report->user->name : ($report->reporter_name ?? 'Pelapor tamu')); ?></h6>
                                    <div class="text-muted small mb-1"><i class="fas fa-clock me-1 text-primary opacity-50"></i><?php echo e($report->created_at->translatedFormat('d M Y, H:i')); ?></div>
                                    <small class="text-primary fw-bold" style="font-family: monospace; background: var(--bs-primary-bg-subtle, #cfe2ff); padding: 2px 6px; border-radius: 4px; border: 1px solid var(--bs-primary-border-subtle, #b6d4fe);"><?php echo e($report->ticket_no); ?></small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Report Details -->
                        <div class="col-md-4 mt-3 mt-md-0 px-md-3 border-start border-end border-light">
                            <h6 class="mb-2 fw-bold text-dark"><?php echo e($report->title); ?></h6>
                            <div class="d-flex flex-wrap gap-2">
                                <?php
                                    $priorityColor = 'text-secondary';
                                    if ($report->priority === 'urgent') $priorityColor = 'text-danger';
                                    elseif ($report->priority === 'high') $priorityColor = 'text-warning';
                                    elseif ($report->priority === 'medium') $priorityColor = 'text-info';
                                    elseif ($report->priority === 'low') $priorityColor = 'text-success';
                                ?>
                                <span class="badge bg-light text-secondary border"><i class="fas fa-exclamation-circle me-1 <?php echo e($priorityColor); ?> opacity-75"></i> Prioritas <?php echo e(\App\Models\Report::priorityLabel($report->priority)); ?></span>
                                <?php if($report->department): ?>
                                <span class="badge bg-light text-secondary border"><i class="fas fa-building me-1 text-primary opacity-75"></i><?php echo e($report->department->name); ?></span>
                                <?php endif; ?>
                                <span class="badge bg-light text-secondary border"><i class="fas fa-tag me-1 text-success opacity-75"></i><?php echo e($report->category); ?></span>
                            </div>
                        </div>
                        
                        <!-- Status -->
                        <div class="col-md-2 mt-3 mt-md-0 text-md-center">
                            <div class="text-muted small mb-2 fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.7rem;">Status</div>
                            <?php
                                $statusColor = 'secondary';
                                $iconClass = 'fa-circle';
                                if(in_array($report->status, ['resolved', 'closed'])) { $statusColor = 'success'; $iconClass = 'fa-check-circle'; }
                                elseif(in_array($report->status, ['rejected', 'needs_revision'])) { $statusColor = 'danger'; $iconClass = 'fa-times-circle'; }
                                elseif(in_array($report->status, ['in_progress', 'reviewed', 'assigned'])) { $statusColor = 'info'; }
                                elseif(in_array($report->status, ['submitted', 'pending', 'awaiting_info'])) { $statusColor = 'warning'; }
                            ?>
                            <span class="badge bg-white text-dark border border-secondary-subtle rounded-pill px-3 py-2 shadow-sm">
                                <i class="fas <?php echo e($iconClass); ?> me-1 text-<?php echo e($statusColor); ?>"></i> <?php echo e(\App\Models\Report::statusLabel($report->status)); ?>

                            </span>
                        </div>
                        
                        <!-- Actions -->
                        <div class="col-md-3 mt-3 mt-md-0 text-md-end">
                            <div class="d-flex justify-content-md-end align-items-center gap-2 mb-2">
                                <button type="button" class="btn btn-sm btn-light text-primary rounded-pill px-3 border shadow-sm btn-hover-elevate" data-bs-toggle="modal" data-bs-target="#viewReportModal<?php echo e($report->id); ?>" title="Lihat Detail">
                                    <i class="fas fa-eye me-1 opacity-75"></i> Detail
                                </button>
                                
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light rounded-circle border shadow-sm btn-hover-elevate d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" style="width: 32px; height: 32px;">
                                        <i class="fas fa-ellipsis-v text-secondary"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="border-radius: 12px; padding: 8px; margin-top: 8px;">
                                        <?php if($report->attachments && count($report->attachments) > 0): ?>
                                        <li><a class="dropdown-item rounded-3 py-2" href="<?php echo e(route('files.view', ['report', $report->id])); ?>"><i class="fas fa-paperclip text-info opacity-75 me-2"></i> Lihat File</a></li>
                                        <?php endif; ?>
                                        <li><a class="dropdown-item rounded-3 py-2" href="<?php echo e(route('admin.reports.download', $report->id)); ?>"><i class="fas fa-download text-primary opacity-75 me-2"></i> Download PDF</a></li>
                                        <li><a class="dropdown-item rounded-3 py-2" href="<?php echo e(route('admin.reports.edit', $report->id)); ?>"><i class="fas fa-edit text-warning text-dark opacity-75 me-2"></i> Edit Laporan</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="<?php echo e(route('admin.reports.delete', $report->id)); ?>" method="POST" data-confirm="Laporan ini akan dihapus. Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus laporan ini?" data-confirm-label="Ya, hapus laporan" data-confirm-tone="danger">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="dropdown-item rounded-3 py-2 text-danger"><i class="fas fa-trash text-danger opacity-75 me-2"></i> Hapus</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-md-end">
                                
                                <?php if (isset($component)) { $__componentOriginaldc09e3e7c689e2a3b0d6698f171247f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldc09e3e7c689e2a3b0d6698f171247f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.workflow-buttons','data' => ['report' => $report,'user' => auth()->user(),'staffList' => $staffList]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('workflow-buttons'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['report' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($report),'user' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(auth()->user()),'staffList' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($staffList)]); ?>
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
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                <div class="card-body py-5 text-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3 mx-auto" style="width: 80px; height: 80px;">
                        <i class="fas fa-inbox fa-3x text-muted opacity-50"></i>
                    </div>
                    <h6 class="text-muted fw-bold">Tidak ada laporan saat ini</h6>
                    <p class="text-muted small mb-0">Laporan yang masuk dari masyarakat akan muncul di sini</p>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if($reports->hasPages()): ?>
            <div class="d-flex justify-content-center mt-4">
                <?php echo e($reports->links()); ?>

            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('modals'); ?>
<!-- View Report Modals -->
<?php $__currentLoopData = $reports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="modal fade" id="viewReportModal<?php echo e($report->id); ?>" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header bg-white border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                    <i class="fas fa-file-alt text-primary me-2"></i>
                    Detail Laporan <span class="text-muted ms-2 fs-6">#<?php echo e($report->ticket_no); ?></span>
                </h5>
                <button type="button" class="btn-close bg-light rounded-circle p-2" data-bs-dismiss="modal" style="box-shadow: none;"></button>
            </div>
            <div class="modal-body p-4 bg-light bg-opacity-50">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 pb-3 border-bottom">
                            <div class="d-flex align-items-center mb-3 mb-md-0">
                                <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 56px; height: 56px; font-size: 1.5rem; font-weight: bold;">
                                    <?php echo e(substr($report->user ? $report->user->name : 'N', 0, 1)); ?>

                                </div>
                                <div>
                                    <h5 class="mb-1 fw-bold text-dark"><?php echo e($report->user ? $report->user->name : ($report->reporter_name ?? 'Pelapor tamu')); ?></h5>
                                    <div class="text-muted small d-flex flex-wrap align-items-center gap-2">
                                        <span><i class="fas fa-envelope me-1"></i><?php echo e($report->user ? $report->user->email : ($report->reporter_email ?? '-')); ?></span>
                                        <span class="d-none d-md-inline">•</span>
                                        <span><i class="fas fa-calendar-alt me-1"></i><?php echo e($report->created_at->translatedFormat('d F Y, H:i')); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-md-end">
                                <span class="badge bg-<?php echo e(in_array($report->status, ['submitted', 'pending']) ? 'warning' : ($report->status == 'resolved' ? 'success' : 'info')); ?> bg-opacity-10 text-<?php echo e(in_array($report->status, ['submitted', 'pending']) ? 'warning' : ($report->status == 'resolved' ? 'success' : 'info')); ?> rounded-pill px-3 py-2 mb-2 border border-<?php echo e(in_array($report->status, ['submitted', 'pending']) ? 'warning' : ($report->status == 'resolved' ? 'success' : 'info')); ?>-subtle shadow-sm d-inline-flex align-items-center">
                                    <i class="fas fa-circle me-2" style="font-size: 0.4rem;"></i> <?php echo e(\App\Models\Report::statusLabel($report->status)); ?>

                                </span><br>
                                <span class="badge bg-<?php echo e($report->priority == 'urgent' ? 'danger' : ($report->priority == 'high' ? 'warning' : ($report->priority == 'medium' ? 'info' : 'secondary'))); ?> bg-opacity-10 text-<?php echo e($report->priority == 'urgent' ? 'danger' : ($report->priority == 'high' ? 'warning' : ($report->priority == 'medium' ? 'info' : 'secondary'))); ?> rounded-pill px-3 py-1 border border-<?php echo e($report->priority == 'urgent' ? 'danger' : ($report->priority == 'high' ? 'warning' : ($report->priority == 'medium' ? 'info' : 'secondary'))); ?>-subtle">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Prioritas <?php echo e(\App\Models\Report::priorityLabel($report->priority)); ?>

                                </span>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h4 class="fw-bold mb-3 text-dark"><?php echo e($report->title); ?></h4>
                            <div class="p-3 bg-light rounded-3 text-dark border" style="line-height: 1.6; white-space: pre-line;">
                                <?php echo e($report->description); ?>

                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 h-100 bg-white">
                                    <div class="text-muted small mb-2 text-uppercase fw-bold" style="letter-spacing: 0.5px;">Kategori & Departemen</div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="bg-success-subtle text-success rounded-circle p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;"><i class="fas fa-tag"></i></div>
                                        <span class="fw-bold text-dark"><?php echo e($report->category); ?></span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info-subtle text-info rounded-circle p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;"><i class="fas fa-building"></i></div>
                                        <span class="fw-bold text-dark"><?php echo e($report->department ? $report->department->name : 'Tidak ada departemen'); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 h-100 bg-white">
                                    <div class="text-muted small mb-2 text-uppercase fw-bold" style="letter-spacing: 0.5px;">Lokasi Kejadian</div>
                                    <div class="d-flex align-items-start">
                                        <div class="bg-danger-subtle text-danger rounded-circle p-2 me-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px;"><i class="fas fa-map-marker-alt"></i></div>
                                        <span class="fw-bold text-dark mt-1"><?php echo e($report->location ?? 'Tidak disebutkan'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if($report->assignedUser): ?>
                <div class="card border-0 shadow-sm rounded-4 mb-4 bg-primary-subtle bg-opacity-10 border border-primary-subtle">
                    <div class="card-body p-3 d-flex align-items-center flex-wrap gap-3">
                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm flex-shrink-0" style="width: 48px; height: 48px;">
                            <i class="fas fa-user-tie text-primary fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-primary small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Ditugaskan kepada (Staff)</div>
                            <h6 class="fw-bold text-dark mb-0"><?php echo e($report->assignedUser->name); ?></h6>
                        </div>
                        <div>
                            <a href="mailto:<?php echo e($report->assignedUser->email); ?>" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="fas fa-envelope me-2"></i>Hubungi Staff</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if($report->status === 'awaiting_info' && $report->info_request): ?>
                <div class="alert alert-warning rounded-4 border-0 shadow-sm mb-4 d-flex align-items-start">
                    <div class="bg-white text-warning rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0 shadow-sm" style="width: 40px; height: 40px;">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <div>
                        <h6 class="alert-heading fw-bold mb-1">Menunggu Data dari Pelapor</h6>
                        <p class="mb-0 text-dark"><?php echo e($report->info_request); ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($report->rejection_reason): ?>
                <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4 d-flex align-items-start">
                    <div class="bg-white text-danger rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0 shadow-sm" style="width: 40px; height: 40px;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <h6 class="alert-heading fw-bold mb-1">Catatan Penolakan / Revisi</h6>
                        <p class="mb-0 text-dark"><?php echo e($report->rejection_reason); ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($report->attachments && count($report->attachments) > 0): ?>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 text-dark d-flex align-items-center">
                            <i class="fas fa-paperclip me-2 text-primary"></i>Lampiran File <span class="badge bg-secondary ms-2 rounded-pill"><?php echo e(count($report->attachments)); ?></span>
                        </h6>
                        <div class="row g-2 mb-3">
                            <?php $__currentLoopData = $report->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-sm-6 col-md-4">
                                <div class="border rounded-3 p-2 d-flex align-items-center bg-white shadow-sm h-100 transition-all hover-translate-y">
                                    <div class="bg-light rounded p-2 me-2">
                                        <i class="fas fa-file-alt text-primary fs-4"></i>
                                    </div>
                                    <div class="text-truncate small fw-bold text-dark" title="<?php echo e(basename($attachment)); ?>">
                                        <?php echo e(basename($attachment)); ?>

                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <a href="<?php echo e(route('files.view', ['report', $report->id])); ?>" class="btn btn-outline-primary w-100 rounded-pill fw-bold border-2">
                            <i class="fas fa-external-link-alt me-2"></i>Buka Viewer File
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer border-top px-4 py-3 bg-white">
                <button type="button" class="btn btn-light rounded-pill px-4 fw-bold border shadow-sm" data-bs-dismiss="modal">Tutup</button>
                <?php if(in_array($report->status, ['submitted'])): ?>
                    <a href="<?php echo e(route('admin.reports.edit', $report->id)); ?>" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="fas fa-edit me-2"></i>Tindak Lanjut
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopPush(); ?>

<style>
    .report-card {
        z-index: 1;
    }
    .report-card:hover, .report-card:focus-within {
        z-index: 1050 !important;
    }
    .btn-hover-elevate {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .btn-hover-elevate:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1) !important;
    }
    .transition-all {
        transition: all 0.2s ease;
    }
    .hover-translate-y:hover {
        transform: translateY(-2px);
        border-color: var(--bs-primary) !important;
    }
    .w-20px {
        width: 20px;
        text-align: center;
    }
    
    /* Fix transparent modal issue */
    .modal-content {
        background: #ffffff !important;
    }
    .dark .modal-content {
        background: #1e293b !important;
    }
    .modal-content .card {
        background: #ffffff !important;
    }
    .dark .modal-content .card {
        background: #0f172a !important;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/admin/reports.blade.php ENDPATH**/ ?>