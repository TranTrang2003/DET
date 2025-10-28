<div class="modal fade" id="modalCreate" tabindex="-1" role="dialog" aria-labelledby="modalCreateLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCreateLabel">Thêm mới người dùng</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="formCreate" action="<?php echo e(route('admin.nguoi-dung.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nhan_vien_id">Nhân viên</label>
                        <select name="nhan_vien_id" id="nhan_vien_id" class="form-control select2" required>
                            <option value="">Chọn nhân viên</option>
                            <?php $__currentLoopData = $nhanVienChuaCoTaiKhoan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nhanVien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($nhanVien->id); ?>">
                                    <?php echo e($nhanVien->ma_nhan_vien); ?> - <?php echo e($nhanVien->ho_ten); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Mật khẩu</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="role">Vai trò</label>
                        <select name="role" id="role" class="form-control" required>
                            <option value="nhan_vien">Nhân viên</option>
                            <option value="admin">Quản trị viên</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/nguoi-dung/modals/create.blade.php ENDPATH**/ ?>