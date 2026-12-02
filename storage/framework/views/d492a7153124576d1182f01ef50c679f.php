<?php $__env->startSection('title', 'Edit Profil'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .profile-wrap {
        max-width: 900px;
        margin: 0 auto;
        padding-bottom: 4rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    
    /* Gradient Header */
    .edit-header-clean {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2rem;
        padding: 2.5rem;
        border-radius: 12px;
        background-color: #0f2e5a;
        background-image: 
            url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 100' preserveAspectRatio='none'%3E%3Cpath d='M200,0 L200,100 L30,100 C130,100 80,0 160,0 Z' fill='%231e3a8a'/%3E%3C/svg%3E"),
            linear-gradient(115deg, transparent 35%, rgba(0,0,0,0.1) 36%, rgba(0,0,0,0.1) 55%, transparent 56%),
            linear-gradient(65deg, rgba(255,255,255,0.05) 25%, transparent 26%, transparent 65%, rgba(0,0,0,0.1) 66%),
            linear-gradient(135deg, #0f2e5a 0%, #1e3a8a 50%, #172554 100%);
        background-position: right center, center, center, center;
        background-size: 35% 100%, cover, cover, cover;
        background-repeat: no-repeat;
        border: none;
        border-bottom: 4px solid #c9932c;
        box-shadow: 0 8px 25px -8px rgba(15, 46, 90, 0.35);
        flex-wrap: wrap;
        gap: 1.5rem;
        position: relative;
        overflow: hidden;
        color: #ffffff;
    }
    
    .edit-header-clean h1 {
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0;
        letter-spacing: -0.02em;
    }
    .edit-header-clean h1 i { color: #ffffff; }
    
    .edit-header-clean .btn-outline-clean {
        background: #ffffff;
        color: #000000;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .edit-header-clean .btn-outline-clean:hover {
        background: #f8fafc;
        color: #000000;
        transform: translateY(-2px);
    }
    
    .btn-clean {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 1.5rem;
        border-radius: 100px;
        font-size: 0.95rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }
    .btn-outline-clean {
        background: transparent;
        color: #000000;
        border: 2px solid #000000;
    }
    .btn-outline-clean:hover { background: transparent; color: #000000; }
    
    .btn-primary-clean {
        background: #000000;
        color: #ffffff;
        border: 2px solid #000000;
    }
    .btn-primary-clean:hover { background: transparent; color: #000000; }
    
    .btn-danger-clean {
        background: transparent;
        color: #b71c1c;
        border: 2px solid #b71c1c;
    }
    .btn-danger-clean:hover { background: #b71c1c; color: #ffffff; }

    /* Card */
    .card-clean {
        background: transparent;
        border-radius: 24px;
        padding: 2.5rem;
        border: 2px solid #000000;
        box-shadow: none;
    }

    .card-header-clean {
        font-size: 1.25rem;
        font-weight: 700;
        color: #000000;
        margin-bottom: 2.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .card-header-clean i { color: #000000; }

    /* Forms */
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #000000;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #000000;
    }
    .form-section-title i { color: #000000; }

    .form-label-clean {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #000000;
        font-weight: 700;
        margin-bottom: 0.5rem;
        display: block;
    }

    .form-control-clean {
        width: 100%;
        border: 2px solid #000000;
        border-radius: 12px;
        padding: 0.8rem 1rem;
        background: transparent;
        color: #000000;
        font-family: inherit;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .form-control-clean:focus {
        outline: none;
        box-shadow: 4px 4px 0px #000000;
    }

    .form-control-clean::placeholder {
        color: rgba(0,0,0,0.4);
    }
    
    .invalid-feedback { color: #b71c1c; font-weight: 600; font-size: 0.85rem; margin-top: 0.5rem; }
    .text-danger { color: #b71c1c; }
    .text-muted-clean { color: #64748b; font-size: 0.85rem; margin-top: 0.5rem; display: block; font-weight: 500;}
    
    /* Avatar Dropzone */
    .avatar-dropzone-clean {
        border: 2px dashed #000000;
        border-radius: 20px;
        padding: 3rem 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    
    .avatar-dropzone-clean:hover, .avatar-dropzone-clean.dragover {
        background: rgba(0,0,0,0.02);
    }
    
    .avatar-preview-wrapper {
        position: relative;
        margin-bottom: 1.5rem;
        display: inline-block;
    }

    .avatar-clean {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background-color: transparent;
        color: #b71c1c; /* UG color is red */
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        font-weight: 700;
        object-fit: cover;
        border: 2px solid #000000;
        flex-shrink: 0;
    }
    
    .avatar-edit-indicator {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #ffffff;
        border: 2px solid #000000;
        color: #000000;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    
    .form-actions-clean {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        padding-top: 2rem;
        border-top: 2px solid #000000;
        margin-top: 2rem;
    }

    @media (max-width: 768px) {
        .edit-header-clean {
            flex-direction: column;
            text-align: center;
            justify-content: center;
        }
        .form-actions-clean {
            flex-direction: column;
        }
        .form-actions-clean .btn-clean {
            width: 100%;
            justify-content: center;
        }
    }
    
    /* Dark Mode Rules */
    html.dark .edit-header-clean,
    html.dark .card-clean,
    html.dark .btn-outline-clean,
    html.dark .form-section-title,
    html.dark .form-control-clean,
    html.dark .avatar-dropzone-clean,
    html.dark .avatar-clean,
    html.dark .avatar-edit-indicator,
    html.dark .form-actions-clean {
        border-color: #ffffff !important;
    }
    
    html.dark .card-header-clean,
    html.dark .card-header-clean i,
    html.dark .btn-outline-clean,
    html.dark .form-section-title,
    html.dark .form-section-title i,
    html.dark .form-label-clean,
    html.dark .form-control-clean,
    html.dark .avatar-edit-indicator,
    html.dark .text-muted-clean {
        color: #ffffff !important;
    }
    
    html.dark .btn-outline-clean:hover { background: rgba(255,255,255,0.1); }
    html.dark .form-control-clean::placeholder { color: rgba(255,255,255,0.5); }
    html.dark .form-control-clean:focus { box-shadow: 4px 4px 0px #ffffff; }
    html.dark .avatar-dropzone-clean:hover { background: rgba(255,255,255,0.05); }
    html.dark .avatar-edit-indicator { background: #0f172a; } /* Solid background to prevent line collision */
    
    html.dark .btn-primary-clean {
        background: #ffffff;
        color: #000000;
        border-color: #ffffff;
    }
    html.dark .btn-primary-clean:hover {
        background: transparent;
        color: #ffffff;
    }
</style>

<div class="container-fluid profile-wrap">
    
    <!-- Header -->
    <div class="edit-header-clean">
        <h1><i class="fas fa-user-edit me-3"></i>Edit Profil</h1>
        <a href="<?php echo e(route('profile.show')); ?>" class="btn-clean btn-outline-clean">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Main Card -->
    <div class="card-clean">
        <h2 class="card-header-clean">
            <i class="fas fa-edit"></i> Formulir Perubahan Data
        </h2>
        
        <form action="<?php echo e(route('profile.update')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <!-- Avatar Dropzone -->
            <div id="avatarDropzone" class="avatar-dropzone-clean">
                <div class="avatar-preview-wrapper">
                    <?php
                        $avatarPath = $user->avatar;
                        $avatarUrl = $avatarPath ? route('avatar.show', basename($avatarPath)) : null;
                        $initials = $user->getAvatarInitials();
                    ?>

                    <?php if($avatarUrl): ?>
                        <img id="avatarPreview" src="<?php echo e($avatarUrl); ?>" alt="Avatar" class="avatar-clean"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div id="avatarPlaceholder" class="avatar-clean" style="display:none;"><?php echo e($initials); ?></div>
                    <?php else: ?>
                        <div id="avatarPlaceholder" class="avatar-clean"><?php echo e($initials); ?></div>
                        <img id="avatarPreview" src="" alt="Avatar" class="avatar-clean d-none">
                    <?php endif; ?>
                    <span class="avatar-edit-indicator" title="Ganti foto"><i class="fas fa-camera"></i></span>
                </div>
                
                <p class="text-muted-clean mb-3" style="font-size: 1rem; margin-top: 0;">Seret & letakkan foto di sini, atau klik untuk memilih file.</p>
                
                <div class="d-flex gap-2 justify-content-center">
                    <label for="avatar" class="btn-clean btn-outline-clean" style="padding: 0.5rem 1rem;">
                        <i class="fas fa-upload"></i> Pilih Foto
                    </label>
                    <?php if($user->avatar): ?>
                    <button id="deleteAvatarBtn" type="button" class="btn-clean btn-danger-clean" style="padding: 0.5rem 1rem;">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                    <?php endif; ?>
                </div>
                <input type="file" id="avatar" name="avatar" class="d-none" accept="image/*">
                <span class="text-muted-clean mt-3">Format: JPG, PNG, GIF. Maksimal 2MB.</span>
                <div id="avatarError" class="invalid-feedback" style="display:none;"></div>
            </div>

            <div class="row">
                <!-- Data Diri -->
                <div class="col-md-6 mb-4">
                    <div class="form-section-title">
                        <i class="fas fa-id-card"></i> Identitas Diri
                    </div>
                    
                    <div class="mb-4">
                        <label for="name" class="form-label-clean">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control-clean <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name" name="name" value="<?php echo e(old('name', $user->name)); ?>" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label-clean">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control-clean <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4" id="emailPasswordConfirmBlock">
                        <label for="current_password" class="form-label-clean">Konfirmasi Password Saat Ini <small class="text-muted fw-normal">(Diperlukan jika mengubah email)</small></label>
                        <input type="password" class="form-control-clean <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="current_password" name="current_password" placeholder="Masukkan password jika ingin mengubah email">
                        <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4">
                        <label for="birth_date" class="form-label-clean">Tanggal Lahir</label>
                        <input type="date" class="form-control-clean <?php $__errorArgs = ['birth_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="birth_date" name="birth_date" value="<?php echo e(old('birth_date', $user->birth_date?->format('Y-m-d'))); ?>">
                        <?php $__errorArgs = ['birth_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4">
                        <label for="gender" class="form-label-clean">Jenis Kelamin</label>
                        <select class="form-control-clean <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="gender" name="gender">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="male" <?php echo e(old('gender', $user->gender) === 'male' ? 'selected' : ''); ?>>Laki-laki</option>
                            <option value="female" <?php echo e(old('gender', $user->gender) === 'female' ? 'selected' : ''); ?>>Perempuan</option>
                        </select>
                        <?php $__errorArgs = ['gender'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <!-- Pekerjaan & Kontak -->
                <div class="col-md-6 mb-4">
                    <div class="form-section-title">
                        <i class="fas fa-briefcase"></i> Pekerjaan & Kontak
                    </div>

                    <?php if(!$user->isCitizen()): ?>
                    <div class="mb-4">
                        <label for="position" class="form-label-clean">Jabatan Instansi</label>
                        <input type="text" class="form-control-clean <?php $__errorArgs = ['position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="position" name="position" value="<?php echo e(old('position', $user->position)); ?>">
                        <?php $__errorArgs = ['position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <label for="phone" class="form-label-clean">Nomor Telepon</label>
                        <input type="tel" class="form-control-clean <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="phone" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>">
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4">
                        <label for="address" class="form-label-clean">Alamat Domisili</label>
                        <textarea class="form-control-clean <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="address" name="address" rows="3" placeholder="Masukkan alamat lengkap..."><?php echo e(old('address', $user->address)); ?></textarea>
                        <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mb-4">
                        <label for="bio" class="form-label-clean">Bio / Deskripsi Singkat</label>
                        <textarea class="form-control-clean <?php $__errorArgs = ['bio'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="bio" name="bio" rows="3" placeholder="Deskripsikan diri Anda..."><?php echo e(old('bio', $user->bio)); ?></textarea>
                        <?php $__errorArgs = ['bio'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <span class="text-muted-clean">Maksimal 1000 karakter.</span>
                    </div>
                </div>
            </div>

            <div class="form-actions-clean">
                <a href="<?php echo e(route('profile.show')); ?>" class="btn-clean btn-outline-clean">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn-clean btn-primary-clean">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>

        <?php if($user->avatar): ?>
        <form id="deleteAvatarForm" action="<?php echo e(route('profile.avatar.delete')); ?>" method="POST" class="d-none" data-confirm="Foto profil Anda akan dihapus dan diganti dengan avatar bawaan. Anda dapat mengunggah foto baru kapan saja." data-confirm-title="Hapus foto profil?" data-confirm-label="Ya, hapus foto" data-confirm-tone="danger">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
        </form>
        <?php endif; ?>
    </div>
</div>

<script>
(function(){
    const fileInput = document.getElementById('avatar');
    const dropzone = document.getElementById('avatarDropzone');
    const previewImg = document.getElementById('avatarPreview');
    const placeholder = document.getElementById('avatarPlaceholder');
    const errorBox = document.getElementById('avatarError');
    const maxSize = 2 * 1024 * 1024; // 2MB

    function showError(msg){ if(!errorBox) return; errorBox.style.display='block'; errorBox.textContent = msg; }
    function clearError(){ if(!errorBox) return; errorBox.style.display='none'; errorBox.textContent=''; }

    function handleFiles(file){
        clearError();
        if(!file) return;
        const validTypes = ['image/jpeg','image/png','image/gif'];
        if(!validTypes.includes(file.type)){
            showError('Format tidak didukung. Gunakan JPG, PNG, atau GIF.');
            fileInput.value = '';
            return;
        }
        if(file.size > maxSize){
            showError('Ukuran file melebihi 2MB.');
            fileInput.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = (ev)=>{
            if(previewImg){
                previewImg.src = ev.target.result;
                previewImg.classList.remove('d-none');
            }
            if(placeholder){ placeholder.classList.add('d-none'); }
        };
        reader.readAsDataURL(file);
    }

    if(fileInput){
        fileInput.addEventListener('change', (e)=> handleFiles(e.target.files[0]));
    }
    if(dropzone){
        dropzone.addEventListener('click', (e)=> {
            if(e.target.closest('#deleteAvatarBtn')) return;
            if(fileInput) fileInput.click();
        });
        dropzone.addEventListener('dragover', (e)=>{ e.preventDefault(); dropzone.classList.add('dragover'); });
        dropzone.addEventListener('dragleave', ()=> dropzone.classList.remove('dragover'));
        dropzone.addEventListener('drop', (e)=>{
            e.preventDefault();
            dropzone.classList.remove('dragover');
            const file = e.dataTransfer.files && e.dataTransfer.files[0];
            if(file){
                const dt = new DataTransfer();
                dt.items.add(file);
                fileInput.files = dt.files;
                handleFiles(file);
            }
        });
    }

    const delBtn = document.getElementById('deleteAvatarBtn');
    const delForm = document.getElementById('deleteAvatarForm');
    if(delBtn && delForm){
        delBtn.addEventListener('click', (e)=>{
            e.stopPropagation();
            delForm.requestSubmit();
        });
    }
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/profile/edit.blade.php ENDPATH**/ ?>