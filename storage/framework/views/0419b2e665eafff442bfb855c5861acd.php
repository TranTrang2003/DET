

<?php $__env->startSection('title', 'Thông Tin Cá Nhân'); ?>
<?php $__env->startSection('page_title', 'Thông Tin Cá Nhân'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- ====== TIÊU ĐỀ ====== -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user"></i> Thông Tin Cá Nhân
        </h1>
    </div>

    <!-- ====== THÔNG TIN NHÂN VIÊN ====== -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            <i class="fas fa-id-card"></i> Thông Tin Chi Tiết
        </div>
        <div class="card-body">
            <div class="row">
                <!-- ====== ẢNH ĐẠI DIỆN ====== -->
                <div class="col-md-3 text-center">
                    <img 
                        src="<?php echo e($nhanVien->anh_dai_dien 
                            ? asset('storage/' . $nhanVien->anh_dai_dien) 
                            : 'https://ui-avatars.com/api/?name=' . urlencode($nhanVien->ho_ten) . '&size=200&background=0D6EFD&color=fff'); ?>"
                        class="img-thumbnail mb-3"
                        alt="Ảnh đại diện"
                        style="width: 180px; height: 220px; object-fit: cover;">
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
                            <p><strong>Ngày bắt đầu:</strong> <?php echo e($nhanVien->ngay_bat_dau ? \Carbon\Carbon::parse($nhanVien->ngay_bat_dau)->format('d/m/Y') : 'Chưa cập nhật'); ?></p>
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
            </div>
        </div>
    </div>

    <!-- ====== THÔNG TIN HỢP ĐỒNG ====== -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">
            <i class="fas fa-file-contract me-2"></i>Thông Tin Hợp Đồng
        </div>
        <div class="card-body">
            <?php if($nhanVien->hopDongs && $nhanVien->hopDongs->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Số HĐ</th>
                                <th>Loại HĐ</th>
                                <th>Thời hạn</th>
                                <th>Lương</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $nhanVien->hopDongs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $hopDong): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $isActive = $hopDong->trang_thai == 'dang_hieu_luc';
                                    $isExpiring = $hopDong->trang_thai == 'sap_het_han';
                                    $rowClass = $isActive ? 'table-success' : ($isExpiring ? 'table-warning' : 'table-secondary');
                                ?>
                                <tr class="<?php echo e($rowClass); ?>">
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><strong><?php echo e($hopDong->so_hop_dong); ?></strong></td>
                                    <td><?php echo e($hopDong->ten_loai_hop_dong); ?></td>
                                    <td>
                                        <div><?php echo e(\Carbon\Carbon::parse($hopDong->ngay_bat_dau)->format('d/m/Y')); ?></div>
                                        <small class="text-muted">đến</small>
                                        <div>
                                            <?php if($hopDong->ngay_ket_thuc): ?>
                                                <?php echo e(\Carbon\Carbon::parse($hopDong->ngay_ket_thuc)->format('d/m/Y')); ?>

                                            <?php else: ?>
                                                <span class="text-muted">Không xác định</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="text-end"><?php echo e(number_format($hopDong->muc_luong, 0, ',', '.')); ?> đ</td>
                                    <td>
                                        <?php if($isActive): ?>
                                            <span class="badge bg-success"><?php echo e($hopDong->ten_trang_thai); ?></span>
                                        <?php elseif($isExpiring): ?>
                                            <span class="badge bg-warning"><?php echo e($hopDong->ten_trang_thai); ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?php echo e($hopDong->ten_trang_thai); ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <div>
                        <span class="badge bg-success">Đang hoạt động</span>
                        <span class="badge bg-warning ms-2">Sắp hết hạn</span>
                        <span class="badge bg-secondary ms-2">Đã hết hạn</span>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-file-contract fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-4">Chưa có thông tin hợp đồng</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .card {
        margin-bottom: 1.5rem;
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .card-header {
        font-weight: 600;
        padding: 1rem 1.25rem;
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table th {
        white-space: nowrap;
        background-color: #f8f9fa;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    
    @media (max-width: 768px) {
        .table th, 
        .table td {
            font-size: 0.875rem;
            padding: 0.5rem;
        }
        
        .card-header {
            padding: 0.75rem 1rem;
        }
        
        h1 {
            font-size: 1.5rem;
        }
    }
    
    .img-thumbnail {
        transition: all 0.3s ease;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.nhanvien', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/nhanvien/Thongtin/index.blade.php ENDPATH**/ ?>