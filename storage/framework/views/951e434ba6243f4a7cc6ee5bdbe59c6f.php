

<?php $__env->startSection('title', 'Quản Lý Tài Khoản'); ?>
<?php $__env->startSection('page_title', 'Quản Lý Tài Khoản'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users"></i> Quản Lý Tài Khoản
        </h1>
        <a href="<?php echo e(route('admin.nguoi-dung.create')); ?>" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Thêm Tài Khoản
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Tổng Tài Khoản</h6>
                            <h2 class="mb-0"><?php echo e($tongNguoiDung ?? 0); ?></h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Đang Hoạt Động</h6>
                            <h2 class="mb-0"><?php echo e($dangHoatDong ?? 0); ?></h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Đã Khóa</h6>
                            <h2 class="mb-0"><?php echo e($daKhoa ?? 0); ?></h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-lock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-filter"></i> Bộ Lọc & Tìm Kiếm</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.nguoi-dung.index')); ?>">
                <div class="row">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Mã NV, tên hoặc email" 
                               value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="phong_ban_id" class="form-label">Phòng Ban</label>
                        <select class="form-select" id="phong_ban_id" name="phong_ban_id">
                            <option value="">Tất cả phòng ban</option>
                            
                            <?php $__currentLoopData = $phongBans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phongBan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($phongBan->id); ?>" <?php echo e(request('phong_ban_id') == $phongBan->id ? 'selected' : ''); ?>>
                                    <?php echo e($phongBan->ten_phong); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="trang_thai" class="form-label">Trạng Thái</label>
                        <select class="form-select" id="trang_thai" name="trang_thai">
                            <option value="">Tất cả</option>
                            <option value="1" <?php echo e(request('trang_thai') == '1' ? 'selected' : ''); ?>>Đang hoạt động</option>
                            <option value="0" <?php echo e(request('trang_thai') === '0' ? 'selected' : ''); ?>>Đã khóa</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                        <a href="<?php echo e(route('admin.nguoi-dung.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-sync-alt"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Department List -->
    <!-- <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-building"></i> Danh Sách Tài Khoản Phòng Ban</h5>
        </div>
        <div class="card-body">
            <?php if($phongBans->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>STT</th>
                                <th>Mã Phòng Ban</th>
                                <th>Tên Phòng Ban</th>
                                <th>Email</th>
                                <th>Trạng Thái</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $phongBans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $phongBan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($phongBan->user): ?>
                                <tr>
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><?php echo e($phongBan->ma_phong); ?></td>
                                    <td><?php echo e($phongBan->ten_phong); ?></td>
                                    <td><?php echo e($phongBan->user->email); ?></td>
                                    <td>
                                        <?php if($phongBan->user->is_active): ?>
                                            <span class="badge bg-success">Hoạt động</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Đã khóa</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <form action="<?php echo e(route('admin.phong-ban.reset-password', $phongBan->user)); ?>" method="POST" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-sm btn-primary" title="Đặt lại mật khẩu">
                                                    <i class="fas fa-key"></i>
                                                </button>
                                            </form>
                                            <form action="<?php echo e(route('admin.phong-ban.destroy-account', $phongBan->user)); ?>" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản phòng ban này?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-3">
                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Không có tài khoản phòng ban nào</h5>
                </div>
            <?php endif; ?>
        </div>
    </div> -->

    <!-- User List -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list"></i> Danh Sách Tài Khoản</h5>
        </div>
        <div class="card-body">
            <?php if($users->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>STT</th>
                                <th>Mã NV</th>
                                <th>Họ Tên</th>
                                <th>Email</th>
                                <th>Phòng Ban</th>
                                <th>Chức Vụ</th>
                                <th>Trạng Thái</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e(($users->currentPage() - 1) * $users->perPage() + $loop->iteration); ?></td>
                                <td><?php echo e($user->nhanVien->ma_nhan_vien ?? 'N/A'); ?></td>
                                <td><?php echo e($user->nhanVien->ho_ten ?? $user->name); ?></td>
                                <td><?php echo e($user->email); ?></td>
                                <td><?php echo e($user->nhanVien->phongBan->ten_phong ?? 'N/A'); ?></td>
                                <td><?php echo e($user->nhanVien->chucVu->ten_chuc_vu ?? 'N/A'); ?></td>
                                <td>
                                    <?php if($user->is_active): ?>
                                        <span class="badge bg-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Đã khóa</span>
                                    <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                          
            
                                            <form action="<?php echo e(route('admin.nguoi-dung.toggle-status', $user->id)); ?>" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Bạn có chắc muốn <?php echo e($user->is_active ? 'khóa' : 'mở khóa'); ?> tài khoản này?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <button type="submit" 
                                                        class="btn btn-sm <?php echo e($user->is_active ? 'btn-secondary' : 'btn-success'); ?>" 
                                                        title="<?php echo e($user->is_active ? 'Khóa tài khoản' : 'Mở khóa tài khoản'); ?>">
                                                    <i class="fas <?php echo e($user->is_active ? 'fa-lock' : 'fa-lock-open'); ?>"></i>
                                                </button>
                                            </form>
                                                <form action="<?php echo e(route('admin.nguoi-dung.reset-password', $user->id)); ?>" method="POST" class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn btn-sm btn-primary" title="Đặt lại mật khẩu">
                                                        <i class="fas fa-key"></i>
                                                    </button>
                                                </form>
                                            <?php if(!$user->is_admin): ?>
                                            <form action="<?php echo e(route('admin.nguoi-dung.destroy', $user->id)); ?>" 
                                                    method="POST" 
                                                    class="d-inline"
                                                    onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản này?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Hiển thị <?php echo e($users->firstItem()); ?> - <?php echo e($users->lastItem()); ?> của <?php echo e($users->total()); ?> người dùng
                        </small>
                    </div>
                    <div>
                        <?php echo e($users->withQueryString()->links()); ?>

                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Không tìm thấy người dùng nào</h5>
                    <p class="text-muted">Hãy tạo người dùng mới!</p>
                    <a href="<?php echo e(route('admin.nguoi-dung.create')); ?>" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Thêm Người Dùng
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function () {
    // 🟢 Thêm người dùng (chuyển đến form thêm)
    $('a[href="<?php echo e(route('admin.nguoi-dung.create')); ?>"]').on('click', function (e) {
        e.preventDefault();
        window.location.href = "<?php echo e(route('admin.nguoi-dung.create')); ?>";
    });

    // 🔒 Khóa / Mở khóa tài khoản
    $('form[action*="toggle-status"]').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function (res) {
                Swal.fire({
                    icon: res.success ? 'success' : 'warning',
                    title: res.message,
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => window.location.reload());
            },
            error: function (err) {
                Swal.fire('Lỗi', 'Không thể thay đổi trạng thái!', 'error');
            }
        });
    });

    // 🔑 Reset mật khẩu
    $('form[action*="reset-password"]').on('submit', function (e) {
        e.preventDefault();
        const form = $(this);
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            success: function (res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công',
                    text: res.message || 'Đã đặt lại mật khẩu về mặc định 12345',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => window.location.reload());
            },
            error: function (xhr) {
                let errorMsg = 'Không thể reset mật khẩu!';
                if (xhr.status === 403) {
                    errorMsg = 'Không có quyền thực hiện thao tác này';
                }
                Swal.fire('Lỗi', errorMsg, 'error');
            }
        });
    });            
            if (confirm('Bạn có chắc muốn xóa tài khoản này?')) {
                const form = this;
                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.html();
                
                // Disable button và hiển thị loading
                submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
                
                $.ajax({
                    url: $(form).attr('action'),
                    method: 'POST',
                    data: $(form).serialize(),
                    success: function() {
                        // Tải lại trang khi xóa thành công
                        location.reload();
                    },
                    error: function(xhr) {
                        // Bật lại button và khôi phục text gốc
                        submitBtn.prop('disabled', false).html(originalText);
                        alert('Có lỗi xảy ra khi xóa tài khoản: ' + (xhr.responseJSON?.message || 'Lỗi không xác định'));
                    }
                });
            }
            
            return false;
    // Xóa tài khoản
    $('form[action*="destroy"]').on('submit', function(e) {
        e.preventDefault();
        
        if (confirm('Bạn có chắc muốn xóa tài khoản này?')) {
            const form = this;
            const submitBtn = $(form).find('button[type="submit"]');
            const originalText = submitBtn.html();
            
            // Hiển thị loading
           submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            // Gửi form thông thường thay vì AJAX
            form.submit();
        }
        
        return false;
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/nguoi-dung/index.blade.php ENDPATH**/ ?>