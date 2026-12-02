<header class="dh-heading">
    <div>
        <div class="dh-eyebrow"><?php echo e($eyebrow ?? (auth()->user()->role === 'citizen' ? 'PORTAL WARGA' : (auth()->user()->isDepartmentHead() ? 'RUANG KERJA KEPALA DINAS' : 'RUANG KERJA STAF'))); ?></div>
        <h1><?php echo e($heading); ?></h1>
        <p><?php echo e($description); ?></p>
    </div>
    <?php if(auth()->user()->role !== 'citizen'): ?>
    <div class="dh-department">
        <i class="fas fa-building-columns" aria-hidden="true"></i>
        <span><?php echo e(auth()->user()->department?->name ?? 'Departemen belum diatur'); ?></span>
    </div>
    <?php endif; ?>
</header>
<?php if(!auth()->user()->department_id && auth()->user()->role !== 'citizen'): ?>
<div class="alert alert-warning" role="alert">Akun Anda belum terhubung ke departemen. Hubungi administrator untuk mengatur departemen Anda.</div>
<?php endif; ?>
<?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/administration/head/heading.blade.php ENDPATH**/ ?>