

<?php $__env->startSection('title', 'Chi tiết chấm công'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-check me-2"></i> Chi tiết chấm công
        </h1>
        <a href="<?php echo e(route('quanlyphongban.chamcong.index')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Thông tin nhân viên</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th>Mã NV:</th>
                            <td>NV<?php echo e(str_pad($chamCong->nhanVien->id, 4, '0', STR_PAD_LEFT)); ?></td>
                        </tr>
                        <tr>
                            <th>Họ tên:</th>
                            <td><?php echo e($chamCong->nhanVien->ho_ten); ?></td>
                        </tr>
                        <tr>
                            <th>Chức vụ:</th>
                            <td><?php echo e($chamCong->nhanVien->chucVu->ten_chuc_vu ?? 'Chưa xác định'); ?></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Thông tin chấm công</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th>Tháng/Năm:</th>
                            <td><?php echo e(\Carbon\Carbon::parse($chamCong->thang)->format('m/Y')); ?></td>
                        </tr>
                        <tr>
                            <th>Số ngày công:</th>
                            <td><?php echo e($chamCong->so_ngay_cong); ?></td>
                        </tr>
                        <tr>
                            <th>Giờ tăng ca:</th>
                            <td><?php echo e($chamCong->so_gio_tang_ca); ?> giờ</td>
                        </tr>
                        <tr>
                            <th>Trạng thái:</th>
                            <td>
                                <?php switch($chamCong->trang_thai):
                                    case ('cho_duyet'): ?>
                                        <span class="badge bg-warning">Chờ duyệt</span>
                                        <?php break; ?>
                                    <?php case ('da_duyet'): ?>
                                        <span class="badge bg-success">Đã duyệt</span>
                                        <?php break; ?>
                                    <?php case ('da_chot'): ?>
                                        <span class="badge bg-secondary">Đã chốt</span>
                                        <?php break; ?>
                                    <?php default: ?>
                                        <span class="badge bg-light text-dark">Nháp</span>
                                <?php endswitch; ?>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <?php if($chamCong->file_path): ?>
            <div class="mt-4">
                <h5>File đính kèm</h5>
                <?php
                    $fileIcon = '';
                    $fileExt = strtolower(pathinfo($chamCong->file_path, PATHINFO_EXTENSION));
                    
                    if (in_array($fileExt, ['jpg', 'jpeg', 'png'])) {
                        $fileIcon = 'fa-image';
                    } elseif (in_array($fileExt, ['doc', 'docx'])) {
                        $fileIcon = 'fa-file-word';
                    } else {
                        $fileIcon = 'fa-file';
                    }
                ?>
                <a href="<?php echo e(asset('storage/' . $chamCong->file_path)); ?>" 
                target="_blank" 
                class="btn btn-info">
                    <i class="fas <?php echo e($fileIcon); ?> me-1"></i> Xem file
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.quanlyphongban', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/quanlyphongban/chamcong/show.blade.php ENDPATH**/ ?>