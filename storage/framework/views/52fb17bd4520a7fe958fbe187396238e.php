<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Quản lí phòng ban - Hệ thống quản lý nhân sự</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Phông nền chung */
        body {
            background-color: rgb(249, 250, 248);
        }
        
        /* Thanh bên trái */
        .sidebar {
            min-height: 100vh;
            background: rgb(31, 135, 196);
            color: #fff;
            transition: all 0.3s;
        }
        
        /* Các nút menu */
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 5px;
        }
        
        /* Hiệu ứng khi di chuột vào menu */
        .sidebar .nav-link:hover, 
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            font-weight: 700;
            transform: translateX(5px);
            transition: all 0.2s ease-in-out;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            border-left: 3px solid #fff;
        }
        
        /* Nội dung chính */
        .main-content {
            padding: 20px;
            width: 100%;
        }
        
        /* Thanh điều hướng trên cùng */
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        
        /* Thông tin người dùng */
        .user-info {
            padding: 20px;
            text-align: center;
        }
        
        /* Ảnh đại diện */
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 10px;
            background: #3498db;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }
        
        /* Ẩn thanh bên khi thu nhỏ */
        #wrapper.toggled .sidebar {
            margin-left: -280px;
        }
        
        /* Thiết bị di động */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -280px;
                position: fixed;
                z-index: 1000;
            }
            #wrapper.toggled .sidebar {
                margin-left: 0;
            }
        }
        
        /* Thống kê */
        .stat-card {
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        /* Biểu đồ */
        .chart-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <!-- Thanh bên trái -->
        <div class="sidebar d-flex flex-column flex-shrink-0 p-3" style="width: 280px;">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user-tie"></i>
                </div>
                <!-- <h5 class="mt-2 mb-0"><?php echo e(Auth::user()->name); ?></h5> -->
                <h5 class="mt-2 mb-0">Quản lý phòng ban</h5>
            </div>
            <hr>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="#" class="nav-link active" id="overviewTab">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        Tổng quan
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link" id="nhanvienTab">
                        <i class="fas fa-users me-2"></i>
                        Thông tin nhân viên
                    </a>
                </li>
                <li>
                    <a href="#" class="nav-link" id="chamcongTab">
                        <i class="far fa-calendar-alt me-2"></i>
                        Chấm công
                    </a>
                </li>
            </ul>
            <hr>
        </div>

        <!-- Nội dung chính -->
        <div class="main-content">
            <!-- Thanh điều hướng trên cùng -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white mb-4">
                <div class="container-fluid">
                    <button class="btn btn-link text-dark" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="d-flex align-items-center">
                        <!-- <span class="me-3">Xin chào, <strong><?php echo e(Auth::user()->name); ?></strong></span> -->
                        <div class="dropdown">
                            <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" 
                               id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle" style="font-size: 1.5rem;"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end text-small shadow">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Hồ sơ</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="<?php echo e(route('dang_xuat')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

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
</html><?php /**PATH C:\xampp\htdocs\DET\resources\views/truongphong/dashboard.blade.php ENDPATH**/ ?>