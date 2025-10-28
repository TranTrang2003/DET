

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between mb-4">
        <h1>Quản lý chấm công</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tháng</th>
                            <th>Phòng ban</th>
                            <th>Người gửi</th>
                            <th>Trạng thái</th>
                            <th>Ngày gửi</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $chamCongs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chamCong): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($chamCong->thang->format('m/Y')); ?></td>
                            <td><?php echo e($chamCong->phongBan->ten_phong); ?></td>
                            <td><?php echo e($chamCong->nguoiGui->name); ?></td>
                            <td>
                                <?php switch($chamCong->trang_thai):
                                    case ('cho_duyet'): ?> <span class="badge bg-warning">Chờ duyệt</span> <?php break; ?>
                                    <?php case ('da_duyet'): ?> <span class="badge bg-success">Đã duyệt</span> <?php break; ?>
                                    <?php case ('yeu_cau_sua'): ?> <span class="badge bg-danger">Yêu cầu sửa</span> <?php break; ?>
                                    <?php case ('da_chot'): ?> <span class="badge bg-secondary">Đã chốt</span> <?php break; ?>
                                <?php endswitch; ?>
                            </td>
                            <td><?php echo e($chamCong->thoi_gian_gui->format('d/m/Y H:i')); ?></td>
                            <td>
                                <a href="<?php echo e(route('admin.chamcong.show', $chamCong)); ?>" 
                                   class="btn btn-sm btn-info">Xem chi tiết</a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <?php echo e($chamCongs->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/chamcong/index.blade.php ENDPATH**/ ?>