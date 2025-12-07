<!DOCTYPE html>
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
               
                <li class="nav-item">
                    <?php
                        $__unlockCount = \App\Models\ChamCong::where('phong_ban_id', auth()->user()->phong_ban_id ?? null)
                            ->where('trang_thai', 'nhap')
                            ->whereNotNull('ly_do')
                            ->count();
                    ?>
                    <a href="<?php echo e(route('quanlyphongban.chamcong.index')); ?>" class="nav-link <?php echo e(request()->routeIs('quanlyphongban.chamcong.*') ? 'active' : ''); ?>">
                        <i class="far fa-calendar-alt"></i>
                        <span>Chấm công</span>
                        <?php if($__unlockCount > 0): ?>
                            <span class="badge bg-danger ms-2"><?php echo e($__unlockCount); ?></span>
                        <?php endif; ?>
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
    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.21/lodash.min.js"></script>
    <!-- Toastr -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

        <script>
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000"
            };
        </script>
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
    <?php if(auth()->guard()->check()): ?>
    <li class="nav-item dropdown">
        <a class="nav-link" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-bell"></i>
            <?php if(auth()->user()->unreadNotifications->count() > 0): ?>
                <span class="badge bg-danger"><?php echo e(auth()->user()->unreadNotifications->count()); ?></span>
            <?php endif; ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
            <?php $__empty_1 = true; $__currentLoopData = auth()->user()->unreadNotifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <li>
                    <a class="dropdown-item" href="<?php echo e($notification->data['url']); ?>">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <div class="small text-muted"><?php echo e($notification->data['title']); ?></div>
                                <?php echo e($notification->data['message']); ?>

                            </div>
                            <button class="btn btn-link mark-as-read" data-id="<?php echo e($notification->id); ?>">
                                <i class="fas fa-check"></i>
                            </button>
                        </div>
                    </a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <li><span class="dropdown-item">Không có thông báo mới</span></li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\DET\resources\views/layouts/quanlyphongban.blade.php ENDPATH**/ ?>