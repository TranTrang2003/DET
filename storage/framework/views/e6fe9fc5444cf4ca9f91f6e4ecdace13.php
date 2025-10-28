

<?php $__env->startSection('title', 'Tổng quan'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tổng quan</h1>
        <div class="text-muted">Hôm nay: <?php echo e(now()->format('d/m/Y')); ?></div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <!-- Tổng nhân viên -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Tổng nhân viên</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">150</div>
                            <div class="mt-2 text-xs text-muted">
                                <i class="fas fa-arrow-up text-success"></i> 12% so với tháng trước
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Phòng ban -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Phòng ban</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">12</div>
                            <div class="mt-2 text-xs text-muted">
                                <i class="fas fa-arrow-up text-success"></i> 2 phòng ban mới
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ứng viên mới -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Ứng viên mới (tháng)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">24</div>
                            <div class="mt-2 text-xs text-muted">
                                <i class="fas fa-arrow-up text-success"></i> 5% so với tháng trước
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hợp đồng sắp hết hạn -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Hợp đồng sắp hết hạn</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">8</div>
                            <div class="mt-2 text-xs text-muted">
                                <i class="fas fa-exclamation-triangle text-warning"></i> Cần xử lý
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-contract fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Biểu đồ thống kê -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Thống kê nhân sự</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" 
                           data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" 
                             aria-labelledby="dropdownMenuLink">
                            <div class="dropdown-header">Tùy chọn:</div>
                            <a class="dropdown-item" href="#">Xuất báo cáo</a>
                            <a class="dropdown-item" href="#">Xem chi tiết</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="myAreaChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hoạt động gần đây -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Hoạt động gần đây</h6>
                </div>
                <div class="card-body">
                    <div class="activity-feed">
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <div class="activity-avatar bg-primary text-white rounded-circle">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <div class="fw-bold">Nguyễn Văn A</div>
                                <div class="text-muted small">Đã thêm nhân viên mới</div>
                                <div class="text-muted small">10 phút trước</div>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <div class="activity-avatar bg-success text-white rounded-circle">
                                    <i class="fas fa-file-contract"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <div class="fw-bold">Hợp đồng #1234</div>
                                <div class="text-muted small">Đã được gia hạn</div>
                                <div class="text-muted small">2 giờ trước</div>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="flex-shrink-0">
                                <div class="activity-avatar bg-info text-white rounded-circle">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <div class="fw-bold">Chấm công tháng 10</div>
                                <div class="text-muted small">Đã hoàn thành</div>
                                <div class="text-muted small">1 ngày trước</div>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="activity-avatar bg-warning text-white rounded-circle">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <div class="fw-bold">Cảnh báo</div>
                                <div class="text-muted small">3 hợp đồng sắp hết hạn</div>
                                <div class="text-muted small">2 ngày trước</div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" class="btn btn-sm btn-outline-primary">Xem tất cả hoạt động</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thống kê lương -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Thống kê lương tháng 10/2023</h6>
                    <button class="btn btn-sm btn-primary">Xuất báo cáo</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Phòng ban</th>
                                    <th class="text-end">Tổng lương</th>
                                    <th class="text-end">Trung bình</th>
                                    <th class="text-end">Cao nhất</th>
                                    <th class="text-end">Thấp nhất</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Nhân sự</td>
                                    <td class="text-end">850,000,000 đ</td>
                                    <td class="text-end">25,000,000 đ</td>
                                    <td class="text-end">45,000,000 đ</td>
                                    <td class="text-end">12,000,000 đ</td>
                                </tr>
                                <tr>
                                    <td>Kế toán</td>
                                    <td class="text-end">650,000,000 đ</td>
                                    <td class="text-end">21,666,667 đ</td>
                                    <td class="text-end">38,000,000 đ</td>
                                    <td class="text-end">10,000,000 đ</td>
                                </tr>
                                <tr>
                                    <td>Kinh doanh</td>
                                    <td class="text-end">1,200,000,000 đ</td>
                                    <td class="text-end">30,000,000 đ</td>
                                    <td class="text-end">75,000,000 đ</td>
                                    <td class="text-end">15,000,000 đ</td>
                                </tr>
                                <tr class="table-active fw-bold">
                                    <td>Tổng cộng</td>
                                    <td class="text-end">2,700,000,000 đ</td>
                                    <td class="text-end">25,714,286 đ</td>
                                    <td class="text-end">75,000,000 đ</td>
                                    <td class="text-end">10,000,000 đ</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .activity-avatar {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    .activity-feed .d-flex {
        padding: 8px 0;
        border-bottom: 1px solid #f1f1f1;
    }
    .activity-feed .d-flex:last-child {
        border-bottom: none;
    }
    .chart-area {
        position: relative;
        height: 300px;
        width: 100%;
    }
    @media (min-width: 768px) {
        .chart-area {
            height: 350px;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Biểu đồ thống kê
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('myAreaChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10'],
                datasets: [{
                    label: 'Tổng nhân viên',
                    lineTension: 0.3,
                    backgroundColor: 'rgba(78, 115, 223, 0.05)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    pointRadius: 3,
                    pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                    pointBorderColor: 'rgba(78, 115, 223, 1)',
                    pointHoverRadius: 3,
                    pointHoverBackgroundColor: 'rgba(78, 115, 223, 1)',
                    pointHoverBorderColor: 'rgba(78, 115, 223, 1)',
                    pointHitRadius: 10,
                    pointBorderWidth: 2,
                    data: [120, 125, 128, 135, 140, 142, 145, 146, 148, 150],
                }],
            },
            options: {
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        left: 10,
                        right: 25,
                        top: 25,
                        bottom: 0
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            maxTicksLimit: 10
                        }
                    },
                    y: {
                        ticks: {
                            maxTicksLimit: 5,
                            padding: 10,
                            callback: function(value) {
                                return value + ' NV';
                            }
                        },
                        grid: {
                            color: "rgb(234, 236, 244)",
                            zeroLineColor: "rgb(234, 236, 244)",
                            drawBorder: false,
                            borderDash: [2],
                            zeroLineBorderDash: [2]
                        }
                    },
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: "rgb(255,255,255)",
                        bodyFontColor: "#858796",
                        titleMarginBottom: 10,
                        titleFontColor: '#6e707e',
                        titleFontSize: 14,
                        borderColor: '#dddfeb',
                        borderWidth: 1,
                        xPadding: 15,
                        yPadding: 15,
                        displayColors: false,
                        intersect: false,
                        mode: 'index',
                        caretPadding: 10,
                        callbacks: {
                            label: function(context) {
                                var label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += context.parsed.y + ' nhân viên';
                                }
                                return label;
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