

<?php $__env->startSection('title', 'Chấm Công & Lương Của Tôi'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary">
                📅 Bảng chấm công & lương của tôi
            </h6>
        </div>

        <div class="card-body">
            <!-- Bộ lọc -->
            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label for="thang" class="form-label">Chọn tháng/năm</label>
                    <input type="month" id="thang" name="thang" class="form-control"
                           value="<?php echo e(request('thang', \Carbon\Carbon::now()->format('Y-m'))); ?>"
                           max="<?php echo e(\Carbon\Carbon::now()->format('Y-m')); ?>"
                           onchange="this.form.submit()">
                </div>
            </form>

            <!-- Bảng dữ liệu -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>STT</th>
                            <th>Tháng</th>
                            <th>Ngày công</th>
                            <th>Giờ tăng ca</th>
                            <th>Trạng thái</th>
                            <th>Thực lãnh (VNĐ)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $chamCongs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $chamCong): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($chamCongs->firstItem() + $index); ?></td>
                                <td class="text-center"><?php echo e(\Carbon\Carbon::parse($chamCong->thang)->format('m/Y')); ?></td>
                                <td class="text-center"><?php echo e($chamCong->so_ngay_cong); ?></td>
                                <td class="text-center"><?php echo e($chamCong->so_gio_tang_ca); ?></td>
                                <td class="text-center">
                                    <?php
                                        $statusText = [
                                            'cho_duyet' => 'Chờ duyệt',
                                            'da_duyet' => 'Đã duyệt',
                                        ][$chamCong->trang_thai] ?? $chamCong->trang_thai;

                                        $badgeClass = [
                                            'cho_duyet' => 'bg-warning',
                                            'da_duyet' => 'bg-success',
                                        ][$chamCong->trang_thai] ?? 'bg-secondary';
                                    ?>
                                    <span class="badge <?php echo e($badgeClass); ?>"><?php echo e($statusText); ?></span>
                                </td>
                                <td class="text-end">
                                    <?php if($chamCong->trang_thai === 'da_duyet'): ?>
                                        <?php
                                            try {
                                                $hopDong = \App\Models\HopDong::where('nhan_vien_id', $chamCong->nhan_vien_id)
                                                    ->where('trang_thai', 'dang_hieu_luc')
                                                    ->first();
                                                if ($hopDong) {
                                                    $luongCoBan = $hopDong->muc_luong;
                                                    $luongTheoNgay = $luongCoBan / 26;
                                                    $luongGioBinhThuong = $luongCoBan / (26 * 8);
                                                    $luongTangCa = $chamCong->so_gio_tang_ca * ($luongGioBinhThuong * 1.5);
                                                    $thucLanh = ($luongTheoNgay * $chamCong->so_ngay_cong) + $luongTangCa;
                                                } else {
                                                    $thucLanh = 0;
                                                }
                                            } catch (\Exception $e) {
                                                $thucLanh = 0;
                                            }
                                        ?>
                                        <strong><?php echo e(number_format($thucLanh, 0, ',', '.')); ?></strong>
                                    <?php else: ?>
                                        <span class="text-muted">Chưa duyệt</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Không có dữ liệu chấm công cho tháng này.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Phân trang -->
            <?php if($chamCongs->hasPages()): ?>
                <div class="mt-3">
                    <?php echo e($chamCongs->withQueryString()->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
flatpickr("input[type=month]", {
    dateFormat: "Y-m",
    allowInput: true
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.nhanvien', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/nhanvien/chamcong/index.blade.php ENDPATH**/ ?>