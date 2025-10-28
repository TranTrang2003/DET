

<?php $__env->startSection('title', 'Quản Lý Nhân Viên'); ?>
<?php $__env->startSection('page_title', 'Quản Lý Nhân Viên'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users"></i> Quản Lý Nhân Viên
        </h1>
        <div>
            <!-- <a href="<?php echo e(route('admin.nhan-vien.create')); ?>" class="btn btn-primary me-2">
                <i class="fas fa-plus"></i> Thêm Mới
            </a> -->
            <button class="btn btn-success" onclick="exportExcel()">
                <i class="fas fa-file-excel"></i> Xuất Excel
            </button>
        </div>
    </div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Tổng Nhân Viên</h6>
                        <h2 class="mb-0"><?php echo e($tongNhanVien); ?></h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Đang Làm Việc</h6>
                        <h2 class="mb-0"><?php echo e($dangLamViec); ?></h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title">Đã Nghỉ Việc</h6>
                        <h2 class="mb-0"><?php echo e($nghiViec); ?></h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-times fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Bộ lọc và Tìm kiếm -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-filter"></i> Bộ Lọc & Tìm Kiếm</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.nhan-vien.index')); ?>">
                <div class="row">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Mã nhân viên hoặc Họ tên" 
                               value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="phong_ban_id" class="form-label">Phòng ban</label>
                        <select class="form-select" id="phong_ban_id" name="phong_ban_id">
                            <option value="">Tất cả</option>
                            <?php $__currentLoopData = $phongBans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phongBan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($phongBan->id); ?>" <?php echo e(request('phong_ban_id') == $phongBan->id ? 'selected' : ''); ?>>
                                    <?php echo e($phongBan->ten_phong); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="trang_thai" class="form-label">Trạng thái</label>
                        <select class="form-select" id="trang_thai" name="trang_thai">
                            <option value="">Tất cả</option>
                            <option value="dang_lam_viec" <?php echo e(request('trang_thai') === 'dang_lam_viec' ? 'selected' : ''); ?>>Đang làm việc</option>
                            <option value="da_nghi_viec" <?php echo e(request('trang_thai') === 'da_nghi_viec' ? 'selected' : ''); ?>>Đã nghỉ việc</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                        <a href="<?php echo e(route('admin.nhan-vien.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách nhân viên -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list"></i> Danh Sách Nhân Viên</h5>
        </div>
        <div class="card-body">
            <?php if($nhanViens->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>STT</th>
                                <th>Mã Nhân Viên</th>
                                <th>Họ và Tên</th>
                                <th>CCCD</th>
                                <th>Chức vụ</th>
                                <th>Phòng Ban</th>
                                <th>Trạng Thái</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $nhanViens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nhanVien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e(($nhanViens->currentPage() - 1) * $nhanViens->perPage() + $loop->iteration); ?></td>
                                    <td>
                                        <span class="badge bg-info"><?php echo e($nhanVien->ma_nhan_vien); ?></span>
                                    </td>
                                    <td><?php echo e($nhanVien->ho_ten); ?></td>
                                    <td><?php echo e($nhanVien->cccd ?: 'Chưa cập nhật'); ?></td>
                                    <td><?php echo e($nhanVien->chucVu ? $nhanVien->chucVu->ten_chuc_vu : 'Chưa cập nhật'); ?></td>
                                    <td><?php echo e($nhanVien->phongBan ? $nhanVien->phongBan->ten_phong : 'Chưa phân công'); ?></td>
                                    <td>
                                        <?php switch($nhanVien->trang_thai):
                                            case ('dang_lam_viec'): ?>
                                                <span class="badge bg-success">Đang làm việc</span>
                                                <?php break; ?>
                                            <?php case ('da_nghi_viec'): ?>
                                                <span class="badge bg-danger">Đã nghỉ việc</span>
                                                <?php break; ?>
                                        <?php endswitch; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo e(route('admin.nhan-vien.show', $nhanVien->id)); ?>" 
                                               class="btn btn-sm btn-info" 
                                               title="Xem chi tiết">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo e(route('admin.nhan-vien.edit', $nhanVien->id)); ?>" 
                                               class="btn btn-sm btn-warning" 
                                               title="Chỉnh sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="<?php echo e(route('admin.nhan-vien.destroy', $nhanVien->id)); ?>" 
                                                  method="POST" style="display: inline;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                            <button type="button" 
                                                    class="btn btn-sm btn-danger btn-delete" 
                                                    data-id="<?php echo e($nhanVien->id); ?>"
                                                    title="Xóa">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <!-- Phân trang -->
                    <!-- <div class="d-flex justify-content-center mt-4">
                        <?php echo e($nhanViens->withQueryString()->links()); ?>

                    </div> -->
                <!-- Phân trang -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Hiển thị <?php echo e($nhanViens->firstItem()); ?> - <?php echo e($nhanViens->lastItem()); ?> của <?php echo e($nhanViens->total()); ?> nhân viên
                        </small>
                    </div>
                    <div>
                        <?php echo e($nhanViens->links()); ?>

                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Không tìm thấy nhân viên nào</h5>
                    <p class="text-muted">Hãy tạo nhân viên đầu tiên của bạn!</p>
                    <a href="<?php echo e(route('admin.nhan-vien.create')); ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Thêm nhân viên
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>

// Xử lý xóa nhân viên
$(document).on('click', '.btn-delete', function() {
    var id = $(this).data('id');
    var row = $(this).closest('tr');
    
    Swal.fire({
        title: 'Xác nhận xóa',
        text: 'Bạn có chắc muốn xóa nhân viên này?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Hủy bỏ'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "<?php echo e(route('admin.nhan-vien.destroy', '')); ?>/" + id,
                type: 'POST',
                data: {
                    _token: '<?php echo e(csrf_token()); ?>',
                    _method: 'DELETE'
                },
                success: function(response) {
                    if (response.success) {
                        // Hiển thị thông báo thành công
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 500,
                            timerProgressBar: true,
                            didOpen: (toast) => {
                                toast.addEventListener('mouseenter', Swal.stopTimer)
                                toast.addEventListener('mouseleave', Swal.resumeTimer)
                            }
                        });
                        
                        // Xóa dòng khỏi bảng
                        row.fadeOut(400, function() {
                            $(this).remove();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi',
                            text: response.message
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi',
                        text: 'Có lỗi xảy ra. Vui lòng thử lại sau!'
                    });
                }
            });
        }
    });
});
// function exportExcel() {
//     window.location.href = "<?php echo e(route('admin.nhan-vien.export-excel')); ?>";
// }
async function exportExcel(event) {
    event.preventDefault();
    const btn = event.target;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xuất...';
    
    // Lấy giá trị từ form
    const thang = document.querySelector('input[name="thang"]').value;
    const phongBanId = document.querySelector('select[name="phong_ban_id"]').value;
    
    // Sử dụng URL đầy đủ
    const baseUrl = window.location.origin;
    let url = `${baseUrl}/admin/cham-cong/xuat-bao-cao?`;
    
    // Thêm tham số
    const params = new URLSearchParams();
    if (thang) params.append('thang', thang);
    if (phongBanId) params.append('phong_ban_id', phongBanId);
    
    // Thêm CSRF token
    const token = document.querySelector('meta[name="csrf-token"]').content;
    params.append('_token', token);
    
    console.log('Export URL:', url + params.toString()); // Debug
    
    // Tạo form ẩn để submit
    const form = document.createElement('form');
    form.method = 'GET';
    form.action = url + params.toString();
    form.target = '_blank';
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    // Reset nút sau 2 giây
    setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-file-export me-1"></i> Xuất Excel';
    }, 2000);
}

