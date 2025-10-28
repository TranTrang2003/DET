

<?php $__env->startSection('title', 'Chi tiết Hợp đồng'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold">📋 Chi tiết Hợp đồng</h4>
        <div>
            <a href="<?php echo e(route('admin.hop-dong.edit', $hopDong->id)); ?>" class="btn btn-warning">
                <i class="fas fa-edit me-1"></i> Chỉnh sửa
            </a>
            <a href="<?php echo e(route('admin.hop-dong.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 30%">Số hợp đồng</th>
                    <td><?php echo e($hopDong->so_hop_dong); ?></td>
                </tr>
                <tr>
                    <th>Nhân viên</th>
                    <td>
                        <a href="<?php echo e(route('admin.nhan-vien.show', $hopDong->nhan_vien_id)); ?>" class="text-primary">
                            <?php echo e($hopDong->nhanVien->ho_ten ?? 'N/A'); ?>

                        </a>
                    </td>
                </tr>
                <tr>
                    <th>Loại hợp đồng</th>
                    <td><?php echo e($hopDong->ten_loai_hop_dong); ?></td>
                </tr>
                <tr>
                    <th>Ngày bắt đầu</th>
                    <td><?php echo e(\Carbon\Carbon::parse($hopDong->ngay_bat_dau)->format('d/m/Y')); ?></td>
                </tr>
                <tr>
                    <th>Ngày kết thúc</th>
                    <td>
                        <?php if($hopDong->ngay_ket_thuc): ?>
                            <?php echo e(\Carbon\Carbon::parse($hopDong->ngay_ket_thuc)->format('d/m/Y')); ?>

                        <?php else: ?>
                            Không xác định
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th>Mức lương</th>
                    <td><?php echo e(number_format($hopDong->muc_luong, 0, ',', '.')); ?> VND</td>
                </tr>
                    <tr>
                    <th>Trạng thái</th>
                    <td>
                        <?php if($hopDong->trang_thai == 'dang_hieu_luc'): ?>
                            <span class="badge bg-success"><?php echo e($hopDong->ten_trang_thai); ?></span>
                        <?php elseif($hopDong->trang_thai == 'sap_het_han'): ?>
                            <span class="badge bg-warning"><?php echo e($hopDong->ten_trang_thai); ?></span>
                        <?php else: ?>
                            <span class="badge bg-danger"><?php echo e($hopDong->ten_trang_thai); ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php if($hopDong->mo_ta): ?>
                <tr>
                    <th>Mô tả</th>
                    <td><?php echo nl2br(e($hopDong->mo_ta)); ?></td>
                </tr>
                <?php endif; ?>
                <?php if($hopDong->ghi_chu): ?>
                <tr>
                    <th>Ghi chú</th>
                    <td><?php echo nl2br(e($hopDong->ghi_chu)); ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <th>Ngày tạo</th>
                    <td><?php echo e($hopDong->created_at->format('d/m/Y H:i')); ?></td>
                </tr>
                <tr>
                    <th>Ngày cập nhật</th>
                    <td><?php echo e($hopDong->updated_at->format('d/m/Y H:i')); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    .table th {
        width: 30%;
    }
    .table td {
        vertical-align: middle;
    }
    .text-end {
        text-align: right !important;
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/hop-dong/show.blade.php ENDPATH**/ ?>