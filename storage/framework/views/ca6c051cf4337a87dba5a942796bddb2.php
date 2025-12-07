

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
            <a href="<?php echo e(route('admin.nhan-vien.edit', $nhanVien->id)); ?>" class="btn btn-primary me-2">
                <i class="fas fa-edit"></i> Chỉnh Sửa
            </a>
            <a href="<?php echo e(route('admin.nhan-vien.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Quay Lại
            </a>
           <a href="<?php echo e(route('admin.nhan-vien.exportDetail', $nhanVien->id)); ?>" 
                class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Xuất Excel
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

                    <form id="uploadForm" enctype="multipart/form-data" class="mt-2">
                        <?php echo csrf_field(); ?>
                        <input type="file" id="anh_dai_dien" name="anh_dai_dien" accept="image/*" class="form-control mb-2">
                        <button type="button" id="btnUpload" class="btn btn-sm btn-primary w-100">
                            <i class="fas fa-upload"></i> Cập nhật ảnh
                        </button>
                    </form>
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
                            <p><strong>Ngày bắt đầu (theo HĐ):</strong> <?php echo e(isset($ngayBatDauHopDong) ? \Carbon\Carbon::parse($ngayBatDauHopDong)->format('d/m/Y') : 'Chưa cập nhật'); ?></p>
                            <p><strong>Phòng ban:</strong> <?php echo e($nhanVien->phongBan->ten_phong ?? 'Chưa phân công'); ?></p>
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
                                <!-- ====== THÔNG TIN HỢP ĐỒNG ====== -->
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-primary text-white fw-bold">
                        <i class="fas fa-file-contract"></i> Thông Tin Hợp Đồng
                    </div>
                    <div class="card-body">
                        <?php if($nhanVien->hopDongs && $nhanVien->hopDongs->count() > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Số hợp đồng</th>
                                            <th>Loại hợp đồng</th>
                                            <th>Ngày bắt đầu</th>
                                            <th>Ngày kết thúc</th>
                                            <th>Mức lương</th>
                                            <th>Trạng thái</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__currentLoopData = $nhanVien->hopDongs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $hopDong): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <tr>
                                                <td><?php echo e($index + 1); ?></td>
                                                <td><?php echo e($hopDong->so_hop_dong); ?></td>
                                                <td><?php echo e($hopDong->ten_loai_hop_dong); ?></td>
                                                <td><?php echo e(\Carbon\Carbon::parse($hopDong->ngay_bat_dau)->format('d/m/Y')); ?></td>
                                                <td>
                                                    <?php if($hopDong->ngay_ket_thuc): ?>
                                                        <?php echo e(\Carbon\Carbon::parse($hopDong->ngay_ket_thuc)->format('d/m/Y')); ?>

                                                    <?php else: ?>
                                                        Không xác định
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo e(number_format($hopDong->muc_luong, 0, ',', '.')); ?> VND</td>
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
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-file-contract fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Nhân viên chưa có hợp đồng nào</p>
                                <a href="<?php echo e(route('admin.hop-dong.create', ['nhan_vien_id' => $nhanVien->id])); ?>" 
                                class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Tạo hợp đồng mới
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('btnUpload').addEventListener('click', async () => {
    const input = document.getElementById('anh_dai_dien');
    if (!input.files.length) {
        alert('⚠️ Vui lòng chọn ảnh trước khi tải lên!');
        return;
    }

    const formData = new FormData();
    formData.append('anh_dai_dien', input.files[0]);

    try {
        const response = await fetch("<?php echo e(route('admin.nhan-vien.upload-avatar', $nhanVien->id)); ?>", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' },
            body: formData
        });

        const data = await response.json();
        if (data.success) {
            alert('✅ Cập nhật ảnh thành công!');
            location.reload();
        } else {
            alert('❌ Lỗi: ' + data.message);
        }
    } catch (error) {
        console.error(error);
        alert('⚠️ Có lỗi khi upload ảnh!');
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/TTNV/show.blade.php ENDPATH**/ ?>