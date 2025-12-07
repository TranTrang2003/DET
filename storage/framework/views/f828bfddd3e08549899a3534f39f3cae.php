

<?php $__env->startSection('title', 'Thêm Tài Khoản'); ?>
<?php $__env->startSection('page_title', 'Thêm Tài Khoản'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Department Creation Form -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-building"></i> Tạo Tài Khoản Phòng Ban</h5>
            <a href="<?php echo e(route('admin.nguoi-dung.index')); ?>" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
        </div>
        <div class="card-body">
            <?php if($phongBans->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">
                                    <input type="checkbox" id="checkAllPhongBan" class="form-check-input">
                                </th>
                                <th>Mã Phòng Ban</th>
                                <th>Tên Phòng Ban</th>
                                <th>Email Dự Kiến</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $phongBans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phongBan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="text-center">
                                    <input type="checkbox" name="phong_ban_ids[]" value="<?php echo e($phongBan->id); ?>" 
                                        class="form-check-input phong-ban-checkbox">
                                </td>
                                <td><?php echo e($phongBan->ma_phong); ?></td>
                                <td><?php echo e($phongBan->ten_phong); ?></td>
                                <td><?php echo e($phongBan->email_du_kien ?? $phongBan->getEmailDuKienAttribute()); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    <!-- Phan trang -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-3">
                        <small class="text-muted mb-0">
                            Hiển thị <?php echo e($phongBans->firstItem()); ?>–<?php echo e($phongBans->lastItem()); ?> trên tổng <?php echo e($phongBans->total()); ?> phòng ban
                        </small>
                        <div>
                            <?php echo e($phongBans->onEachSide(1)->links()); ?>

                        </div>
                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <button type="button" id="createPhongBanAccount" class="btn btn-primary" data-url="<?php echo e(route('admin.phong-ban.tao-tai-khoan')); ?>">
                        <i class="fas fa-plus-circle"></i> Tạo Tài Khoản Phòng Ban
                    </button>
                    <small class="text-muted">  
                        (*) Mật khẩu mặc định cho tài khoản mới là <strong>12345</strong>
                    </small>
                </div>
            <?php else: ?>
                <div class="text-center py-3">
                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Tất cả phòng ban đã có tài khoản</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Employee Creation Form -->
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-user-plus"></i> Tạo Tài Khoản Nhân Viên</h5>
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('admin.nguoi-dung.store')); ?>" method="POST" id="createUserForm">
                <?php echo csrf_field(); ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th width="5%">
                                    <input type="checkbox" id="checkAllNhanVien" class="form-check-input">
                                </th>
                                <th>Mã NV</th>
                                <th>Họ và tên</th>
                                <th>Trạng thái</th>
                                <th>Email dự kiến</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $nhanViens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nhanVien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $email = strtolower(Str::slug($nhanVien->ho_ten)) . '_' . $nhanVien->ma_nhan_vien . '@gmail.com';
                                ?>
                                <tr>
                                    <td class="text-center">
                                        <input type="checkbox" 
                                               class="form-check-input nhan-vien-checkbox" 
                                               name="nhan_vien_ids[]" 
                                               value="<?php echo e($nhanVien->id); ?>">
                                    </td>
                                    <td><?php echo e($nhanVien->ma_nhan_vien); ?></td>
                                    <td><?php echo e($nhanVien->ho_ten); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo e($nhanVien->trang_thai === 'dang_lam_viec' ? 'success' : 'secondary'); ?>">
                                            <?php echo e($nhanVien->ten_trang_thai); ?>

                                        </span>
                                    </td>
                                    <td><small><?php echo e($email); ?></small></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Không có nhân viên nào cần tạo tài khoản.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <!-- Phan trang -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-3">
                        <small class="text-muted mb-0">
                            Hiển thị <?php echo e($nhanViens->firstItem()); ?>–<?php echo e($nhanViens->lastItem()); ?> trên tổng <?php echo e($nhanViens->total()); ?> nhân viên
                        </small>
                        <div>
                            <?php echo e($nhanViens->onEachSide(1)->links()); ?>

                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <button type="submit" id="submitBtn" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Tạo Tài Khoản Nhân Viên
                    </button>
                    <small class="text-muted">  
                        (*) Mật khẩu mặc định cho tài khoản mới là <strong>12345</strong>
                    </small>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/nguoi-dung.css')); ?>">
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/nguoi-dung.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/nguoi-dung/create.blade.php ENDPATH**/ ?>