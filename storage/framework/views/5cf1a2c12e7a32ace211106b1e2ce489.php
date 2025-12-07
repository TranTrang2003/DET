<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Trang quản trị - Hệ thống quản lý nhân sự'); ?></title>


    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="<?php echo e(asset('css/admin.css')); ?>" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index:1080">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-primary text-white">
                <strong class="me-auto">Thông báo mới</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toast-message"></div>
        </div>
    </div>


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
                    <a href="<?php echo e(route('admin.ung-vien.index')); ?>"
                    class="nav-link position-relative <?php echo e(request()->routeIs('admin.ung-vien.*') ? 'active' : ''); ?>">
                        <i class="fas fa-user-graduate"></i>
                        <span>Ứng viên</span>
                        <?php if(isset($ungVienDangXuLyCount) && $ungVienDangXuLyCount > 0): ?>
                            <span class="badge bg-danger badge-applicant">
                                <?php echo e($ungVienDangXuLyCount > 9 ? '9+' : $ungVienDangXuLyCount); ?>

                            </span>
                        <?php endif; ?>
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
                <li class="nav-item">
                    <a href="<?php echo e(route('admin.cuu-nhan-vien.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.cuu-nhan-vien.*') ? 'active' : ''); ?>">
                        <i class="fas fa-user-tie"></i>
                        <span>Cựu nhân viên</span>
                    </a>
                </li>
                <li>
                <div class="mt-auto p-3">
                    <form action="<?php echo e(route('dang_xuat')); ?>" method="POST" class="w-100">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline-light w-100">
                            <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                        </button>
                    </form>
                 </div>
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
                    </div>
                </div>
            </nav>


            <!-- Page Content -->
            <div class="container-fluid py-3">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>


    <!-- Scripts: giữ các thư viện cần thiết -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    
    <script>
        window.csrfToken = '<?php echo e(csrf_token()); ?>';
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': window.csrfToken }
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <script>
        $(function(){
            $('.select2').select2({ theme: 'bootstrap-5' });
            $('.datatable').DataTable({ responsive:true, language:{ url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json' } });


            $('#sidebarToggle').on('click', function(){ $('#sidebar').toggleClass('show'); });
            $(document).on('click', function(e){
                if ($(window).width() < 992 && !$(e.target).closest('#sidebar, #sidebarToggle').length) {
                    $('#sidebar').removeClass('show');
                }
            });


            // mark-as-read nếu có (delegation)
            $(document).on('click', '.mark-as-read', function(e){
                e.preventDefault();
                const id = $(this).data('id');
                fetch(`/notifications/${id}/mark-as-read`, { method:'POST', headers:{ 'X-CSRF-TOKEN': window.csrfToken, 'Content-Type':'application/json' } })
                    .then(res => res.json()).then(data => { if (data.success) $(e.currentTarget).closest('li').fadeOut(); });
            });
        });


        <?php if(session('success')): ?>
            Swal.fire({ icon:'success', title:'Thành công!', text:'<?php echo e(session('success')); ?>', showConfirmButton:false, timer:3000 });
        <?php endif; ?>


        <?php if($errors->any()): ?>
            Swal.fire({ icon:'error', title:'Lỗi!', html:'<?php echo implode("<br>", $errors->all()); ?>', confirmButtonText:'Đóng' });
        <?php endif; ?>
    </script>


    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>



<?php /**PATH C:\xampp\htdocs\DET\resources\views/layouts/admin.blade.php ENDPATH**/ ?>