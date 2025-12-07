

<?php $__env->startSection('title', 'Cựu Nhân Viên'); ?>
<?php $__env->startSection('page_title', 'Cựu Nhân Viên'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-times"></i> Cựu Nhân Viên
        </h1>
        <div></div>
    </div>

    <!-- Statistics Cards (only resigned) -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Cựu nhân viên</h6>
                            <h2 class="mb-0"><?php echo e($nghiViec); ?></h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-times fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bộ lọc và Tìm kiếm (không có trạng thái) -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-filter"></i> Bộ Lọc & Tìm Kiếm</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.cuu-nhan-vien.index')); ?>">
                <div class="row">
                    <div class="col-md-5">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <input type="text" class="form-control" id="search" name="search"
                               placeholder="Mã nhân viên hoặc Họ tên" value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="phong_ban_id" class="form-label">Phòng ban</label>
                        <select class="form-select" id="phong_ban_id" name="phong_ban_id">
                            <option value="">Tất cả</option>
                            <?php $__currentLoopData = ($phongBans ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phongBan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($phongBan->id); ?>" <?php echo e(request('phong_ban_id') == $phongBan->id ? 'selected' : ''); ?>>
                                    <?php echo e($phongBan->ten_phong ?? $phongBan->ten_phong_ban ?? ('PB#'.$phongBan->id)); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                        <a href="<?php echo e(route('admin.cuu-nhan-vien.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách cựu nhân viên -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list"></i> Danh Sách Cựu Nhân Viên</h5>
        </div>
        <div class="card-body">
            <?php if(($nhanViens->count() ?? 0) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>STT</th>
                                <th>Mã Nhân Viên</th>
                                <th>Họ và Tên</th>
                                <th>CCCD</th>
                                <th>Chức vụ</th>
                                <th>Phòng Ban</th>
                                <th>Ngày nghỉ việc</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $nhanViens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nhanVien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e(($nhanViens->currentPage() - 1) * $nhanViens->perPage() + $loop->iteration); ?></td>
                                    <td><span class="badge bg-info"><?php echo e($nhanVien->ma_nhan_vien); ?></span></td>
                                    <td><?php echo e($nhanVien->ho_ten); ?></td>
                                    <td><?php echo e($nhanVien->cccd ?: 'Chưa cập nhật'); ?></td>
                                    <td><?php echo e($nhanVien->chucVu->ten_chuc_vu ?? 'Chưa cập nhật'); ?></td>
                                    <td><?php echo e($nhanVien->phongBan->ten_phong ?? $nhanVien->phongBan->ten_phong_ban ?? 'Chưa phân công'); ?></td>
                                    <td><?php echo e($nhanVien->ngay_nghi_viec ? \Carbon\Carbon::parse($nhanVien->ngay_nghi_viec)->format('d/m/Y') : '-'); ?></td>
                                    <td>
                                        <a href="<?php echo e(route('admin.cuu-nhan-vien.show', $nhanVien->id)); ?>" class="btn btn-sm btn-info" title="Xem chi tiết">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small>Hiển thị <?php echo e($nhanViens->firstItem()); ?>–<?php echo e($nhanViens->lastItem()); ?> / <?php echo e($nhanViens->total()); ?></small>
                    <?php echo e($nhanViens->onEachSide(1)->links('pagination::bootstrap-5')); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-user-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Không có cựu nhân viên nào</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/cuu-nhan-vien/index.blade.php ENDPATH**/ ?>