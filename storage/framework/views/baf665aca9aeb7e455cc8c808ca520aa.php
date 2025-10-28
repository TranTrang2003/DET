

<?php $__env->startSection('title', 'Chi tiết chấm công'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .info-card {
        border-left: 4px solid #4e73df;
        margin-bottom: 1.5rem;
    }
    .status-badge {
        font-size: 0.9rem;
        padding: 0.4em 0.8em;
    }
    .timeline {
        position: relative;
        padding-left: 1.5rem;
    }
    .timeline:before {
        content: '';
        position: absolute;
        left: 0.5rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background-color: #e3e6f0;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
        padding-left: 1.5rem;
    }
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    .timeline-item:before {
        content: '';
        position: absolute;
        left: -0.5rem;
        top: 0.25rem;
        width: 1rem;
        height: 1rem;
        border-radius: 50%;
        background-color: #4e73df;
        border: 3px solid #fff;
    }
    .timeline-item .badge {
        font-size: 0.75rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Chi tiết chấm công</h1>
        <a href="<?php echo e(route('admin.cham-cong.index')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <!-- Thông tin nhân viên -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Thông tin nhân viên</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img class="img-profile rounded-circle" 
                             src="<?php echo e($chamCong->nhanVien->avatar_url ?? asset('img/undraw_profile.svg')); ?>"
                             style="width: 150px; height: 150px; object-fit: cover;">
                        <h5 class="mt-3 mb-0"><?php echo e($chamCong->nhanVien->ho_ten ?? 'N/A'); ?></h5>
                        <p class="text-muted mb-0"><?php echo e($chamCong->nhanVien->chucVu->ten_chuc_vu ?? 'N/A'); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-muted">Mã nhân viên</h6>
                        <p class="mb-0"><?php echo e($chamCong->nhanVien->ma_nhan_vien ?? 'N/A'); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-muted">Phòng ban</h6>
                        <p class="mb-0"><?php echo e($chamCong->phongBan->ten_phong ?? 'N/A'); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-muted">Email</h6>
                        <p class="mb-0"><?php echo e($chamCong->nhanVien->email ?? 'N/A'); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-muted">Số điện thoại</h6>
                        <p class="mb-0"><?php echo e($chamCong->nhanVien->sdt ?? 'N/A'); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-8">
            <!-- Thông tin chấm công -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Thông tin chấm công</h6>
                    <?php
                        $statusClass = [
                            'cho_duyet' => 'warning',
                            'da_duyet' => 'success',
                            'da_chot' => 'secondary'
                         ][$chamCong->trang_thai] ?? 'secondary';
                        
                        $statusText = [
                            'cho_duyet' => 'Chờ duyệt',
                            'da_duyet' => 'Đã duyệt',
                            'da_chot' => 'Đã chốt'
                         ][$chamCong->trang_thai] ?? $chamCong->trang_thai;
                    ?>
                    <span class="badge bg-<?php echo e($statusClass); ?>"><?php echo e($statusText); ?></span>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="info-card card mb-3">
                                <div class="card-body">
                                    <h6 class="text-muted">Tháng chấm công</h6>
                                    <h4 class="mb-0">
                                        <?php echo e(\Carbon\Carbon::parse($chamCong->thang)->format('m/Y')); ?>

                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card card mb-3" style="border-left-color: #1cc88a;">
                                <div class="card-body">
                                    <h6 class="text-muted">Số ngày công</h6>
                                    <h4 class="mb-0"><?php echo e($chamCong->so_ngay_cong); ?> ngày</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card card mb-3" style="border-left-color: #f6c23e;">
                                <div class="card-body">
                                    <h6 class="text-muted">Số giờ tăng ca</h6>
                                    <h4 class="mb-0"><?php echo e($chamCong->so_gio_tang_ca); ?> giờ</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card card mb-3" style="border-left-color: #e74a3b;">
                                <div class="card-body">
                                    <h6 class="text-muted">Ngày tạo</h6>
                                    <h6 class="mb-0"><?php echo e($chamCong->created_at->format('d/m/Y H:i')); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Thông tin lương</h5>
                        </div>
                        <?php
                            $luongCoBan = $chamCong->nhanVien->hopDong->muc_luong ?? 0;
                            $luongTheoNgay = $luongCoBan / 26;
                            $luongGioBinhThuong = $luongCoBan / (26 * 8);
                            $luongTangCa = $chamCong->so_gio_tang_ca * ($luongGioBinhThuong * 1.5);
                            $thucLanh = ($luongTheoNgay * $chamCong->so_ngay_cong) + $luongTangCa;
                        ?> -->

                        <!-- <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <p class="mb-1">Lương cơ bản:</p>
                                    <h5><?php echo e(number_format($luongCoBan)); ?> đ</h5>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1">Lương theo ngày công (<?php echo e($chamCong->so_ngay_cong); ?> ngày):</p>
                                    <h5><?php echo e(number_format($luongTheoNgay)); ?> đ</h5>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-1">Lương tăng ca (<?php echo e($chamCong->so_gio_tang_ca); ?> giờ):</p>
                                    <h5>+ <?php echo e(number_format($luongTangCa)); ?> đ</h5>
                                </div>
                            </div>
                            <hr>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <p class="mb-1 fw-bold">Tổng thực lĩnh:</p>
                                    <h3 class="text-primary"><?php echo e(number_format($thucLanh)); ?> đ</h3>
                                </div>
                            </div>
                        </div> -->
                    <!-- </div> -->
                    
                    <?php if($chamCong->file_path): ?>
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">File đính kèm</h6>
                        <?php
                            $fileIcon = '';
                            $fileExt = strtolower(pathinfo($chamCong->file_path, PATHINFO_EXTENSION));
                            
                            if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif'])) {
                                $fileIcon = 'fa-image';
                            } elseif (in_array($fileExt, ['doc', 'docx'])) {
                                $fileIcon = 'fa-file-word';
                            } elseif (in_array($fileExt, ['xls', 'xlsx'])) {
                                $fileIcon = 'fa-file-excel';
                            } elseif ($fileExt === 'pdf') {
                                $fileIcon = 'fa-file-pdf';
                            } else {
                                $fileIcon = 'fa-file';
                            }
                        ?>
                        <a href="<?php echo e(asset('storage/' . $chamCong->file_path)); ?>" 
                           target="_blank" 
                           class="btn btn-outline-primary">
                            <i class="fas <?php echo e($fileIcon); ?> me-1"></i> Xem file
                        </a>
                        <!-- <a href="<?php echo e(asset('storage/' . $chamCong->file_path)); ?>" 
                           download 
                           class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-download me-1"></i> Tải xuống
                        </a> -->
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

</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/cham-cong/show.blade.php ENDPATH**/ ?>