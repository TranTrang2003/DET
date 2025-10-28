

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Thêm mới Hợp đồng</h1>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-plus-circle me-1"></i>
            Thông tin hợp đồng
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('admin.hop-dong.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nhan_vien_id" class="form-label">Nhân viên <span class="text-danger">*</span></label>
                        <select name="nhan_vien_id" id="nhan_vien_id" class="form-select <?php $__errorArgs = ['nhan_vien_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <option value="">-- Chọn nhân viên --</option>
                            <?php $__currentLoopData = $nhanViens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nhanVien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($nhanVien->id); ?>" <?php echo e(old('nhan_vien_id') == $nhanVien->id ? 'selected' : ''); ?>>
                                    <?php echo e($nhanVien->ho_ten); ?> (<?php echo e($nhanVien->ma_nhan_vien); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['nhan_vien_id'];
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
                    
                    <div class="col-md-6">
                        <label for="loai_hop_dong" class="form-label">Loại hợp đồng <span class="text-danger">*</span></label>
                        <select name="loai_hop_dong" id="loai_hop_dong" class="form-select <?php $__errorArgs = ['loai_hop_dong'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                            <option value="">-- Chọn loại hợp đồng --</option>
                            <?php $__currentLoopData = App\Models\HopDong::$loaiHopDongText; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($key); ?>" <?php echo e(old('loai_hop_dong') == $key ? 'selected' : ''); ?>>
                                    <?php echo e($text); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['loai_hop_dong'];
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
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="ngay_bat_dau" class="form-label">Ngày bắt đầu <span class="text-danger">*</span></label>
                        <input type="date" class="form-control <?php $__errorArgs = ['ngay_bat_dau'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="ngay_bat_dau" name="ngay_bat_dau" 
                               value="<?php echo e(old('ngay_bat_dau')); ?>" required>
                        <?php $__errorArgs = ['ngay_bat_dau'];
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
                    
                    <div class="col-md-4">
                        <label for="ngay_ket_thuc" class="form-label">Ngày kết thúc</label>
                        <input type="date" class="form-control <?php $__errorArgs = ['ngay_ket_thuc'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="ngay_ket_thuc" name="ngay_ket_thuc" 
                               value="<?php echo e(old('ngay_ket_thuc')); ?>" readonly>
                        <?php $__errorArgs = ['ngay_ket_thuc'];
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
                    
                    <div class="col-md-4">
                        <label for="muc_luong" class="form-label">Mức lương (VND)</label>
                        <input type="number" class="form-control <?php $__errorArgs = ['muc_luong'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="muc_luong" name="muc_luong" 
                               value="<?php echo e(old('muc_luong')); ?>" min="0" step="100000">
                        <?php $__errorArgs = ['muc_luong'];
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
                </div>
                
                <div class="mb-3">
                    <label for="mo_ta" class="form-label">Mô tả</label>
                    <textarea class="form-control <?php $__errorArgs = ['mo_ta'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                              id="mo_ta" name="mo_ta" rows="2"><?php echo e(old('mo_ta')); ?></textarea>
                    <?php $__errorArgs = ['mo_ta'];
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
                    <label for="ghi_chu" class="form-label">Ghi chú</label>
                    <textarea class="form-control <?php $__errorArgs = ['ghi_chu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                              id="ghi_chu" name="ghi_chu" rows="2"><?php echo e(old('ghi_chu')); ?></textarea>
                    <?php $__errorArgs = ['ghi_chu'];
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
                
                <div class="d-flex justify-content-between">
                    <a href="<?php echo e(route('admin.hop-dong.index')); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Quay lại
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Lưu lại
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const loaiHopDong = document.getElementById('loai_hop_dong');
    const ngayBatDau = document.getElementById('ngay_bat_dau');
    const ngayKetThuc = document.getElementById('ngay_ket_thuc');
    const mucLuong = document.getElementById('muc_luong');
    
    // Đặt ngày mặc định là hôm nay
    const today = new Date().toISOString().split('T')[0];
    ngayBatDau.value = today;
    
    // Cập nhật ngày kết thúc dựa trên loại hợp đồng và ngày bắt đầu
    function updateNgayKetThuc() {
        if (!loaiHopDong.value || !ngayBatDau.value) return;
        
        const ngayBatDauValue = new Date(ngayBatDau.value);
        let ngayKetThucValue = new Date(ngayBatDauValue);
        
        switch(loaiHopDong.value) {
            case 'thu_viec':
                ngayKetThucValue.setMonth(ngayBatDauValue.getMonth() + 3);
                break;
            case '6_thang':
                ngayKetThucValue.setMonth(ngayBatDauValue.getMonth() + 6);
                break;
            case '1_nam':
                ngayKetThucValue.setFullYear(ngayBatDauValue.getFullYear() + 1);
                break;
            case '2_nam':
                ngayKetThucValue.setFullYear(ngayBatDauValue.getFullYear() + 2);
                break;
            case '3_nam':
                ngayKetThucValue.setFullYear(ngayBatDauValue.getFullYear() + 3);
                break;
            case '5_nam':
                ngayKetThucValue.setFullYear(ngayBatDauValue.getFullYear() + 5);
                break;
        }
        
        ngayKetThuc.value = ngayKetThucValue.toISOString().split('T')[0];
    }
    
    // Cập nhật mức lương dựa trên loại hợp đồng
    function updateMucLuong() {
        const luongTheoLoai = {
            'thu_viec': 5000000,
            '6_thang': 7000000,
            '1_nam': 8000000,
            '2_nam': 9000000,
            '3_nam': 10000000,
            '5_nam': 12000000
        };
        
        if (loaiHopDong.value && !mucLuong.value) {
            mucLuong.value = luongTheoLoai[loaiHopDong.value] || '';
        }
    }
    
    // Gọi hàm khi thay đổi loại hợp đồng hoặc ngày bắt đầu
    loaiHopDong.addEventListener('change', function() {
        updateNgayKetThuc();
        updateMucLuong();
    });
    
    ngayBatDau.addEventListener('change', updateNgayKetThuc);
    
    // Khởi tạo giá trị ban đầu
    updateNgayKetThuc();
    updateMucLuong();
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/hop-dong/create.blade.php ENDPATH**/ ?>