<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Trang quản trị - Hệ thống quản lý nhân sự'); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f9faf8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            min-height: 100vh;
        }

        /* Layout chính */
        #wrapper {
            display: flex;
            min-height: 100vh;
            position: relative;
        }

        /* Sidebar cố định bên trái */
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

        /* Tùy chỉnh thanh cuộn */
        #sidebar::-webkit-scrollbar {
            width: 6px;
        }

        #sidebar::-webkit-scrollbar-track {
            background: #1a6ea0;
        }

        #sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        #sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        /* Nội dung chính */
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

        /* Card styles */
        .stat-card {
            border-radius: 8px;
            color: white;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        /* Style cho checkbox */
        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            vertical-align: middle;
            margin: 0;
            cursor: pointer;
        }

        /* Căn giữa nội dung cột checkbox */
        th:first-child, 
        td:first-child {
            text-align: center;
            width: 50px;
        }

        /* Đảm bảo checkbox không bị ẩn bởi các CSS khác */
        .form-check-input {
            opacity: 1 !important;
            position: static !important;
            margin: 0 !important;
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

    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-primary text-white">
                <strong class="me-auto">Thông báo mới</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toast-message"></div>
        </div>
    </div>

<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column" id="sidebar">   
            <div class="user-info">
                <h5 class="mb-1"><?php echo e(Auth::user()->name); ?></h5>
                <div class="user-role">Quản trị viên</div>
            </div>
            <hr class="my-0 bg-white-50">
            <ul class="nav nav-pills flex-column mb-auto p-3">
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Tổng quan</span>
                    </a>
                </li>
                
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="#" id="notificationsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div id="notification-bell" data-count="0">
                                <i class="fas fa-bell fa-lg"></i>
                                
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown" id="notifications-list">
                            <li class="dropdown-header">Thông báo</li>
                            <li><span class="dropdown-item text-muted" id="no-notify">Không có thông báo mới</span></li>
                        </ul>
                    </li>
                
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.nguoi-dung.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.nguoi-dung.*') ? 'active' : ''); ?>">
                        <i class="fas fa-users"></i>
                        <span>Quản lý tài khoản</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.nhan-vien.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.nhan-vien.*') ? 'active' : ''); ?>">
                        <i class="fas fa-user-tie"></i>
                        <span>Thông tin nhân viên</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.phong-ban.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.phong-ban.*') ? 'active' : ''); ?>">
                        <i class="fas fa-building"></i>
                        <span>Phòng ban</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.chuc-vu.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.chuc-vu.*') ? 'active' : ''); ?>">
                        <i class="fas fa-briefcase"></i>
                        <span>Chức vụ</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.ung-vien.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.ung-vien.*') ? 'active' : ''); ?>">
                        <i class="fas fa-user-graduate"></i>
                        <span>Ứng viên</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.hop-dong.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.hop-dong.*') ? 'active' : ''); ?>">
                        <i class="fas fa-file-contract"></i>
                        <span>Hợp đồng</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.cham-cong.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.cham-cong.*') ? 'active' : ''); ?>">
                        <i class="far fa-calendar-alt"></i>
                        <span>Chấm công </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.luong.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.luong.*') ? 'active' : ''); ?>">
                        <i class="far fa-calendar-alt"></i>
                        <span>Lương </span>
                    </a>
                </li>
            </ul>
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
                        
                        <!-- Notification Dropdown -->
                        <div class="ms-auto d-flex align-items-center">
                            <div class="dropdown me-3">
                                <a class="nav-link" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-bell"></i>
                                    <?php if(auth()->guard()->check()): ?>
                                        <?php if(auth()->user()->unreadNotifications->count() > 0): ?>
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                <?php echo e(auth()->user()->unreadNotifications->count()); ?>

                                            </span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationsDropdown">
                                    <?php if(auth()->guard()->check()): ?>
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
                                    <?php endif; ?>
                                </ul>
                            </div>
                            
                            <!-- Logout Button -->
                            <form action="<?php echo e(route('dang_xuat')); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-danger text-white fw-bold px-3 py-1">
                                    Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="container-fluid py-3">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>

    <!-- jQuery PHẢI ĐƯỢC LOAD ĐẦU TIÊN -->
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
        $(document).ready(function() {
            // Khởi tạo Select2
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

            // Toggle sidebar
            $('#sidebarToggle').click(function() {
                $('#sidebar').toggleClass('show');
            });

            // Close sidebar when clicking outside on mobile
            $(document).click(function(event) {
                if ($(window).width() < 992) {
                    if (!$(event.target).closest('#sidebar').length && !$(event.target).closest('#sidebarToggle').length) {
                        $('#sidebar').removeClass('show');
                    }
                }
            });

            // Xử lý mark as read notification
            $('.mark-as-read').click(function(e) {
                e.preventDefault();
                const notificationId = $(this).data('id');
                // Gọi API đánh dấu đã đọc
                fetch(`/notifications/${notificationId}/mark-as-read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        $(this).closest('li').fadeOut();
                    }
                });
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

<?php $__env->startPush('scripts'); ?>
<!-- <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
<script>
    // Bật log để debug (tuỳ chọn)
    Pusher.logToConsole = true;

    // Khởi tạo Pusher với key/cluster từ config (đã đọc từ .env)
 const pusher = new Pusher('0b54b4db6210829f1a42', {
    cluster: 'ap1',
    forceTLS: true,
    encrypted: true
  });

    const channel = pusher.subscribe('applicants');

    channel.bind('new.applicant', function (data) {
        console.log('New applicant:', data);

        // Bell + badge
        const bell = document.getElementById('notification-bell');
        if (bell) {
            let count = parseInt(bell.getAttribute('data-count') || '0', 10) + 1;
            bell.setAttribute('data-count', count);

            let badge = bell.querySelector('.badge');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger';
                bell.appendChild(badge);
            }
            badge.textContent = count > 9 ? '9+' : count;
        }

        // Dropdown
        const list = document.getElementById('notifications-list');
        const empty = document.getElementById('no-notify');
        if (empty) empty.remove();

        const li = document.createElement('li');
        const a = document.createElement('a');
        a.className = 'dropdown-item';
        a.href = data.url;
        a.textContent = `Ứng viên mới: ${data.ungVien.ho_ten} - ${data.ungVien.vi_tri_ung_tuyen}`;
        li.appendChild(a);
        list.prepend(li);

        // Toast
        const toastEl = document.getElementById('liveToast');
        if (toastEl) {
            const toast = new bootstrap.Toast(toastEl);
            document.getElementById('toast-message').textContent =
                `Có ứng viên mới: ${data.ungVien.ho_ten} - ${data.ungVien.vi_tri_ung_tuyen}`;
            toast.show();
        }
    });
</script>
<?php $__env->stopPush(); ?> -->

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\DET\resources\views/layouts/admin.blade.php ENDPATH**/ ?>