// Kiểm tra chức vụ trưởng, phó phòng
document.addEventListener('DOMContentLoaded', function() {
    const chucVuSelect = document.getElementById('chuc_vu_id');
    const phongBanSelect = document.getElementById('phong_ban_id');

    if (chucVuSelect && phongBanSelect) {
        function checkPosition() {
            const phongBanId = phongBanSelect.value;
            const chucVuId = chucVuSelect.value;
            const nhanVienId = document.getElementById('nhan_vien_id')?.value; // Chỉ có trong form sửa

            if (!phongBanId || !chucVuId) return;

            let url = `/api/kiem-tra-vi-tri?phong_ban_id=${phongBanId}&chuc_vu_id=${chucVuId}`;
            if (nhanVienId) {
                url += `&tru_nhan_vien_id=${nhanVienId}`;
            }

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (!data.valid) {
                        alert(data.message || 'Vị trí này đã được đảm nhiệm trong phòng ban.');
                        chucVuSelect.value = '';
                    }
                })
                .catch(error => {
                    console.error('Lỗi khi kiểm tra vị trí:', error);
                });
        }

        // Kiểm tra khi thay đổi chức vụ
        chucVuSelect.addEventListener('change', checkPosition);

        // Kiểm tra khi thay đổi phòng ban
        phongBanSelect.addEventListener('change', function() {
            if (chucVuSelect.value) {
                checkPosition();
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/TTNV/index.blade.php ENDPATH**/ ?>