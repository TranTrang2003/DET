

<?php $__env->startSection('title', 'Chỉnh sửa Ứng viên'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">
            <a href="<?php echo e(route('admin.ung-vien.index')); ?>" class="text-decoration-none text-dark">
                <i class="fas fa-arrow-left me-2"></i>
            </a>
            Chỉnh sửa Ứng viên
        </h4>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?php echo e(route('admin.ung-vien.update', $ungVien->id)); ?>" method="POST" enctype="multipart/form-data" id="ungVienForm">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                
                <div class="row">
                    <!-- Cột trái -->
                    <div class="col-md-6">
                        <h5 class="mb-3 text-primary">Thông tin cá nhân</h5>
                        
                        <div class="mb-3">
                            <label class="form-label">Họ và Tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="ho_ten" value="<?php echo e(old('ho_ten', $ungVien->ho_ten)); ?>" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">CCCD <span class="text-danger">*</span></label>
                                <input type="text" name="cccd" class="form-control" 
                                    value="<?php echo e(old('cccd', $ungVien->cccd)); ?>" oninput="this.value=this.value.replace(/\D/g,'')" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ngày sinh <span class="text-danger">*</span></label>
                                <input type="date" name="ngay_sinh" class="form-control"
                                    value="<?php echo e(old('ngay_sinh', $ungVien->ngay_sinh ? \Carbon\Carbon::parse($ungVien->ngay_sinh)->format('Y-m-d') : '')); ?>" required>
                            </div>
                        </div>

                        <div class="row g-3 mt-0">
                            <div class="col-md-6">
                                <label class="form-label">Giới tính <span class="text-danger">*</span></label>
                                <select name="gioi_tinh" class="form-select" required>
                                    <option value="">-- Chọn --</option>
                                    <option value="nam" <?php echo e(old('gioi_tinh', $ungVien->gioi_tinh) == 'nam' ? 'selected' : ''); ?>>Nam</option>
                                    <option value="nu" <?php echo e(old('gioi_tinh', $ungVien->gioi_tinh) == 'nu' ? 'selected' : ''); ?>>Nữ</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="sdt" class="form-control"
                                    value="<?php echo e(old('sdt', $ungVien->sdt)); ?>" oninput="this.value=this.value.replace(/\D/g,'')" required>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo e(old('email', $ungVien->email)); ?>">
                        </div>
                    </div>

                    <!-- Cột phải -->
                    <div class="col-md-6">
                        <h5 class="mb-3 text-primary">Thông tin bổ sung</h5>

                        <div class="mb-3">
                            <label class="form-label">Địa chỉ <span class="text-danger">*</span></label>
                            <input type="text" name="dia_chi" class="form-control" value="<?php echo e(old('dia_chi', $ungVien->dia_chi)); ?>" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Vị trí ứng tuyển <span class="text-danger">*</span></label>
                                <input type="text" name="vi_tri_ung_tuyen" class="form-control"
                                    value="<?php echo e(old('vi_tri_ung_tuyen', $ungVien->vi_tri_ung_tuyen)); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kinh nghiệm</label>
                                <input type="text" name="kinh_nghiem" class="form-control"
                                    value="<?php echo e(old('kinh_nghiem', $ungVien->kinh_nghiem)); ?>">
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label class="form-label">Phòng ban (bắt buộc nếu đã phỏng vấn)</label>
                            <select name="phong_ban_id" class="form-select">
                                <option value="">-- Chọn phòng ban --</option>
                                <?php $__currentLoopData = $phongBans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phongBan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($phongBan->id); ?>" 
                                        <?php echo e(old('phong_ban_id', $ungVien->phong_ban_id) == $phongBan->id ? 'selected' : ''); ?>>
                                        <?php echo e($phongBan->ten_phong); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                                <?php $__errorArgs = ['phong_ban_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Trạng thái <span class="text-danger">*</span></label>
                            <select name="trang_thai" class="form-select" required>
                                <option value="dang_xu_ly" <?php echo e(old('trang_thai', $ungVien->trang_thai)=='dang_xu_ly'?'selected':''); ?>>Đang xử lý</option>
                                <option value="hen_phong_van" <?php echo e(old('trang_thai', $ungVien->trang_thai)=='hen_phong_van'?'selected':''); ?>>Hẹn phỏng vấn</option>
                                <option value="da_phong_van" <?php echo e(old('trang_thai', $ungVien->trang_thai)=='da_phong_van'?'selected':''); ?>>Đã phỏng vấn</option>
                                <option value="trung_tuyen" <?php echo e(old('trang_thai', $ungVien->trang_thai)=='trung_tuyen'?'selected':''); ?>>Trúng tuyển</option>
                                <option value="loai" <?php echo e(old('trang_thai', $ungVien->trang_thai)=='loai'?'selected':''); ?>>Loại</option>
                            </select>
                        </div>

                        <div class="mb-3" id="ngayPhongVanGroup" style="display:none;">
                            <label class="form-label">Ngày phỏng vấn <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" name="ngay_phong_van"
                                value="<?php echo e(old('ngay_phong_van', $ungVien->ngay_phong_van)); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">CV hiện tại:</label><br>
                            <?php if($ungVien->cv_path): ?>
                                <a href="<?php echo e(asset('storage/'.$ungVien->cv_path)); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download me-1"></i> Tải CV
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Chưa có CV</span>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tải lên CV mới</label>
                            <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                            <div class="form-text">Tối đa 5MB</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ghi chú</label>
                            <textarea name="ghi_chu" class="form-control" rows="2"><?php echo e(old('ghi_chu', $ungVien->ghi_chu)); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                    <a href="<?php echo e(route('admin.ung-vien.index')); ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Quay lại
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-2"></i>Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const trangThai = document.querySelector('[name="trang_thai"]');
    const ngayPhongVan = document.getElementById('ngayPhongVanGroup');

    function toggleNgayPhongVan() {
        ngayPhongVan.style.display = (trangThai.value === 'hen_phong_van') ? 'block' : 'none';
    }

    trangThai.addEventListener('change', toggleNgayPhongVan);
    toggleNgayPhongVan();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/ung-vien/edit.blade.php ENDPATH**/ ?>