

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
                    <div class="d-flex justify-content-center mt-3">
                        <?php echo e($phongBans->links()); ?>

                    </div>
                </div>
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <button type="submit" id="createPhongBanAccount" class="btn btn-primary">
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
                    <div class="d-flex justify-content-center mt-3">
                        <?php echo e($nhanViens->links()); ?>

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
<style>
    .table td:first-child, 
    .table th:first-child {
        text-align: center;
        vertical-align: middle;
        width: 50px;
    }
    .form-check-input {
        width: 1.2em;
        height: 1.2em;
        cursor: pointer;
    }
    .btn-loading:after {
        content: "";
        display: inline-block;
        width: 1em;
        height: 1em;
        border: 2px solid currentColor;
        border-radius: 50%;
        border-top-color: transparent;
        margin-left: 0.5em;
        animation: spin 0.8s linear infinite;
        vertical-align: middle;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    .card-header {
        font-weight: 600;
    }
    .table th {
        font-weight: 600;
        background-color: #f8f9fa;
    }
    .table td, .table th {
        vertical-align: middle;
    }
    .badge {
        font-weight: 500;
        padding: 0.4em 0.65em;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<?php if(!isset($jqueryLoaded)): ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php $jqueryLoaded = true ?>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function () {
    // Department checkboxes
    $('#checkAllPhongBan').on('change', function() {
        const isChecked = $(this).prop('checked');
        $('.phong-ban-checkbox').prop('checked', isChecked);
    });

    // Employee checkboxes
    $('#checkAllNhanVien').on('change', function() {
        const isChecked = $(this).prop('checked');
        $('.nhan-vien-checkbox').prop('checked', isChecked);
    });

    // Department account creation
    $('#createPhongBanAccount').on('click', function() {
        const selected = $('.phong-ban-checkbox:checked');
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ Vui lòng chọn ít nhất một phòng ban!',
                confirmButtonText: 'Đã hiểu'
            });
            return;
        }

        const btn = $(this);
        const btnText = btn.html();
        
        btn.prop('disabled', true)
           .html('<span class="btn-loading"></span> Đang xử lý...');

        // Prepare form data
        const formData = new FormData();
        formData.append('_token', '<?php echo e(csrf_token()); ?>');
        selected.each(function() {
            formData.append('phong_ban_ids[]', $(this).val());
        });

        // Send AJAX request
        $.ajax({
            url: '<?php echo e(route("admin.phong-ban.tao-tai-khoan")); ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công!',
                    text: 'Đã tạo tài khoản cho ' + selected.length + ' phòng ban',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.reload();
                });
            },
            error: function(xhr) {
                let errorMessage = 'Đã xảy ra lỗi khi tạo tài khoản';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: errorMessage,
                    confirmButtonText: 'Đã hiểu'
                });
            },
            complete: function() {
                btn.prop('disabled', false).html(btnText);
            }
        });
    });

    // Employee form submission
    $('#createUserForm').on('submit', function(e) {
        e.preventDefault();

        const selected = $('.nhan-vien-checkbox:checked');
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ Vui lòng chọn ít nhất một nhân viên!',
                confirmButtonText: 'Đã hiểu'
            });
            return;
        }

        const btn = $('#submitBtn');
        const btnText = btn.html();
        
        btn.prop('disabled', true)
           .html('<span class="btn-loading"></span> Đang xử lý...');
        
        // Submit the form
        this.submit();
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/nguoi-dung/create.blade.php ENDPATH**/ ?>