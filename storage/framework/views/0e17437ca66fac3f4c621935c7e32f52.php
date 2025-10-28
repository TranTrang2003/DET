

<?php $__env->startSection('title', 'Chi Tiết Nhân Viên'); ?>
<?php $__env->startSection('page_title', 'Chi Tiết Nhân Viên'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    <!-- ====== TIÊU ĐỀ & CÁC NÚT ====== -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user"></i> Chi Tiết Nhân Viên
        </h1>
        <div class="d-flex gap-2">
        
            <a href="<?php echo e(route('quanlyphongban.nhanvien.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay Lại
            </a>


        </div>
    </div>

    <!-- ====== THÔNG TIN NHÂN VIÊN ====== -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            <i class="fas fa-id-card"></i> Thông Tin Chi Tiết
        </div>
        <div class="card-body">
            <div class="row">
                <!-- ====== ẢNH ĐẠI DIỆN ====== -->
                <div class="col-md-3 text-center border-end">
                    <img 
                        src="<?php echo e($nhanVien->anh_dai_dien 
                            ? asset('storage/' . $nhanVien->anh_dai_dien) 
                            : 'https://ui-avatars.com/api/?name=' . urlencode($nhanVien->ho_ten) . '&size=200&background=0D6EFD&color=fff'); ?>"
                        class="img-thumbnail mb-3"
                        alt="Ảnh đại diện"
                        style="width: 180px; height: 220px; object-fit: cover;">

                    <!-- <form id="uploadForm" enctype="multipart/form-data" class="mt-2">
                        <?php echo csrf_field(); ?>
                        <input type="file" id="anh_dai_dien" name="anh_dai_dien" accept="image/*" class="form-control mb-2">
                        <button type="button" id="btnUpload" class="btn btn-sm btn-primary w-100">
                            <i class="fas fa-upload"></i> Cập nhật ảnh
                        </button>
                    </form> -->
                </div>

                <!-- ====== THÔNG TIN CHI TIẾT ====== -->
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Mã nhân viên:</strong> <?php echo e($nhanVien->ma_nhan_vien); ?></p>
                            <p><strong>Họ và tên:</strong> <?php echo e($nhanVien->ho_ten); ?></p>
                            <p><strong>Ngày sinh:</strong> <?php echo e($nhanVien->ngay_sinh ? \Carbon\Carbon::parse($nhanVien->ngay_sinh)->format('d/m/Y') : 'Chưa cập nhật'); ?></p>
                            <p><strong>Giới tính:</strong> <?php echo e(ucfirst($nhanVien->gioi_tinh ?? 'Chưa cập nhật')); ?></p>
                            <p><strong>Số điện thoại:</strong> <?php echo e($nhanVien->sdt ?? 'Chưa cập nhật'); ?></p>
                            <p><strong>Email:</strong> <?php echo e($nhanVien->email ?? 'Chưa cập nhật'); ?></p>
                            <p><strong>Địa chỉ:</strong> <?php echo e($nhanVien->dia_chi ?? 'Chưa cập nhật'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>CCCD:</strong> <?php echo e($nhanVien->cccd ?? 'Chưa cập nhật'); ?></p>
                            <p><strong>Ngày bắt đầu:</strong> <?php echo e($nhanVien->ngay_bat_dau ? \Carbon\Carbon::parse($nhanVien->ngay_bat_dau)->format('d/m/Y') : 'Chưa cập nhật'); ?></p>                            <p><strong>Phòng ban:</strong> <?php echo e($nhanVien->phongBan->ten_phong ?? 'Chưa phân công'); ?></p>
                            <p><strong>Chức vụ:</strong> <?php echo e($nhanVien->chucVu->ten_chuc_vu ?? 'Chưa cập nhật'); ?></p>
                            <p><strong>Kinh nghiệm:</strong> <?php echo e($nhanVien->kinh_nghiem ?? 'Chưa cập nhật'); ?></p>
                            <p><strong>Ghi chú:</strong> <?php echo e($nhanVien->ghi_chu ?? 'Không có'); ?></p>
                            <p><strong>Trạng thái:</strong> 
                                <span class="badge bg-<?php echo e($nhanVien->trang_thai == 'dang_lam_viec' ? 'success' : 'secondary'); ?>">
                                    <?php echo e($nhanVien->ten_trang_thai); ?>

                                </span>
                            </p>
                        </div>
                    </div>

                    <hr>
                    <p><strong>File CV:</strong> 
                        <?php if($nhanVien->cv_path): ?>
                            <a href="<?php echo e(asset('storage/' . $nhanVien->cv_path)); ?>" target="_blank" class="text-decoration-none">
                                <i class="fas fa-file-pdf text-danger"></i> Xem CV
                            </a>
                        <?php else: ?>
                            <span class="text-muted">Chưa có</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.quanlyphongban', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/quanlyphongban/nhanvien/show.blade.php ENDPATH**/ ?>