<?php
    $activeType = old('letter_type', $selectedType ?? 'skck');
    $prefillUser = $prefillUser ?? null;
?>

<div class="mb-4">
    <label class="form-label fw-semibold d-block mb-2">Pilih Jenis Surat Pengantar</label>
    <div class="row g-2" id="letterTypeSelector">
        <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <label class="letter-type-card d-flex align-items-start gap-2 p-3 border rounded-3 h-100 <?php echo e($activeType === $key ? 'is-selected' : ''); ?>" style="cursor: pointer;">
                    <input type="radio" name="letter_type" value="<?php echo e($key); ?>" class="form-check-input mt-1 js-letter-type" <?php if($activeType === $key): echo 'checked'; endif; ?>>
                    <span>
                        <strong class="d-block" style="font-size: 0.92rem;"><?php echo e(\App\Models\LetterRequest::TYPE_SHORT_LABELS[$key] ?? $label); ?></strong>
                        <small class="text-muted">
                            <?php if($key === 'skck'): ?> Pengantar ke Polsek tujuan
                            <?php elseif($key === 'nikah'): ?> Pengantar KUA Kec. Giritontro
                            <?php else: ?> Pengantar Disdukcapil Wonogiri
                            <?php endif; ?>
                        </small>
                    </span>
                </label>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12"><h2 class="h6 fw-bold mb-0 text-primary">1. Identitas Pemohon & Wilayah Asal</h2></div>
    <div class="col-md-6">
        <label class="form-label required">Desa / Kelurahan Asal</label>
        <select name="department_id" class="form-select" required>
            <option value="">— Pilih Desa / Kelurahan —</option>
            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($dept->id); ?>" <?php if((string) old('department_id') === (string) $dept->id): echo 'selected'; endif; ?>><?php echo e($dept->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label required">Nama Lengkap Pemohon</label>
        <input type="text" name="applicant_name" class="form-control" value="<?php echo e(old('applicant_name', $prefillUser?->name)); ?>" required maxlength="150">
    </div>
    <div class="col-md-6">
        <label class="form-label required">No. HP / WhatsApp</label>
        <input type="text" name="applicant_phone" class="form-control" value="<?php echo e(old('applicant_phone', $prefillUser?->phone)); ?>" placeholder="08xxxxxxxxxx" required maxlength="30">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email (opsional)</label>
        <input type="email" name="applicant_email" class="form-control" value="<?php echo e(old('applicant_email', $prefillUser?->email)); ?>" maxlength="190">
    </div>
</div>

<!-- SKCK Section -->
<div class="letter-section row g-3 mb-4" data-letter-section="skck" style="<?php echo e($activeType === 'skck' ? '' : 'display:none;'); ?>">
    <div class="col-12"><hr class="my-1"><h2 class="h6 fw-bold mb-0 text-primary">2. Data Surat Pengantar SKCK</h2></div>
    <div class="col-md-6">
        <label class="form-label required">Nama Lengkap (sesuai KTP)</label>
        <input type="text" name="nama_pemohon" class="form-control" value="<?php echo e(old('nama_pemohon', $prefillUser?->name)); ?>" maxlength="150" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">NIK (16 digit)</label>
        <input type="text" name="nik_pemohon" class="form-control" value="<?php echo e(old('nik_pemohon', $prefillUser?->id_number)); ?>" pattern="\d{16}" minlength="16" maxlength="16" inputmode="numeric" placeholder="3312xxxxxxxxxxxx" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">Tempat, Tanggal Lahir</label>
        <input type="text" name="tempat_tanggal_lahir" class="form-control" value="<?php echo e(old('tempat_tanggal_lahir')); ?>" placeholder="Wonogiri, 12 Mei 1998" maxlength="150" data-req="1">
    </div>
    <div class="col-md-3">
        <label class="form-label required">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-select" data-req="1">
            <option value="">Pilih</option>
            <option value="Laki-laki" <?php if(old('jenis_kelamin') === 'Laki-laki'): echo 'selected'; endif; ?>>Laki-laki</option>
            <option value="Perempuan" <?php if(old('jenis_kelamin') === 'Perempuan'): echo 'selected'; endif; ?>>Perempuan</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label required">Agama</label>
        <select name="agama" class="form-select" data-req="1">
            <option value="">Pilih</option>
            <?php $__currentLoopData = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Kepercayaan Terhadap Tuhan YME']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($ag); ?>" <?php if(old('agama') === $ag): echo 'selected'; endif; ?>><?php echo e($ag); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label required">Pekerjaan</label>
        <input type="text" name="pekerjaan" class="form-control" value="<?php echo e(old('pekerjaan')); ?>" placeholder="Wiraswasta / Pelajar / Karyawan Swasta" maxlength="120" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">Polsek Tujuan</label>
        <input type="text" name="nama_polsek" class="form-control" value="<?php echo e(old('nama_polsek', 'Giritontro')); ?>" placeholder="Giritontro" maxlength="120" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">Wilayah Polsek</label>
        <input type="text" name="wilayah_polsek" class="form-control" value="<?php echo e(old('wilayah_polsek', 'Giritontro')); ?>" placeholder="Giritontro / Wonogiri" maxlength="120" data-req="1">
    </div>
    <div class="col-12">
        <label class="form-label required">Alamat Lengkap</label>
        <textarea name="alamat_lengkap" class="form-control" rows="2" maxlength="400" placeholder="Dusun, RT/RW, Desa/Kelurahan, Kec. Giritontro, Kab. Wonogiri" data-req="1"><?php echo e(old('alamat_lengkap', $prefillUser?->address)); ?></textarea>
    </div>
