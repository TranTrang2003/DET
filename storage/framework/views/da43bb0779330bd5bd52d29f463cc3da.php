<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Dashboard Nhân viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: rgb(249, 250, 248);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: rgb(31, 135, 196);
            color: #fff;
            transition: all 0.3s;
            position: fixed;
            width: 280px;
            z-index: 1000;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 15px;
            border-radius: 5px;
            transition: all 0.2s ease-in-out;
        }
        .sidebar .nav-link:hover, 
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            font-weight: 700;
            text-decoration: none;
            transform: translateX(5px);
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            border-left: 3px solid #fff;
        }
        .sidebar .nav-link i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }
        .user-info {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 10px;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }
        .main-content {
            margin-left: 280px;
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s;
        }
        .top-navbar {
            background: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 0.8rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .content-wrapper {
            margin-top: 20px;
        }
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 1.5rem;
            background: #fff;
        }
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1rem 1.25rem;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -280px;
            }
            .sidebar.show {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }
        }
    </style>
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user text-white"></i>
                </div>
                <h6 class="mb-0"><?php echo e($user->name); ?></h6>
                <small class="text-white-50">Nhân viên</small>
            </div>
            
            <div class="mt-4">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="<?php echo e(route('nhanvien.dashboard')); ?>" class="nav-link <?php echo e(request()->is('nhanvien/dashboard*') ? 'active' : ''); ?>">
                            <i class="fas fa-tachometer-alt"></i> Tổng quan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo e(route('nhanvien.thongtin.index')); ?>" class="nav-link <?php echo e(request()->is('nhanvien/thong-tin*') ? 'active' : ''); ?>">
                            <i class="fas fa-user"></i> Thông tin cá nhân
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo e(route('nhanvien.chamcong.index')); ?>" class="nav-link <?php echo e(request()->is('nhanvien/cham-cong*') ? 'active' : ''); ?>">
                            <i class="far fa-calendar-alt"></i> Chấm công - lương
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Overlay for mobile -->
        <div class="sidebar-overlay"></div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg top-navbar">
                <div class="container-fluid px-0">
                    <button class="btn btn-link text-dark d-md-none" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <div class="ms-auto d-flex align-items-center">
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" 
                               id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="me-2 text-end">
                                    <div class="fw-bold"><?php echo e($user->name); ?></div>
                                    <small class="text-muted">Nhân viên</small>
                                </div>
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-user text-muted"></i>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userDropdown">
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

            <!-- Page Content -->
            <div class="content-wrapper">
                <?php echo $__env->yieldContent('content'); ?>
                
                <?php if(request()->is('nhanvien/dashboard*') || request()->is('nhanvien') || request()->is('/')): ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Tổng quan</h4>
                    <div class="text-muted small">
                        <i class="far fa-calendar-alt me-1"></i>
                        <span id="current-date"><?php echo e(now()->format('d/m/Y')); ?></span>
                    </div>
                </div>

                <!-- Thông tin cá nhân -->
                <div class="card" id="thong-tin">
                    <div class="card-header">
                        <span><i class="fas fa-user me-2"></i>Thông tin cá nhân</span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <h5>Họ và tên</h5>
                                    <p class="mb-0"><?php echo e($user->name); ?></p>
                                </div>
                                <div class="mb-3">
                                    <h5>Email</h5>
                                    <p class="mb-0"><?php echo e($user->email); ?></p>
                                </div>
                                <div class="mb-3">
                                    <h5>Phòng ban</h5>
                                    <p class="mb-0"><?php echo e($user->department ?? 'Chưa cập nhật'); ?></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <h5>Chức vụ</h5>
                                    <p class="mb-0"><?php echo e($user->position ?? 'Nhân viên'); ?></p>
                                </div>
                                <div class="mb-3">
                                    <h5>Ngày vào làm</h5>
                                    <p class="mb-0"><?php echo e($user->join_date ?? 'Chưa cập nhật'); ?></p>
                                </div>
                                <div class="mb-3">
                                    <h5>Số điện thoại</h5>
                                    <p class="mb-0"><?php echo e($user->phone ?? 'Chưa cập nhật'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
            document.querySelector('.sidebar-overlay').style.display = 'block';
        });

        // Close sidebar when clicking overlay
        document.querySelector('.sidebar-overlay').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.remove('show');
            this.style.display = 'none';
        });

        // Update current date
        function updateCurrentDate() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            document.getElementById('current-date').textContent = 
                now.toLocaleDateString('vi-VN', options);
        }
        
        updateCurrentDate();

        // Toggle sidebar on window resize
        function handleResize() {
            if (window.innerWidth > 768) {
                document.querySelector('.sidebar').classList.remove('show');
                document.querySelector('.sidebar-overlay').style.display = 'none';
            }
        }
        
        window.addEventListener('resize', handleResize);
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\DET\resources\views/layouts/nhanvien.blade.php ENDPATH**/ ?>