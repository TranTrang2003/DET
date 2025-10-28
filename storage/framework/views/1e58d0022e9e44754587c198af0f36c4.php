

<?php $__env->startSection('title', 'Chỉnh Sửa Nhân Viên'); ?>
<?php $__env->startSection('page_title', 'Chỉnh Sửa Nhân Viên'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .form-control:disabled, .form-control[readonly] {
        background-color: #e9ecef;
        opacity: 1;
    }
    .required-field::after {
        content: " *";
        color: red;
    }
    .img-preview {
        max-width: 200px;
        max-height: 200px;
        margin-top: 10px;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-edit"></i> Chỉnh Sửa Nhân Viên
        </h1>
        <div>
            <a href="<?php echo e(route('admin.nhan-vien.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay Lại
            </a>
            <a href="<?php echo e(route('admin.nhan-vien.show', $nhanVien->id)); ?>" class="btn btn-info">
                <i class="fas fa-eye"></i> Xem Chi Tiết
            </a>
        </div>
    </div>

    <!-- Edit Form -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Chỉnh Sửa Thông Tin Nhân Viên</h6>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('admin.nhan-vien.update', $nhanVien->id)); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Mã nhân viên -->
                                <div class="form-group">
                                    <label for="ma_nhan_vien">Mã nhân viên</label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo e($nhanVien->ma_nhan_vien); ?>" readonly>
                                    <small class="form-text text-muted">Mã nhân viên được tạo tự động</small>
                                </div>

                                <!-- Họ và tên -->
                                <div class="form-group">
                                    <label for="ho_ten" class="required-field">Họ và tên</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['ho_ten'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="ho_ten" name="ho_ten" 
                                           value="<?php echo e(old('ho_ten', $nhanVien->ho_ten)); ?>" required>
                                    <?php $__errorArgs = ['ho_ten'];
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

                                <!-- Ngày sinh -->
                                <div class="form-group">
                                    <label for="ngay_sinh">Ngày sinh</label>
                                    <input type="date" class="form-control <?php $__errorArgs = ['ngay_sinh'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="ngay_sinh" name="ngay_sinh" 
                                           value="<?php echo e(old('ngay_sinh', $nhanVien->ngay_sinh ? \Carbon\Carbon::parse($nhanVien->ngay_sinh)->format('Y-m-d') : '')); ?>">
                                    <?php $__errorArgs = ['ngay_sinh'];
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

                                <!-- Giới tính -->
                                <div class="form-group">
                                    <label for="gioi_tinh">Giới tính</label>
                                    <select class="form-control <?php $__errorArgs = ['gioi_tinh'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                            id="gioi_tinh" name="gioi_tinh">
                                        <option value="">-- Chọn giới tính --</option>
                                        <option value="nam" <?php echo e(old('gioi_tinh', $nhanVien->gioi_tinh) == 'nam' ? 'selected' : ''); ?>>Nam</option>
                                        <option value="nu" <?php echo e(old('gioi_tinh', $nhanVien->gioi_tinh) == 'nu' ? 'selected' : ''); ?>>Nữ</option>
                                        <option value="khac" <?php echo e(old('gioi_tinh', $nhanVien->gioi_tinh) == 'khac' ? 'selected' : ''); ?>>Khác</option>
                                    </select>
                                    <?php $__errorArgs = ['gioi_tinh'];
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

                                <!-- Số điện thoại -->
                                <div class="form-group">
                                    <label for="sdt">Số điện thoại</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['sdt'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="sdt" name="sdt" 
                                           value="<?php echo e(old('sdt', $nhanVien->sdt)); ?>">
                                    <?php $__errorArgs = ['sdt'];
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

                                <!-- Email -->
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="email" name="email" 
                                           value="<?php echo e(old('email', $nhanVien->email)); ?>">
                                    <?php $__errorArgs = ['email'];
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

                                <!-- Địa chỉ -->
                                <div class="form-group">
                                    <label for="dia_chi">Địa chỉ</label>
                                    <textarea class="form-control <?php $__errorArgs = ['dia_chi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                              id="dia_chi" name="dia_chi" 
                                              rows="3"><?php echo e(old('dia_chi', $nhanVien->dia_chi)); ?></textarea>
                                    <?php $__errorArgs = ['dia_chi'];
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

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- CCCD -->
                                <div class="form-group">
                                    <label for="cccd">Số CCCD/CMND</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['cccd'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="cccd" name="cccd" 
                                           value="<?php echo e(old('cccd', $nhanVien->cccd)); ?>">
                                    <?php $__errorArgs = ['cccd'];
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

                                <!-- Phòng ban -->
                                <div class="form-group">
                                    <label for="phong_ban_id">Phòng ban</label>
                                    <select class="form-control <?php $__errorArgs = ['phong_ban_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                            id="phong_ban_id" name="phong_ban_id">
                                        <option value="">-- Chọn phòng ban --</option>
                                        <?php $__currentLoopData = $phongBans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phongBan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($phongBan->id); ?>" 
                                                <?php echo e(old('phong_ban_id', $nhanVien->phong_ban_id) == $phongBan->id ? 'selected' : ''); ?>>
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

                                <!-- Chức vụ -->
                                <div class="form-group">
                                    <label for="chuc_vu_id">Chức vụ</label>
                                    <select class="form-control <?php $__errorArgs = ['chuc_vu_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                            id="chuc_vu_id" name="chuc_vu_id">
                                        <option value="">-- Chọn chức vụ --</option>
                                        <?php $__currentLoopData = $chucVus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chucVu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($chucVu->id); ?>" 
                                                <?php echo e(old('chuc_vu_id', $nhanVien->chuc_vu_id) == $chucVu->id ? 'selected' : ''); ?>>
                                                <?php echo e($chucVu->ten_chuc_vu); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <?php $__errorArgs = ['chuc_vu_id'];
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

                                <!-- Ngày bắt đầu -->
                                <div class="form-group">
                                    <label for="ngay_bat_dau">Ngày bắt đầu làm việc</label>
                                    <input type="date" class="form-control <?php $__errorArgs = ['ngay_bat_dau'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="ngay_bat_dau" name="ngay_bat_dau" 
                                           value="<?php echo e(old('ngay_bat_dau', $nhanVien->ngay_bat_dau ? \Carbon\Carbon::parse($nhanVien->ngay_bat_dau)->format('Y-m-d') : '')); ?>">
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

                                <!-- Kinh nghiệm -->
                                <div class="form-group">
                                    <label for="kinh_nghiem">Kinh nghiệm</label>
                                    <input type="text" class="form-control <?php $__errorArgs = ['kinh_nghiem'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="kinh_nghiem" name="kinh_nghiem" 
                                           value="<?php echo e(old('kinh_nghiem', $nhanVien->kinh_nghiem)); ?>">
                                    <?php $__errorArgs = ['kinh_nghiem'];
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

                                <!-- Trạng thái -->
                                <div class="form-group">
                                    <label for="trang_thai" class="required-field">Trạng thái</label>
                                    <select class="form-control <?php $__errorArgs = ['trang_thai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                            id="trang_thai" name="trang_thai" required>
                                        <option value="<?php echo e(\App\Models\NhanVien::TRANG_THAI_DANG_LAM_VIEC); ?>" 
                                            <?php echo e(old('trang_thai', $nhanVien->trang_thai) == \App\Models\NhanVien::TRANG_THAI_DANG_LAM_VIEC ? 'selected' : ''); ?>>
                                            Đang làm việc
                                        </option>
                                        <option value="<?php echo e(\App\Models\NhanVien::TRANG_THAI_DA_NGHI_VIEC); ?>"
                                            <?php echo e(old('trang_thai', $nhanVien->trang_thai) == \App\Models\NhanVien::TRANG_THAI_DA_NGHI_VIEC ? 'selected' : ''); ?>>
                                            Nghỉ việc
                                        </option>
                                    </select>
                                    <?php $__errorArgs = ['trang_thai'];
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

                                <!-- Ảnh đại diện -->
                                <div class="form-group">
                                    <label for="anh_dai_dien">Ảnh đại diện</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input <?php $__errorArgs = ['anh_dai_dien'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                               id="anh_dai_dien" name="anh_dai_dien" onchange="previewImage(this)">
                                        <label class="custom-file-label" for="anh_dai_dien">Chọn ảnh...</label>
                                        <?php $__errorArgs = ['anh_dai_dien'];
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
                                    <?php if($nhanVien->anh_dai_dien): ?>
                                        <div class="mt-2">
                                            <img src="<?php echo e(asset('storage/' . $nhanVien->anh_dai_dien)); ?>" 
                                                 alt="Ảnh đại diện" class="img-thumbnail img-preview">
                                        </div>
                                    <?php else: ?>
                                        <div class="mt-2">
                                            <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($nhanVien->ho_ten)); ?>&size=200" 
                                                 alt="Ảnh đại diện" class="img-thumbnail img-preview">
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- Ghi chú -->
                                <div class="form-group">
                                    <label for="ghi_chu">Ghi chú</label>
                                    <textarea class="form-control <?php $__errorArgs = ['ghi_chu'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                              id="ghi_chu" name="ghi_chu" 
                                              rows="2"><?php echo e(old('ghi_chu', $nhanVien->ghi_chu)); ?></textarea>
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
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-group text-center mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Cập Nhật Thông Tin
                            </button>
                            <a href="<?php echo e(route('admin.nhan-vien.index')); ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Hủy Bỏ
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Hiển thị tên file khi chọn file ảnh
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = document.getElementById("anh_dai_dien").files[0]?.name || "Chọn ảnh...";
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });

    // Xem trước ảnh khi chọn
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                var preview = document.querySelector('.img-preview');
                if (preview) {
                    preview.src = e.target.result;
                }
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Xử lý hiển thị lỗi khi có lỗi từ server
    <?php if($errors->any()): ?>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            toastr.error('<?php echo e($error); ?>');
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/TTNV/edit.blade.php ENDPATH**/ ?>