</div>

<!-- Nikah Section -->
<div class="letter-section row g-3 mb-4" data-letter-section="nikah" style="<?php echo e($activeType === 'nikah' ? '' : 'display:none;'); ?>">
    <div class="col-12"><hr class="my-1"><h2 class="h6 fw-bold mb-0 text-primary">2. Data Surat Pengantar Nikah (KUA)</h2></div>
    <div class="col-md-6">
        <label class="form-label required">Nama Calon Suami</label>
        <input type="text" name="nama_calon_suami" class="form-control" value="<?php echo e(old('nama_calon_suami')); ?>" maxlength="150" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">NIK Calon Suami (16 digit)</label>
        <input type="text" name="nik_calon_suami" class="form-control" value="<?php echo e(old('nik_calon_suami')); ?>" pattern="\d{16}" minlength="16" maxlength="16" inputmode="numeric" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">Tempat/Tanggal Lahir Calon Suami</label>
        <input type="text" name="ttl_calon_suami" class="form-control" value="<?php echo e(old('ttl_calon_suami')); ?>" placeholder="Wonogiri, 10 Januari 1997" maxlength="150" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">Alamat Calon Suami</label>
        <input type="text" name="alamat_calon_suami" class="form-control" value="<?php echo e(old('alamat_calon_suami')); ?>" maxlength="400" data-req="1">
    </div>

    <div class="col-md-6 mt-3">
        <label class="form-label required">Nama Calon Istri</label>
        <input type="text" name="nama_calon_istri" class="form-control" value="<?php echo e(old('nama_calon_istri')); ?>" maxlength="150" data-req="1">
    </div>
    <div class="col-md-6 mt-3">
        <label class="form-label required">NIK Calon Istri (16 digit)</label>
        <input type="text" name="nik_calon_istri" class="form-control" value="<?php echo e(old('nik_calon_istri')); ?>" pattern="\d{16}" minlength="16" maxlength="16" inputmode="numeric" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">Tempat/Tanggal Lahir Calon Istri</label>
        <input type="text" name="ttl_calon_istri" class="form-control" value="<?php echo e(old('ttl_calon_istri')); ?>" placeholder="Wonogiri, 21 Maret 1999" maxlength="150" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">Alamat Calon Istri</label>
        <input type="text" name="alamat_calon_istri" class="form-control" value="<?php echo e(old('alamat_calon_istri')); ?>" maxlength="400" data-req="1">
    </div>

    <div class="col-md-4 mt-3">
        <label class="form-label required">Rencana Tanggal Akad</label>
        <input type="text" name="tanggal_rencana_akad" class="form-control" value="<?php echo e(old('tanggal_rencana_akad')); ?>" placeholder="15 Januari 2027" maxlength="100" data-req="1">
    </div>
    <div class="col-md-5 mt-3">
        <label class="form-label required">Tempat Akad</label>
        <input type="text" name="tempat_akad" class="form-control" value="<?php echo e(old('tempat_akad')); ?>" placeholder="KUA Kecamatan Giritontro / Rumah Mempelai" maxlength="255" data-req="1">
    </div>
    <div class="col-md-3 mt-3">
        <label class="form-label required">Jumlah Lampiran</label>
        <input type="text" name="jumlah_lampiran" class="form-control" value="<?php echo e(old('jumlah_lampiran', '1 berkas')); ?>" maxlength="50" data-req="1">
    </div>
