

<?php $__env->startSection('title', 'Quản lý hợp đồng'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Danh sách hợp đồng</h3>
                    <a href="<?php echo e(route('quanlyphongban.hopdong.index')); ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Thêm mới
                    </a>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="alert alert-danger">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã hợp đồng</th>
                                    <th>Nhân viên</th>
                                    <th>Loại hợp đồng</th>
                                    <th>Ngày bắt đầu</th>
                                    <th>Ngày kết thúc</th>
                                    <th>Lương cơ bản</th>
                                    <th>Hệ số lương</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $hopDongs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $hopDong): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($index + 1); ?></td>
                                        <td>HD<?php echo e(str_pad($hopDong->id, 5, '0', STR_PAD_LEFT)); ?></td>
                                        <td><?php echo e($hopDong->nhanVien->ho_ten ?? 'N/A'); ?></td>
                                        <td><?php echo e($hopDong->loaiHopDong->ten_loai_hop_dong ?? 'N/A'); ?></td>
                                        <td><?php echo e(\Carbon\Carbon::parse($hopDong->ngay_bat_dau)->format('d/m/Y')); ?></td>
                                        <td><?php echo e($hopDong->ngay_ket_thuc ? \Carbon\Carbon::parse($hopDong->ngay_ket_thuc)->format('d/m/Y') : 'Không xác định'); ?></td>
                                        <td><?php echo e(number_format($hopDong->luong_co_ban)); ?> VNĐ</td>
                                        <td><?php echo e($hopDong->he_so_luong); ?></td>
                                        <td>
                                            <?php if($hopDong->trang_thai == 1): ?>
                                                <span class="badge badge-success">Đang hiệu lực</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary">Hết hiệu lực</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo e(route('quanlyphongban.hopdong.index', $hopDong->id)); ?>" 
                                               class="btn btn-info btn-sm" 
                                               title="Xem chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo e(route('quanlyphongban.hopdong.index', $hopDong->id)); ?>" 
                                               class="btn btn-warning btn-sm" 
                                               title="Chỉnh sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="<?php echo e(route('quanlyphongban.hopdong.index', $hopDong->id)); ?>" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa hợp đồng này?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-danger btn-sm" title="Xóa">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="10" class="text-center">Không có dữ liệu</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        <?php echo e($hopDongs->links()); ?>

                    </div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function() {
        $('.table').DataTable({
            "paging": false,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json"
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.quanlyphongban', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/quanlyphongban/hopdong/index.blade.php ENDPATH**/ ?>