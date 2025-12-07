

<?php $__env->startSection('title', 'Quản lý công-lương'); ?>

<?php $__env->startPush('styles'); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">Quản lý công</h1>
            </div>
        </div>
    </div>

    <!-- Thống kê nhanh -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card" style="border-left: 4px solid #6c757d; background-color: #6c757d; color: white; transition: all 0.3s; margin-bottom: 1rem; height: 100%;">
                <div class="card-body" style="padding: 1rem;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-0" style="font-size: 0.8rem; opacity: 0.9;">Tổng cộng</h6>
                            <h2 class="mb-0" style="font-weight: 600;"><?php echo e($thongKe['tong_so'] ?? 0); ?></h2>
                        </div>
                        <div style="font-size: 2rem; opacity: 0.8;">
                            <i class="fas fa-list"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card border-left-warning bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-0">Chờ duyệt</h6>
                            <h2 class="mb-0"><?php echo e($thongKe['cho_duyet'] ?? 0); ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card border-left-success bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase mb-0">Đã duyệt</h6>
                            <h2 class="mb-0"><?php echo e($thongKe['da_duyet'] ?? 0); ?></h2>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bộ lọc -->
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="month" class="form-label">Chọn tháng</label>
                    <input type="month" class="form-control" id="month" name="month" value="<?php echo e($selectedMonth); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Phòng ban</label>
                    <select name="phong_ban_id" class="form-select">
                        <option value="">Tất cả phòng ban</option>
                        <?php $__currentLoopData = $phongBans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phongBan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($phongBan->id); ?>" <?php echo e(request('phong_ban_id') == $phongBan->id ? 'selected' : ''); ?>>
                                <?php echo e($phongBan->ten_phong_ban); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="trang_thai" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="cho_duyet" <?php echo e(request('trang_thai') == 'cho_duyet' ? 'selected' : ''); ?>>Chờ duyệt</option>
                        <option value="da_duyet" <?php echo e(request('trang_thai') == 'da_duyet' ? 'selected' : ''); ?>>Đã duyệt</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i> Lọc
                    </button>
                    <a href="<?php echo e(url()->current()); ?>" class="btn btn-outline-secondary">Đặt lại</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách chấm công -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <form id="batchForm" method="POST" action="<?php echo e(route('admin.cham-cong.duyet-nhieu')); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="trang_thai" id="batchStatus">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center">
                            <div class="form-check me-3">
                                <input class="form-check-input" type="checkbox" id="selectAll">
                                <label class="form-check-label" for="selectAll">
                                    Chọn tất cả
                                </label>
                            </div>
                            <span id="selectedCount" class="badge bg-primary ms-2" style="display: none;">0</span>
                        </div>

                        
                        
                        <div class="d-flex align-items-center">
                            <button type="button" 
                                    class="btn btn-success btn-sm btn-duyet me-2" 
                                    data-status="da_duyet"
                                    style="font-weight: 500;">
                                <i class="fas fa-check me-1"></i> Duyệt
                            </button>
                        </div>
                    </div>

            <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                            <thead class="table-dark">
                            <tr>
                                <th width="40"></th>
                                <th>STT</th>
                                <th>Mã NV</th>
                                <th>Họ tên</th>
                                <th>Phòng ban</th>
                                <th class="text-center">Tháng</th>
                                <th class="text-center">Ngày công</th>
                                <th class="text-center">Giờ TC</th>
                                <th class="text-center">Trạng thái</th>
                                <!-- <th class="text-center">Thực lãnh (VNĐ)</th> -->
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $chamCongs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $chamCong): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <?php if($chamCong->trang_thai === 'cho_duyet'): ?>
                                            <input class="form-check-input chamcong-checkbox" type="checkbox" 
                                                   name="ids[]" value="<?php echo e($chamCong->id); ?>">
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($chamCongs->firstItem() + $index); ?></td>
                                    <td><?php echo e($chamCong->nhanVien->ma_nhan_vien ?? 'N/A'); ?></td>
                                    <td><?php echo e($chamCong->nhanVien->ho_ten ?? 'N/A'); ?></td>
                                    <td><?php echo e($chamCong->phongBan->ten_phong_ban ?? 'N/A'); ?></td>
                                    <td class="text-center"><?php echo e(\Carbon\Carbon::parse($chamCong->thang)->format('m/Y')); ?></td>
                                    <td class="text-center"><?php echo e($chamCong->so_ngay_cong); ?></td>
                                    <td class="text-center"><?php echo e($chamCong->so_gio_tang_ca); ?></td>
                                    <td class="text-center">
                                        <?php
                                            $badgeClass = [
                                                'cho_duyet' => 'bg-warning',
                                                'da_duyet' => 'bg-success',
                                                'bi_tu_choi' => 'bg-danger',
                                            ][$chamCong->trang_thai] ?? 'bg-secondary';
                                            
                                            $statusText = [
                                                'cho_duyet' => 'Chờ duyệt',
                                                'da_duyet' => 'Đã duyệt',
                                                'bi_tu_choi' => 'Bị từ chối',
                                            ][$chamCong->trang_thai] ?? $chamCong->trang_thai;
                                        ?>
                                        <span class="badge <?php echo e($badgeClass); ?> status-badge">
                                            <?php echo e($statusText); ?>

                                        </span>
                                    </td>

                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?php echo e(route('admin.cham-cong.show', $chamCong->id)); ?>" 
                                               class="btn btn-info" title="Xem chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if($chamCong->trang_thai === 'da_duyet'): ?>
                                                <button type="button" class="btn btn-warning btn-unlock" data-id="<?php echo e($chamCong->id); ?>">
                                                    <i class="fas fa-unlock"></i> Mở khóa
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="11" class="text-center py-4">Không có dữ liệu</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </form>
                
                <?php if($chamCongs->hasPages()): ?>
                    <div class="mt-3">
                        <?php echo e($chamCongs->withQueryString()->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>

$(document).ready(function() {
    
    // Xử lý chọn tất cả
    $('#selectAll').change(function() {
        $('.chamcong-checkbox').prop('checked', $(this).prop('checked'));
        updateSelectedCount();
    });
    
    // Cập nhật số lượng đã chọn
    function updateSelectedCount() {
        const count = $('.chamcong-checkbox:checked').length;
        $('#selectedCount').text(count).toggle(count > 0);
        if (count > 0) {
            $('#selectAll').prop('checked', $('.chamcong-checkbox').length === count);
        }
    }
    
// Xử lý khi chọn từng checkbox
$(document).on('change', '.chamcong-checkbox', updateSelectedCount);
    
    // Xử lý nút duyệt hàng loạt
    $('.btn-duyet').click(function(e) {
        e.preventDefault(); 

        const checkedCount = $('.chamcong-checkbox:checked').length;
        
        if (checkedCount === 0) {
            toastr.warning('Vui lòng chọn ít nhất một bản chấm công để duyệt');
            return;
        }

        const ids = $('.chamcong-checkbox:checked').map(function() {
            return $(this).val();
        }).get();

        if (confirm('Bạn có chắc chắn muốn duyệt các bản chấm công đã chọn?')) {
            const button = $(this);
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Đang xử lý...');
            
            $.ajax({
                url: "<?php echo e(route('admin.cham-cong.duyet-nhieu')); ?>",
                type: 'POST',
                data: {
                    _token: '<?php echo e(csrf_token()); ?>',
                    ids: ids,
                    trang_thai: 'da_duyet'
                },
                success: function(response) {
                        if (response.thanh_cong) {
                            toastr.success(response.thong_bao);
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            toastr.error(response.thong_bao || 'Có lỗi xảy ra');
                        }
                    },
                    error: function(xhr) {
                        const errorMsg = xhr.responseJSON?.thong_bao || 'Có lỗi xảy ra khi kết nối máy chủ';
                        toastr.error(errorMsg);
                    },
                    complete: function() {
                        button.prop('disabled', false).html('<i class="fas fa-check me-1"></i> Duyệt');
                    }
                });
        }
    });

    // Xử lý nút Mở khóa (da_duyet -> nhap)
    $(document).on('click', '.btn-unlock', function() {
        const id = $(this).data('id');
        const lyDo = prompt('Nhập lý do mở khóa (tuỳ chọn):');
        if (id) {
            $.ajax({
                url: "<?php echo e(route('admin.cham-cong.unlock')); ?>",
                type: 'POST',
                data: {
                    _token: '<?php echo e(csrf_token()); ?>',
                    id: id,
                    ly_do: lyDo || ''
                },
                success: function(res){
                    if (res && res.success) {
                        toastr.success('Đã mở khóa, trạng thái chuyển về Nháp');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        toastr.error(res?.message || 'Không thể mở khóa');
                    }
                },
                error: function(xhr){
                    const msg = xhr.responseJSON?.message || 'Có lỗi xảy ra khi mở khóa';
                    toastr.error(msg);
                }
            });
        }
    });

    // Hàm cập nhật thống kê
    function updateStats() {
        // Lấy tổng số bản ghi
        const total = parseInt('<?php echo e($thongKe["tong_so"] ?? 0); ?>');
        
        // Lấy số bản ghi đã duyệt
        const approved = parseInt('<?php echo e($thongKe["da_duyet"] ?? 0); ?>');
        
        // Cập nhật số bản ghi chờ duyệt
        const pending = total - approved;
        $('.bg-warning h2').text(pending);
        
        // Cập nhật tỷ lệ hoàn thành
        const percent = total > 0 ? Math.round((approved / total) * 100) : 0;
        $('.bg-info h2').text(percent + '%');
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/cham-cong/index.blade.php ENDPATH**/ ?>