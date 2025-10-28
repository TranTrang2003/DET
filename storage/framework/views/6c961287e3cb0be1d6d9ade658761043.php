

<?php $__env->startSection('title', 'Danh sách nhân viên phòng ban'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users"></i> Quản Lý Nhân Viên
        </h1>
        <div>
            <button class="btn btn-success" onclick="exportExcel()">
                <i class="fas fa-file-excel"></i> Xuất Excel
            </button>
        </div>
    </div>

    <!-- Thống kê -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Tổng Nhân Viên</h6>
                            <h2 class="mb-0"><?php echo e($tongNhanVien); ?></h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Đang Làm Việc</h6>
                            <h2 class="mb-0"><?php echo e($dangLamViec); ?></h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Đã Nghỉ Việc</h6>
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

    <!-- Bộ lọc và Tìm kiếm -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-filter"></i> Bộ Lọc & Tìm Kiếm</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('quanlyphongban.nhanvien.index')); ?>">
                <div class="row">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Mã nhân viên hoặc Họ tên" 
                               value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="trang_thai" class="form-label">Trạng thái</label>
                        <select class="form-select" id="trang_thai" name="trang_thai">
                            <option value="">Tất cả</option>
                            <option value="dang_lam_viec" <?php echo e(request('trang_thai') == 'dang_lam_viec' ? 'selected' : ''); ?>>Đang làm việc</option>
                            <option value="da_nghi_viec" <?php echo e(request('trang_thai') == 'da_nghi_viec' ? 'selected' : ''); ?>>Đã nghỉ việc</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                        <a href="<?php echo e(route('quanlyphongban.nhanvien.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách nhân viên -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list"></i> Danh Sách Nhân Viên</h5>
        </div>
        <div class="card-body">
            <?php if($nhanViens->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>STT</th>
                                <th>Mã NV</th>
                                <th>Họ và tên</th>
                                <th>CCCD</th>
                                <th>Chức vụ</th>
                                <th>Email</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $nhanViens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $nhanVien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($nhanViens->firstItem() + $index); ?></td>
                                    <td>NV<?php echo e(str_pad($nhanVien->id, 4, '0', STR_PAD_LEFT)); ?></td>
                                    <td><?php echo e($nhanVien->ho_ten); ?></td>
                                    <td><?php echo e($nhanVien->cccd); ?></td>
                                    <td><?php echo e($nhanVien->chucVu->ten_chuc_vu ?? 'N/A'); ?></td>
                                    <td><?php echo e($nhanVien->email); ?></td>
                                    <td>
                                        <?php if($nhanVien->trang_thai == 'dang_lam_viec'): ?>
                                            <span class="badge bg-success">Đang làm việc</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Nghỉ việc</span>
                                        <?php endif; ?>
                                    </td>
                            
                                    <td>
                                        <a href="<?php echo e(route('quanlyphongban.nhanvien.show', $nhanVien->id)); ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i> Xem chi tiết
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Phân trang -->
                <div class="mt-3">
                    <?php echo e($nhanViens->appends(request()->query())->links()); ?>

                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    Không có nhân viên nào trong phòng ban của bạn.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function exportExcel() {
    // Thêm tham số tìm kiếm nếu có
    const searchParams = new URLSearchParams(window.location.search);
    searchParams.append('_token', '<?php echo e(csrf_token()); ?>');
    
    // Chuyển hướng đến route xuất Excel
    window.location.href = `<?php echo e(route('quanlyphongban.nhanvien.export-excel')); ?>?${searchParams.toString()}`;
}
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.quanlyphongban', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/quanlyphongban/nhanvien/index.blade.php ENDPATH**/ ?>