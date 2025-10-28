!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Quản lý phòng ban - Hệ thống quản lý nhân sự'); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.0/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

    <style>
        body {
            background-color: #f9faf8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            min-height: 100vh;
        }

        #wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* Sidebar */
        #sidebar {
            width: 250px;
            min-height: 100vh;
            background: #1f87c4;
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            overflow-y: auto;
            height: 100vh;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
            background-color: #f9faf8;
        }

        /* User info */
        .user-info {
            padding: 1.5rem 1rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.1);
        }

        .user-info h5 {
            margin-bottom: 0.25rem !important;
            font-size: 1.1rem;
            color: #fff;
        }

        .user-role {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
        }

        /* Menu sidebar */
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 15px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            transform: translateX(5px);
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            border-left: 3px solid #fff;
        }

        .sidebar .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }

        /* Top Navigation */
        .top-navbar {
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 0.8rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            #sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            #sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column" id="sidebar">   
            <div class="user-info text-center">
                <div class="user-avatar bg-primary text-white d-flex align-items-center justify-content-center rounded-circle" 
                    style="width: 80px; height: 80px; font-size: 2.5rem; margin: 0 auto 1rem;">
                    <i class="fas fa-building"></i>
                </div>
                <h5 class="mt-2 mb-0"><?php echo e(Auth::user()->phongBan->ten_phong ?? Auth::user()->name); ?></h5>
            </div>
            <hr class="my-0 bg-white-50">
            <ul class="nav nav-pills flex-column mb-auto p-3">
                <li class="nav-item">
                    <a href="<?php echo e(route('quanlyphongban.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('quanlyphongban.dashboard') ? 'active' : ''); ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Tổng quan</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('quanlyphongban.nhanvien.index')); ?>" class="nav-link <?php echo e(request()->routeIs('quanlyphongban.nhanvien.*') ? 'active' : ''); ?>">
                        <i class="fas fa-users"></i>
                        <span>Thông tin nhân viên</span>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="<?php echo e(route('quanlyphongban.hopdong.index')); ?>" class="nav-link <?php echo e(request()->routeIs('quanlyphongban.hopdong.*') ? 'active' : ''); ?>">
                        <i class="fas fa-file-contract"></i>
                        <span>Hợp đồng</span>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a href="<?php echo e(route('quanlyphongban.chamcong.index')); ?>" class="nav-link <?php echo e(request()->routeIs('quanlyphongban.chamcong.*') ? 'active' : ''); ?>">
                        <i class="far fa-calendar-alt"></i>
                        <span>Chấm công</span>
                    </a>
                </li>
            </ul>
            <div class="mt-auto p-3">
                <form action="<?php echo e(route('dang_xuat')); ?>" method="POST" class="w-100">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-outline-light w-100">
                        <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="main-content">
            <!-- Top Navigation -->
            <nav class="top-navbar">
                <div class="container-fluid">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <button class="btn btn-link text-dark d-lg-none" id="sidebarToggle">
                            <i class="fas fa-bars"></i>
                        </button>
                        <!-- <div class="d-flex align-items-center">
                            <span class="me-3 d-none d-md-inline">
                                <i class="fas fa-building me-1"></i>
                                <?php echo e(Auth::user()->phongBan->ten_phong_ban ?? 'Chưa phân phòng ban'); ?>

                            </span>
                        </div> -->
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid py-3">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            
            if (window.innerWidth < 992 && 
                !sidebar.contains(event.target) && 
                !sidebarToggle.contains(event.target)) {
                sidebar.classList.remove('show');
            }
        });

        // Khởi tạo Select2
        $(document).ready(function() {
            $('.select2').select2({
                theme: 'bootstrap-5'
            });

            // Khởi tạo DataTable
            $('.datatable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json'
                }
            });
        });

        // Hiển thị thông báo
        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: '<?php echo e(session('success')); ?>',
                showConfirmButton: false,
                timer: 3000
            });
        <?php endif; ?>

        <?php if($errors->any()): ?>
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                html: '<?php echo implode('<br>', $errors->all()); ?>',
                confirmButtonText: 'Đóng'
            });
        <?php endif; ?>
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>

            <!-- Nội dung chính -->
            <div class="container-fluid">
                <div id="tabContent">
                    <!-- Nội dung mặc định - Tổng quan -->
                    <div class="row mb-4">
                        <!-- Thống kê nhanh -->
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card bg-primary text-white h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Tổng nhân viên</h6>
                                            <h2 class="mb-0">42</h2>
                                            <small>+2 so với tháng trước</small>
                                        </div>
                                        <i class="fas fa-users fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card bg-success text-white h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Đi làm hôm nay</h6>
                                            <h2 class="mb-0">38</h2>
                                            <small>90% có mặt</small>
                                        </div>
                                        <i class="fas fa-user-check fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card bg-warning text-dark h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Đi muộn</h6>
                                            <h2 class="mb-0">5</h2>
                                            <small>12% nhân viên</small>
                                        </div>
                                        <i class="fas fa-clock fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card bg-danger text-white h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Nghỉ phép</h6>
                                            <h2 class="mb-0">3</h2>
                                            <small>Đang chờ duyệt</small>
                                        </div>
                                        <i class="fas fa-calendar-minus fa-2x opacity-50"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Biểu đồ và thông tin -->
                    <div class="row">
                        <!-- Biểu đồ thống kê -->
                        <div class="col-md-8 mb-4">
                            <div class="chart-container">
                                <h5 class="mb-4">Thống kê chấm công tháng này</h5>
                                <canvas id="attendanceChart" height="300"></canvas>
                            </div>
                        </div>
                        
                        <!-- Hoạt động gần đây -->
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <div class="card-header bg-white">
                                    <h6 class="mb-0">Hoạt động gần đây</h6>
                                </div>
                                <div class="card-body p-0">
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item border-0 border-bottom">
                                            <div class="d-flex">
                                                <div class="me-3 text-primary">
                                                    <i class="fas fa-user-plus"></i>
                                                </div>
                                                <div>
                                                    <p class="mb-1">Nhân viên mới: Nguyễn Văn A</p>
                                                    <small class="text-muted">2 giờ trước</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item border-0 border-bottom">
                                            <div class="d-flex">
                                                <div class="me-3 text-warning">
                                                    <i class="fas fa-clock"></i>
                                                </div>
                                                <div>
                                                    <p class="mb-1">Đi muộn: Trần Thị B</p>
                                                    <small class="text-muted">Hôm nay, 08:15</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="list-group-item border-0">
                                            <div class="d-flex">
                                                <div class="me-3 text-success">
                                                    <i class="fas fa-calendar-check"></i>
                                                </div>
                                                <div>
                                                    <p class="mb-1">Duyệt đơn xin nghỉ: Lê Văn C</p>
                                                    <small class="text-muted">Hôm qua, 15:30</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Danh sách nhân viên mới -->
                    <div class="card">
                        <div class="card-header bg-white">
                            <h6 class="mb-0">Nhân viên mới</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Họ tên</th>
                                        <th>Chức vụ</th>
                                        <th>Ngày vào làm</th>
                                        <th>Trạng thái</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Nguyễn Văn A</td>
                                        <td>Nhân viên</td>
                                        <td>10/10/2023</td>
                                        <td><span class="badge bg-success">Đang làm việc</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary">Xem</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Trần Thị B</td>
                                        <td>Nhân viên</td>
                                        <td>09/10/2023</td>
                                        <td><span class="badge bg-success">Đang làm việc</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary">Xem</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thư viện JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Ẩn/hiện thanh bên trái
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('wrapper').classList.toggle('toggled');
        });

        // Tự động ẩn thanh bên trái trên thiết bị di động
        if (window.innerWidth < 768) {
            document.getElementById('wrapper').classList.add('toggled');
        }

        // Xử lý thay đổi kích thước màn hình
        window.addEventListener('resize', function() {
            if (window.innerWidth < 768) {
                document.getElementById('wrapper').classList.add('toggled');
            } else {
                document.getElementById('wrapper').classList.remove('toggled');
            }
        });

        // Chuyển tab
        function switchTab(tabId, url) {
            document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            
            if (url) {
                fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('tabContent').innerHTML = html;
                        // Khởi tạo lại biểu đồ nếu cần
                        if (typeof initCharts === 'function') {
                            initCharts();
                        }
                    });
            }
        }

        // Sự kiện click cho các tab
        document.getElementById('overviewTab').addEventListener('click', function(e) {
            e.preventDefault();
            switchTab('overviewTab');
        });

        document.getElementById('nhanvienTab').addEventListener('click', function(e) {
            e.preventDefault();
            switchTab('nhanvienTab', '/truongphong/nhanvien');
        });

        document.getElementById('chamcongTab').addEventListener('click', function(e) {
            e.preventDefault();
            switchTab('chamcongTab', '/truongphong/chamcong');
        });

        // Khởi tạo biểu đồ
        function initCharts() {
            // Biểu đồ chấm công
            const ctx = document.getElementById('attendanceChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Tuần 1', 'Tuần 2', 'Tuần 3', 'Tuần 4'],
                    datasets: [{
                        label: 'Đi làm đúng giờ',
                        data: [65, 59, 80, 81],
                        backgroundColor: 'rgba(54, 162, 235, 0.7)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }, {
                        label: 'Đi muộn',
                        data: [12, 8, 5, 9],
                        backgroundColor: 'rgba(255, 206, 86, 0.7)',
                        borderColor: 'rgba(255, 206, 86, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Khởi tạo biểu đồ khi tải trang
        document.addEventListener('DOMContentLoaded', function() {
            initCharts();
        });
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\DET\resources\views/quanlyphongban/dashboard.blade.php ENDPATH**/ ?>