<?php $__env->startSection('title', 'Monitoring & SLA'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('admin.heading', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><!-- Real-time Statistics -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Laporan
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['total_reports']); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Menunggu
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['pending_reports']); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Sedang ditangani
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['in_progress_reports']); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-cogs fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Selesai
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['resolved_reports']); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SLA Monitoring -->
<div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Melewati SLA
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($slaStats['sla_breached']); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Mendekati batas waktu
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($slaStats['sla_due_soon']); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-hourglass-half fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Laporan dengan SLA
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($slaStats['total_with_sla']); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kinerja departemen -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Kinerja departemen</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Departemen</th>
                                <th class="text-center">Total laporan</th>
                                <th class="text-center">Selesai</th>
                                <th class="text-center">Tingkat penyelesaian</th>
                                <th class="text-center">Jumlah pengguna</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $departmentPerformance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><strong><?php echo e($dept['name']); ?></strong></td>
                                <td class="text-center">
                                    <span class="badge bg-info"><?php echo e($dept['total_reports']); ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-success"><?php echo e($dept['resolved_reports']); ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?php echo e($dept['resolution_rate'] >= 80 ? 'success' : ($dept['resolution_rate'] >= 60 ? 'warning' : 'danger')); ?>">
                                        <?php echo e($dept['resolution_rate']); ?>%
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary"><?php echo e($dept['staff_count']); ?></span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Aktivitas terbaru -->
<div class="row">
    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aktivitas terbaru</h6>
            </div>
            <div class="card-body">
                <?php if($recentActivity->count() > 0): ?>
                    <?php $__currentLoopData = $recentActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <?php if($activity['type'] == 'report'): ?>
                                <i class="fas fa-file-alt text-primary"></i>
                            <?php else: ?>
                                <i class="fas fa-exclamation-triangle text-warning"></i>
                            <?php endif; ?>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold"><?php echo e($activity['title']); ?></div>
                            <div class="text-muted small">
                                <?php echo e($activity['user']); ?> • <?php echo e($activity['department']); ?> • <?php echo e($activity['created_at']->diffForHumans()); ?>

                            </div>
                            <span class="badge bg-<?php echo e($activity['status'] == 'pending' ? 'warning' : ($activity['status'] == 'resolved' ? 'success' : 'info')); ?>">
                                <?php echo e(\App\Models\Report::statusLabel($activity['status'])); ?>

                            </span>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <p class="text-muted">No recent activity</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tren laporan (30 hari)</h6>
            </div>
            <div class="card-body">
                <canvas id="monthlyTrendsChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// Monthly Trends Chart. Chart.js is loaded with defer, so wait for DOMContentLoaded
// (deferred scripts run before it) and skip quietly if the CDN could not be reached.
document.addEventListener('DOMContentLoaded', function () {
if (typeof Chart === 'undefined') return;
const ctx = document.getElementById('monthlyTrendsChart').getContext('2d');
const monthlyTrendsChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($monthlyTrends['reports']->pluck('date')); ?>,
        datasets: [{
            label: 'Reports',
            data: <?php echo json_encode($monthlyTrends['reports']->pluck('count')); ?>,
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }, {
            label: 'Complaints',
            data: <?php echo json_encode($monthlyTrends['complaints']->pluck('count')); ?>,
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
});
</script>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.dashboard', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/gilangakbarnugroho/Library/Mobile Documents/com~apple~CloudDocs/Documents/DEV/giritontro-laporan/resources/views/admin/monitoring.blade.php ENDPATH**/ ?>