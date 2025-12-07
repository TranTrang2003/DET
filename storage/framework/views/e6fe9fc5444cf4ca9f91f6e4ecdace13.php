

<?php $__env->startSection('title', 'Tổng quan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tổng quan</h1>
        <div class="text-muted">Hôm nay: <?php echo e(now()->format('d/m/Y')); ?></div>
    </div>

    <!-- Thống kê nhanh -->
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body">
                    <div class="text-muted small">Phòng ban</div>
                    <div class="h4 fw-bold text-primary mb-0"><?php echo e($soPhongBan); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-left-success">
                <div class="card-body">
                    <div class="text-muted small">Nhân viên</div>
                    <div class="h4 fw-bold text-success mb-0"><?php echo e($soNhanVien); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-left-danger">
                <div class="card-body">
                    <div class="text-muted small">Nghỉ việc</div>
                    <div class="h4 fw-bold text-danger mb-0"><?php echo e($soNghiViec); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-left-warning">
                <div class="card-body">
                    <div class="text-muted small">
                        Tổng lương <?php echo e(\Carbon\Carbon::parse($selectedMonth.'-01')->format('m/Y')); ?>

                    </div>
                    <div class="h5 fw-bold text-warning mb-0">
                        <?php echo e(number_format($tongLuongThang)); ?> VND
                    </div>
                    <div class="small <?php echo e($chenhLechLuong >= 0 ? 'text-success' : 'text-danger'); ?>">
                        <?php echo e($chenhLechLuong >= 0 ? '+' : ''); ?><?php echo e(number_format($chenhLechLuong)); ?> so với tháng trước
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ nhân viên & lương -->
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-users me-2"></i> Nhân viên theo phòng
                </div>
                <div class="card-body">
                    <canvas id="chartNvTheoPhong" height="250"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-coins me-2"></i> Tổng lương theo phòng (<?php echo e(\Carbon\Carbon::parse($selectedMonth.'-01')->format('m/Y')); ?>)
                </div>
                <div class="card-body">
                    <canvas id="chartLuongTheoPhong" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng tổng hợp lương -->
    <div class="card mt-3 shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span><i class="fas fa-table me-2"></i> Bảng tổng hợp lương theo phòng</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Phòng ban</th>
                            <th class="text-end">Tổng lương</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $luongTheoPhong; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phong => $tong): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($phong); ?></td>
                                <td class="text-end text-primary fw-bold"><?php echo e(number_format($tong)); ?> VND</td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Các biểu đồ khác -->
    <div class="row g-3 mt-3">
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-chart-bar me-2"></i> Tổng lương 3 tháng gần nhất
                </div>
                <div class="card-body">
                    <canvas id="chartLuong3Thang" height="250"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-user-graduate me-2"></i> Tình trạng ứng viên (tỉ lệ)
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <canvas id="chartUngVien" height="250"></canvas>
                        </div>
                        <div class="ms-3">
                            <div class="small text-muted mb-1">Tổng: <strong><?php echo e($uvTotal); ?></strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .border-left-primary { border-left: 4px solid #0d6efd; }
    .border-left-success { border-left: 4px solid #198754; }
    .border-left-danger { border-left: 4px solid #dc3545; }
    .border-left-warning { border-left: 4px solid #ffc107; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Nhân viên theo phòng
    new Chart(document.getElementById('chartNvTheoPhong'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($chartNvLabels, 15, 512) ?>,
            datasets: [{
                label: 'Số nhân viên',
                data: <?php echo json_encode($chartNvData, 15, 512) ?>,
                backgroundColor: '#0d6efd'
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    // Lương theo phòng
    new Chart(document.getElementById('chartLuongTheoPhong'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($chartLuongLabels, 15, 512) ?>,
            datasets: [{
                label: 'Tổng lương (VND)',
                data: <?php echo json_encode($chartLuongData, 15, 512) ?>,
                backgroundColor: '#20c997'
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    // Lương 3 tháng gần nhất
    new Chart(document.getElementById('chartLuong3Thang'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($salary3MonthsLabels, 15, 512) ?>,
            datasets: [{
                label: 'Tổng lương (VND)',
                data: <?php echo json_encode($salary3MonthsTotals, 15, 512) ?>,
                backgroundColor: ['#0d6efd','#20c997','#ffc107']
            }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });

    // Ứng viên theo trạng thái
    const uvData = <?php echo json_encode($uvData, 15, 512) ?>;
    new Chart(document.getElementById('chartUngVien'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($uvLabels, 15, 512) ?>,
            datasets: [{
                data: uvData,
                backgroundColor: ['#0d6efd','#6f42c1','#20c997','#198754','#dc3545'],
            }]
        },
        options: {
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            const total = uvData.reduce((a,b)=>a+b,0) || 1;
                            const val = ctx.parsed || 0;
                            const pct = ((val/total)*100).toFixed(1);
                            return `${ctx.label}: ${val} (${pct}%)`;
                        }
                    }
                }
            }
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>