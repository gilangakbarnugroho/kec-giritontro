<?php $__env->startSection('title', 'Keluhan Admin'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.heading', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<!-- Complaints Table -->
<div class="complaints-card">
    <div class="complaints-card-header">
        <i class="fas fa-list"></i>
        <h3>Daftar Keluhan (<?php echo e($complaints->total()); ?> Total)</h3>
    </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Judul</th>
                                <th>Pengguna</th>
                                <th>Departemen</th>
                                <th>Status</th>
                                <th>Prioritas</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($complaint->id); ?></td>
                                <td>
                                    <strong><?php echo e($complaint->title); ?></strong>
                                    <br>
                                    <small class="text-muted"><?php echo e($complaint->description); ?></small>
                                </td>
                                <td><?php echo e($complaint->user ? $complaint->user->name : ($complaint->reporter_name ?? 'Pelapor tamu')); ?></td>
                                <td><?php echo e($complaint->department ? $complaint->department->name : 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($complaint->status == 'pending' ? 'warning' : ($complaint->status == 'resolved' ? 'success' : 'info')); ?>">
                                        <?php echo e(\App\Models\Report::statusLabel($complaint->status)); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($complaint->priority == 'urgent' ? 'danger' : ($complaint->priority == 'high' ? 'warning' : ($complaint->priority == 'medium' ? 'info' : 'secondary'))); ?>">
                                        <?php echo e(\App\Models\Report::priorityLabel($complaint->priority)); ?>

                                    </span>
                                </td>
                                <td><?php echo e($complaint->created_at->format('d/m/Y H:i')); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewComplaintModal<?php echo e($complaint->id); ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <?php if($complaint->status == 'pending'): ?>
                                        <form action="<?php echo e(route('admin.complaints.confirm', $complaint->id)); ?>" method="POST" style="display:inline-block;">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Konfirmasi">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#assignComplaintModal<?php echo e($complaint->id); ?>" title="Assign ke Staff">
                                            <i class="fas fa-user-plus"></i>
                                        </button>
                                        <?php endif; ?>
                                        <a href="<?php echo e(route('admin.complaints.edit', $complaint->id)); ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?php echo e(route('admin.complaints.delete', $complaint->id)); ?>" method="POST" style="display:inline-block;" data-confirm="Keluhan ini akan dihapus. Tindakan ini tidak dapat dibatalkan." data-confirm-title="Hapus keluhan ini?" data-confirm-label="Ya, hapus keluhan" data-confirm-tone="danger">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada keluhan</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    <?php echo e($complaints->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Complaint Modals -->
<?php $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="modal fade" id="viewComplaintModal<?php echo e($complaint->id); ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Keluhan #<?php echo e($complaint->id); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informasi Keluhan</h6>
                        <p><strong>Judul:</strong> <?php echo e($complaint->title); ?></p>
                        <p><strong>Kategori:</strong> <?php echo e($complaint->category); ?></p>
                        <p><strong>Prioritas:</strong> 
                            <span class="badge bg-<?php echo e($complaint->priority == 'urgent' ? 'danger' : ($complaint->priority == 'high' ? 'warning' : ($complaint->priority == 'medium' ? 'info' : 'secondary'))); ?>">
                                <?php echo e(\App\Models\Report::priorityLabel($complaint->priority)); ?>

                            </span>
                        </p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-<?php echo e($complaint->status == 'pending' ? 'warning' : ($complaint->status == 'resolved' ? 'success' : 'info')); ?>">
                                <?php echo e(\App\Models\Report::statusLabel($complaint->status)); ?>

                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>Informasi Pengguna</h6>
                        <p><strong>Nama:</strong> <?php echo e($complaint->user ? $complaint->user->name : ($complaint->reporter_name ?? 'Pelapor tamu')); ?></p>
                        <p><strong>Email:</strong> <?php echo e($complaint->user ? $complaint->user->email : ($complaint->reporter_email ?? '-')); ?></p>
                        <p><strong>HP/WhatsApp:</strong> <?php echo e($complaint->reporter_phone ?? ($complaint->user->phone ?? '-')); ?></p>
                        <p><strong>Departemen:</strong> <?php echo e($complaint->department ? $complaint->department->name : 'N/A'); ?></p>
                        <p><strong>Lokasi:</strong> <?php echo e($complaint->location ?? 'Tidak disebutkan'); ?></p>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Deskripsi</h6>
                        <p><?php echo e($complaint->description); ?></p>
                    </div>
                </div>
                <?php if($complaint->assignedUser): ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Ditugaskan ke:</h6>
                        <p><?php echo e($complaint->assignedUser->name); ?> (<?php echo e($complaint->assignedUser->email); ?>)</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<!-- Assign Complaint Modal -->
<?php $__currentLoopData = $complaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="modal fade" id="assignComplaintModal<?php echo e($complaint->id); ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tugaskan Keluhan #<?php echo e($complaint->id); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('admin.complaints.assign', $complaint->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="assigned_to_<?php echo e($complaint->id); ?>" class="form-label">Pilih Staff</label>
                        <select class="form-select" id="assigned_to_<?php echo e($complaint->id); ?>" name="assigned_to" required>
                            <option value="">-- Pilih Staff --</option>
                            <?php $__currentLoopData = \App\Models\User::where('role', 'staff')->where('is_active', true)->where('department_id', $complaint->department_id)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($staff->id); ?>"><?php echo e($staff->name); ?> (<?php echo e($staff->email); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Tugaskan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/admin/complaints.blade.php ENDPATH**/ ?>