<?php $__env->startSection('title', 'Manajemen Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.heading', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php if($errors->any()): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        <strong>Periksa kembali isian:</strong>
        <ul class="mb-0 mt-1">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form method="GET" action="<?php echo e(route('admin.users')); ?>" class="row g-2 align-items-end mb-3">
    <?php if(request()->filled('q')): ?>
        <input type="hidden" name="q" value="<?php echo e(request('q')); ?>">
    <?php endif; ?>
    <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1" for="filter-role">Filter Peran</label>
        <select id="filter-role" name="role" class="form-select form-select-sm">
            <option value="">Semua peran</option>
            <option value="admin" <?php if(request('role') === 'admin'): echo 'selected'; endif; ?>>Admin Kecamatan</option>
            <option value="department_head" <?php if(request('role') === 'department_head'): echo 'selected'; endif; ?>>Kepala Desa/Lurah</option>
            <option value="staff" <?php if(request('role') === 'staff'): echo 'selected'; endif; ?>>Perangkat Desa/Kelurahan</option>
            <option value="citizen" <?php if(request('role') === 'citizen'): echo 'selected'; endif; ?>>Warga / Masyarakat</option>
        </select>
    </div>
    <div class="col-md-5">
        <label class="form-label small fw-semibold mb-1" for="filter-dept">Filter Desa/Kelurahan</label>
        <select id="filter-dept" name="department_id" class="form-select form-select-sm">
            <option value="">Semua wilayah</option>
            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($dept->id); ?>" <?php if((string) request('department_id') === (string) $dept->id): echo 'selected'; endif; ?>><?php echo e($dept->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-primary flex-fill">Terapkan Filter</button>
        <?php if(request()->filled('role') || request()->filled('department_id')): ?>
            <a href="<?php echo e(route('admin.users', request()->only('q'))); ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        <?php endif; ?>
    </div>
</form>

<div class="users-card">
    <div class="users-card-header">
        <i class="fas fa-users"></i>
        <h3>Daftar Pengguna (<?php echo e($users->total()); ?> Total)</h3>
    </div>
    <div class="users-card-body">
        <?php if($users->count() > 0): ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 6%;">ID</th>
                            <th style="width: 24%;">Nama & Email</th>
                            <th style="width: 17%;">Peran</th>
                            <th style="width: 21%;">Desa/Kelurahan</th>
                            <th style="width: 12%;">Status</th>
                            <th style="width: 20%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $roleColors = [
                                'admin' => ['bg' => '#eff6ff', 'color' => '#1e3a8a', 'label' => 'Admin Kecamatan'],
                                'department_head' => ['bg' => '#fef3c7', 'color' => '#92400e', 'label' => 'Kepala Desa/Lurah'],
                                'staff' => ['bg' => '#e0f2fe', 'color' => '#0369a1', 'label' => 'Perangkat Desa'],
                                'citizen' => ['bg' => '#f0fdf4', 'color' => '#047857', 'label' => 'Warga'],
                            ];
                            $roleInfo = $roleColors[$user->role] ?? ['bg' => '#f8f9fa', 'color' => '#666', 'label' => ucfirst($user->role)];
                        ?>
                        <tr>
                            <td>
                                <span style="background: #eff6ff; color: #1e3a8a; padding: 0.25rem 0.65rem; border-radius: 10px; font-weight: 700; font-size: 0.8rem;">
                                    #<?php echo e($user->id); ?>

                                </span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.75rem;">
                                    <div style="width: 36px; height: 36px; background: linear-gradient(135deg, #0f2e5a 0%, #1d4ed8 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fbbf24; font-weight: 700; font-size: 0.9rem; flex-shrink: 0;">
                                        <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: var(--text-main);"><?php echo e($user->name); ?></div>
                                        <div style="font-size: 0.8rem; color: var(--text-subtle);"><?php echo e($user->email); ?></div>
                                        <?php if($user->position): ?>
                                            <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo e($user->position); ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="background: <?php echo e($roleInfo['bg']); ?>; color: <?php echo e($roleInfo['color']); ?>; padding: 0.35rem 0.75rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600; display: inline-block;">
                                    <?php echo e($roleInfo['label']); ?>

                                </span>
                            </td>
                            <td>
                                <span style="color: var(--text-muted); font-size: 0.9rem;">
                                    <?php echo e($user->department ? $user->department->name : 'Tingkat Kecamatan / Umum'); ?>

                                </span>
                            </td>
                            <td>
                                <?php if($user->is_active): ?>
                                    <span style="background: #f0fdf4; color: #047857; padding: 0.3rem 0.7rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        Aktif
                                    </span>
                                <?php else: ?>
                                    <span style="background: #fef2f2; color: #dc2626; padding: 0.3rem 0.7rem; border-radius: 12px; font-size: 0.8rem; font-weight: 600;">
                                        Nonaktif
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#viewUserModal<?php echo e($user->id); ?>" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editUserModal<?php echo e($user->id); ?>" title="Edit akun">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <?php if($user->id !== auth()->id()): ?>
                                        <form action="<?php echo e(route('admin.users.toggle_status', $user->id)); ?>" method="POST"
                                              data-confirm="<?php echo e($user->is_active ? 'Akun '.$user->name.' akan dinonaktifkan. Pengguna tidak akan bisa login sampai diaktifkan kembali.' : 'Akun '.$user->name.' akan diaktifkan kembali.'); ?>"
                                              data-confirm-title="<?php echo e($user->is_active ? 'Nonaktifkan akun?' : 'Aktifkan akun?'); ?>"
                                              data-confirm-label="<?php echo e($user->is_active ? 'Ya, nonaktifkan' : 'Ya, aktifkan'); ?>"
                                              data-confirm-tone="<?php echo e($user->is_active ? 'danger' : 'success'); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="btn btn-sm <?php echo e($user->is_active ? 'btn-outline-warning' : 'btn-outline-success'); ?>" title="<?php echo e($user->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>">
                                                <i class="fas <?php echo e($user->is_active ? 'fa-user-slash' : 'fa-user-check'); ?>"></i>
                                            </button>
                                        </form>
                                        <form action="<?php echo e(route('admin.users.delete', $user->id)); ?>" method="POST"
                                              data-confirm="Hapus akun <?php echo e($user->name); ?>? Akun yang sudah memiliki riwayat laporan/surat tidak dapat dihapus dan sebaiknya dinonaktifkan."
                                              data-confirm-title="Hapus akun?"
                                              data-confirm-label="Ya, hapus"
                                              data-confirm-tone="danger">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus akun">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <?php if($users->hasPages()): ?>
                <div class="d-flex justify-content-center mt-4">
                    <?php echo e($users->links()); ?>

                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <p>Belum ada pengguna yang cocok dengan filter</p>
                <p style="font-size: 0.9rem; color: #94a3b8; margin-top: 0.5rem;">Klik tombol "Tambah akun" untuk membuat akun perangkat desa atau admin baru.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?php echo e(route('admin.users.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="createUserModalLabel">Tambah Akun Pengguna / Perangkat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" required maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Peran</label>
                            <select name="role" class="form-select js-user-role" data-target="#createUserDeptWrap" required>
                                <option value="staff" <?php if(old('role', 'staff') === 'staff'): echo 'selected'; endif; ?>>Perangkat Desa/Kelurahan</option>
                                <option value="department_head" <?php if(old('role') === 'department_head'): echo 'selected'; endif; ?>>Kepala Desa/Lurah</option>
                                <option value="admin" <?php if(old('role') === 'admin'): echo 'selected'; endif; ?>>Admin Kecamatan</option>
                                <option value="citizen" <?php if(old('role') === 'citizen'): echo 'selected'; endif; ?>>Warga / Masyarakat</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="createUserDeptWrap">
                            <label class="form-label">Desa / Kelurahan</label>
                            <select name="department_id" class="form-select">
                                <option value="">— Pilih Desa / Kelurahan —</option>
                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($dept->id); ?>" <?php if((string) old('department_id') === (string) $dept->id): echo 'selected'; endif; ?>><?php echo e($dept->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="form-text">Wajib diisi untuk Kepala Desa/Lurah dan Perangkat Desa/Kelurahan.</div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jabatan (opsional)</label>
                            <input type="text" name="position" class="form-control" value="<?php echo e(old('position')); ?>" placeholder="Contoh: Sekdes / Kasi Pelayanan" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">NIP / NIAP (opsional)</label>
                            <input type="text" name="employee_id" class="form-control" value="<?php echo e(old('employee_id')); ?>" maxlength="50">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">No. HP/WA (opsional)</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone')); ?>" maxlength="30">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Kata Sandi</label>
                            <input type="password" name="password" class="form-control" required minlength="8">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Konfirmasi Kata Sandi</label>
                            <input type="password" name="password_confirmation" class="form-control" required minlength="8">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="createUserActive" checked>
                                <label class="form-check-label" for="createUserActive">Akun langsung aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View & Edit User Modals -->
<?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="modal fade" id="viewUserModal<?php echo e($user->id); ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Pengguna #<?php echo e($user->id); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Informasi Akun</h6>
                        <p class="mb-1"><strong>Nama:</strong> <?php echo e($user->name); ?></p>
                        <p class="mb-1"><strong>Email:</strong> <?php echo e($user->email); ?></p>
                        <p class="mb-1"><strong>No. HP/WA:</strong> <?php echo e($user->phone ?: '-'); ?></p>
                        <p class="mb-1"><strong>Jabatan:</strong> <?php echo e($user->position ?: '-'); ?></p>
                        <p class="mb-0"><strong>NIP/NIAP:</strong> <?php echo e($user->employee_id ?: '-'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold">Wilayah & Aktivitas</h6>
                        <p class="mb-1"><strong>Desa/Kelurahan:</strong> <?php echo e($user->department?->name ?? 'Tingkat Kecamatan / Umum'); ?></p>
                        <p class="mb-1"><strong>Status:</strong> <?php echo e($user->is_active ? 'Aktif' : 'Nonaktif'); ?></p>
                        <p class="mb-1"><strong>Terdaftar:</strong> <?php echo e($user->created_at?->translatedFormat('d F Y, H:i') ?? '-'); ?></p>
                        <p class="mb-0"><strong>Terakhir diperbarui:</strong> <?php echo e($user->updated_at?->translatedFormat('d F Y, H:i') ?? '-'); ?></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editUserModal<?php echo e($user->id); ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="<?php echo e(route('admin.users.update', $user->id)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="modal-header">
                    <h5 class="modal-title">Edit Akun — <?php echo e($user->name); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?php echo e($user->name); ?>" required maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo e($user->email); ?>" required maxlength="255">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Peran</label>
                            <select name="role" class="form-select js-user-role" data-target="#editUserDeptWrap<?php echo e($user->id); ?>" required>
                                <option value="staff" <?php if($user->role === 'staff'): echo 'selected'; endif; ?>>Perangkat Desa/Kelurahan</option>
                                <option value="department_head" <?php if($user->role === 'department_head'): echo 'selected'; endif; ?>>Kepala Desa/Lurah</option>
                                <option value="admin" <?php if($user->role === 'admin'): echo 'selected'; endif; ?>>Admin Kecamatan</option>
                                <option value="citizen" <?php if($user->role === 'citizen'): echo 'selected'; endif; ?>>Warga / Masyarakat</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="editUserDeptWrap<?php echo e($user->id); ?>">
                            <label class="form-label">Desa / Kelurahan</label>
                            <select name="department_id" class="form-select">
                                <option value="">— Pilih Desa / Kelurahan —</option>
                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($dept->id); ?>" <?php if((string) $user->department_id === (string) $dept->id): echo 'selected'; endif; ?>><?php echo e($dept->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jabatan (opsional)</label>
                            <input type="text" name="position" class="form-control" value="<?php echo e($user->position); ?>" maxlength="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">NIP / NIAP (opsional)</label>
                            <input type="text" name="employee_id" class="form-control" value="<?php echo e($user->employee_id); ?>" maxlength="50">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">No. HP/WA (opsional)</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo e($user->phone); ?>" maxlength="30">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kata Sandi Baru (kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-control" minlength="8" autocomplete="new-password">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editUserActive<?php echo e($user->id); ?>" <?php if($user->is_active): echo 'checked'; endif; ?>>
                                <label class="form-check-label" for="editUserActive<?php echo e($user->id); ?>">Akun aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function syncDeptField(select) {
        var wrap = document.querySelector(select.dataset.target);
        if (!wrap) return;
        var deptSelect = wrap.querySelector('select[name="department_id"]');
        var needsDept = select.value === 'staff' || select.value === 'department_head';
        wrap.style.opacity = needsDept ? '1' : '0.55';
        if (deptSelect) {
            deptSelect.required = needsDept;
            if (!needsDept) {
                deptSelect.value = '';
            }
        }
    }
    document.querySelectorAll('.js-user-role').forEach(function (select) {
        syncDeptField(select);
        select.addEventListener('change', function () {
            syncDeptField(select);
        });
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/admin/users.blade.php ENDPATH**/ ?>