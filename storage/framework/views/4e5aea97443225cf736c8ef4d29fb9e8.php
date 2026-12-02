<?php $__env->startSection('title', 'Ajukan Keluhan'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Clean & Minimalist Form Styling */
    .form-label {
        font-weight: 600;
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .dark .form-label {
        color: #e2e8f0 !important;
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid var(--card-border) !important;
        background-color: var(--bg-canvas) !important;
        color: var(--text-main) !important;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .form-control::placeholder, textarea::placeholder {
        color: var(--text-muted) !important;
        opacity: 0.8 !important;
    }

    .dark .form-control, .dark .form-select {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    .dark .form-control::placeholder, .dark textarea::placeholder {
        color: #94a3b8 !important;
        opacity: 1 !important;
        -webkit-text-fill-color: #94a3b8 !important;
    }

    .dark .form-select option {
        background-color: #1e293b !important;
        color: #f8fafc !important;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--brand-primary) !important;
        box-shadow: 0 0 0 3px rgba(183, 28, 28, 0.15) !important;
    }

    .dark .form-control:focus, .dark .form-select:focus {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.25) !important;
    }
    
    /* Neat File Upload Zone */
    .file-upload-wrapper {
        border: 2px dashed rgba(183, 28, 28, 0.3);
        background: rgba(183, 28, 28, 0.02);
        border-radius: 12px;
        padding: 2rem 1.5rem;
        text-align: center;
        transition: all 0.2s ease;
        cursor: pointer;
        position: relative;
    }
    .file-upload-wrapper:hover {
        background: rgba(183, 28, 28, 0.05);
        border-color: var(--brand-primary);
    }
    .dark .file-upload-wrapper {
        border: 2px dashed rgba(239, 68, 68, 0.4);
        background: rgba(239, 68, 68, 0.04);
    }
    .dark .file-upload-wrapper:hover {
        background: rgba(239, 68, 68, 0.08);
        border-color: #ef4444;
    }
    .dark .upload-content h6 {
        color: #f8fafc !important;
    }
    .dark .upload-content p {
        color: #94a3b8 !important;
    }
    .file-upload-input {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 10;
    }

    /* Neat Guide Card */
    .guide-card {
        position: sticky;
        top: 68px;
        border-radius: 16px;
        border: 1px solid var(--card-border);
        background: var(--card-bg);
    }

    .dark .guide-card {
        background-color: #1e293b !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
    }
    
    .guide-list li {
        margin-bottom: 1rem;
        color: var(--text-muted);
        font-size: 0.9rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }

    .dark .guide-list li {
        color: #cbd5e1 !important;
    }

    .dark .guide-list li strong {
        color: #f8fafc !important;
    }

    .guide-list i {
        color: var(--brand-primary);
        margin-top: 0.25rem;
    }

    .dark .guide-list i {
        color: #f87171 !important;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="page-header-modern d-flex justify-content-between align-items-center">
            <div>
                <h1>Ajukan Keluhan Baru</h1>
                <p>Sampaikan keluhan Anda terkait pelayanan secara objektif.</p>
            </div>
            <a href="<?php echo e(route('citizen.dashboard')); ?>" class="btn btn-header-back d-none d-md-flex align-items-center rounded-pill px-3 py-1">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <form action="<?php echo e(route('citizen.complaints.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    
                    <h5 class="fw-bold mb-4 pb-3 border-bottom text-primary-emphasis" style="color: var(--brand-primary) !important;">
                        <i class="fas fa-exclamation-triangle me-2"></i>Formulir Keluhan
                    </h5>
                    
                    <div class="mb-4">
                        <label for="title" class="form-label">Judul Keluhan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="title" name="title" value="<?php echo e(old('title')); ?>" placeholder="Contoh: Pelayanan lambat di kelurahan" required>
                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="category" name="category" required>
                                <option value="" disabled selected>Pilih Kategori...</option>
                                <option value="Pelayanan Publik" <?php echo e(old('category') == 'Pelayanan Publik' ? 'selected' : ''); ?>>Pelayanan Publik</option>
                                <option value="Birokrasi" <?php echo e(old('category') == 'Birokrasi' ? 'selected' : ''); ?>>Birokrasi</option>
                                <option value="Korupsi" <?php echo e(old('category') == 'Korupsi' ? 'selected' : ''); ?>>Korupsi</option>
                                <option value="Diskriminasi" <?php echo e(old('category') == 'Diskriminasi' ? 'selected' : ''); ?>>Diskriminasi</option>
                                <option value="Pelanggaran Hukum" <?php echo e(old('category') == 'Pelanggaran Hukum' ? 'selected' : ''); ?>>Pelanggaran Hukum</option>
                                <option value="Lainnya" <?php echo e(old('category') == 'Lainnya' ? 'selected' : ''); ?>>Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="priority" class="form-label">Prioritas <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="priority" name="priority" required>
                                <option value="" disabled selected>Pilih Tingkat Urgensi...</option>
                                <option value="low" <?php echo e(old('priority') == 'low' ? 'selected' : ''); ?>>Rendah</option>
                                <option value="medium" <?php echo e(old('priority') == 'medium' ? 'selected' : ''); ?>>Sedang</option>
                                <option value="high" <?php echo e(old('priority') == 'high' ? 'selected' : ''); ?>>Tinggi</option>
                                <option value="urgent" <?php echo e(old('priority') == 'urgent' ? 'selected' : ''); ?>>Mendesak</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="department_id" class="form-label">Instansi Terkait <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['department_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="department_id" name="department_id" required>
                                <option value="" disabled selected>Pilih Instansi...</option>
                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($department->id); ?>" <?php echo e(old('department_id') == $department->id ? 'selected' : ''); ?>>
                                        <?php echo e($department->name); ?> (<?php echo e($department->code); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="location" class="form-label">Lokasi Kejadian</label>
                            <input type="text" class="form-control <?php $__errorArgs = ['location'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="location" name="location" value="<?php echo e(old('location')); ?>" placeholder="Detail lokasi, instansi, atau alamat">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label">Deskripsi Keluhan <span class="text-danger">*</span></label>
                        <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                  id="description" name="description" placeholder="Jelaskan secara kronologis keluhan Anda, pihak yang terlibat, dan dampak yang dirasakan..." 
                                  style="height: 120px; resize: vertical;" required><?php echo e(old('description')); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Lampiran Bukti (Opsional)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" class="file-upload-input <?php $__errorArgs = ['attachments.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="attachments" name="attachments[]" multiple 
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            <div class="upload-content">
                                <i class="fas fa-cloud-upload-alt mb-2 fs-3" style="color: var(--brand-primary);"></i>
                                <h6 class="fw-bold mb-1">Unggah Berkas Pendukung</h6>
                                <p class="text-muted small mb-0">Klik atau tarik berkas ke area ini (Maks. 5MB per berkas)</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-5">
                        <a href="<?php echo e(route('citizen.dashboard')); ?>" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">
                            Ajukan Keluhan <i class="fas fa-paper-plane ms-2"></i>
                        </button>
                    </div>
                    
                </div>
            </div>
        </form>
    </div>

    <div class="col-lg-4">
        <div class="guide-card p-4 shadow-sm">
            <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--brand-primary);">
                <i class="fas fa-lightbulb me-2"></i>Panduan Keluhan
            </h6>
            <ul class="list-unstyled guide-list mb-0">
                <li>
                    <i class="fas fa-check-circle"></i>
                    <div><strong>Faktual:</strong> Sampaikan fakta yang benar, jujur, dan dapat diverifikasi.</div>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <div><strong>Objektif:</strong> Hindari emosi berlebihan. Sampaikan secara jelas dan kronologis.</div>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <div><strong>Rahasia & Aman:</strong> Identitas Anda dilindungi dan ditangani sesuai ketentuan perlindungan data.</div>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <div><strong>Spesifik:</strong> Sebutkan waktu, tempat kejadian, dan pihak terkait agar mudah ditelusuri.</div>
                </li>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.querySelector('.file-upload-input');
        const uploadText = document.querySelector('.upload-content h6');
        const uploadIcon = document.querySelector('.upload-content i');
        
        if(fileInput && uploadText) {
            fileInput.addEventListener('change', function() {
                if(this.files && this.files.length > 0) {
                    uploadText.textContent = this.files.length + " Berkas Dipilih";
                    uploadText.classList.add('text-success');
                    uploadIcon.className = 'fas fa-check-circle text-success mb-2 fs-3';
                } else {
                    uploadText.textContent = "Unggah Berkas Pendukung";
                    uploadText.classList.remove('text-success');
                    uploadIcon.className = 'fas fa-cloud-upload-alt mb-2 fs-3';
                    uploadIcon.style.color = 'var(--brand-primary)';
                }
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/citizen/complaints/create.blade.php ENDPATH**/ ?>