</div>

<!-- KK Section -->
<div class="letter-section row g-3 mb-4" data-letter-section="kk" style="<?php echo e($activeType === 'kk' ? '' : 'display:none;'); ?>">
    <div class="col-12"><hr class="my-1"><h2 class="h6 fw-bold mb-0 text-primary">2. Data Surat Pengantar Permohonan Kartu Keluarga</h2></div>
    <div class="col-md-6">
        <label class="form-label required">Nama Kepala Keluarga</label>
        <input type="text" name="nama_kepala_keluarga" class="form-control" value="<?php echo e(old('nama_kepala_keluarga', $prefillUser?->name)); ?>" maxlength="150" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">NIK Kepala Keluarga (16 digit)</label>
        <input type="text" name="nik_kepala_keluarga" class="form-control" value="<?php echo e(old('nik_kepala_keluarga', $prefillUser?->id_number)); ?>" pattern="\d{16}" minlength="16" maxlength="16" inputmode="numeric" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">Nomor KK Saat Ini (16 digit)</label>
        <input type="text" name="nomor_kk_lama" class="form-control" value="<?php echo e(old('nomor_kk_lama')); ?>" pattern="\d{16}" minlength="16" maxlength="16" inputmode="numeric" data-req="1">
    </div>
    <div class="col-md-6">
        <label class="form-label required">Jenis Permohonan KK</label>
        <select name="jenis_permohonan_kk" class="form-select" data-req="1">
            <option value="">— Pilih Jenis Permohonan —</option>
            <?php $__currentLoopData = ['Penambahan Anggota Keluarga', 'Pengurangan Anggota Keluarga', 'Pecah KK / KK Baru', 'Perubahan Data Elemen KK', 'Penggantian KK Rusak / Hilang']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jkk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($jkk); ?>" <?php if(old('jenis_permohonan_kk') === $jkk): echo 'selected'; endif; ?>><?php echo e($jkk); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-8">
        <label class="form-label required">Alamat Lengkap</label>
        <input type="text" name="alamat_lengkap" class="form-control" value="<?php echo e(old('alamat_lengkap', $prefillUser?->address)); ?>" maxlength="400" data-req="1">
    </div>
    <div class="col-md-4">
        <label class="form-label required">Jumlah Lampiran</label>
        <input type="text" name="jumlah_lampiran" class="form-control" value="<?php echo e(old('jumlah_lampiran', '1 berkas')); ?>" maxlength="50" data-req="1">
    </div>
    <div class="col-12">
        <label class="form-label required">Keterangan Permohonan</label>
        <textarea name="keterangan_permohonan" class="form-control" rows="2" maxlength="500" placeholder="Jelaskan alasan/rincian permohonan perubahan KK" data-req="1"><?php echo e(old('keterangan_permohonan')); ?></textarea>
    </div>
</div>

<div class="d-none" aria-hidden="true">
    <label>Website</label>
    <input type="text" name="website" tabindex="-1" autocomplete="off">
</div>

<div class="mb-3">
    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="letterConsent" required>
        <label class="form-check-label small" for="letterConsent">
            Saya menyatakan data yang diisikan benar. Berkas fisik pendukung akan ditunjukkan saat verifikasi di Desa/Kelurahan atau Kecamatan.
        </label>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var radios = document.querySelectorAll('.js-letter-type');
    var sections = document.querySelectorAll('[data-letter-section]');

    function syncSections() {
        var active = document.querySelector('.js-letter-type:checked');
        var val = active ? active.value : 'skck';

        document.querySelectorAll('.letter-type-card').forEach(function (card) {
            var radio = card.querySelector('.js-letter-type');
            card.classList.toggle('is-selected', radio && radio.checked);
        });

        sections.forEach(function (section) {
            var isMatch = section.getAttribute('data-letter-section') === val;
            section.style.display = isMatch ? '' : 'none';
            section.querySelectorAll('input, select, textarea').forEach(function (el) {
                el.disabled = !isMatch;
                if (el.dataset.req === '1') {
                    el.required = isMatch;
                }
            });
        });
    }

    radios.forEach(function (r) {
        r.addEventListener('change', syncSections);
    });
    syncSections();
});
</script>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/letters/partials/form-fields.blade.php ENDPATH**/ ?>