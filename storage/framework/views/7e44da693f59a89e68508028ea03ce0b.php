

<?php $__env->startSection('title', 'Quản Lý Phòng Ban'); ?>
<?php $__env->startSection('page_title', 'Quản Lý Phòng Ban'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-building"></i> Quản Lý Phòng Ban
        </h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus"></i> Thêm Phòng Ban
        </button>
    </div>

    <!-- Statistics Card -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Tổng Phòng Ban</h6>
                            <h2 class="mb-0"><?php echo e($tongPhongBan); ?></h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-building fa-2x"></i>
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
            <form method="GET" action="<?php echo e(route('admin.phong-ban.index')); ?>">
                <div class="row">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Mã phòng ban hoặc Tên phòng ban" 
                               value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Tìm kiếm
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách phòng ban -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list"></i> Danh Sách Phòng Ban</h5>
        </div>
        <div class="card-body">
            <?php if($phongBans->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>STT</th>
                                <th>Mã Phòng Ban</th>
                                <th>Tên Phòng Ban</th>
                                <th>Số Lượng Nhân Viên</th>
                                <th>Ngày Tạo</th>
                                <th>Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $phongBans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phongBan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e(($phongBans->currentPage() - 1) * $phongBans->perPage() + $loop->iteration); ?></td>
                                    <td>
                                        <span class="badge bg-info"><?php echo e($phongBan->ma_phong); ?></span>
                                    </td>
                                    <td><?php echo e($phongBan->ten_phong); ?></td>
                                    <td>
                                        <span class="badge <?php echo e(($phongBan->so_luong_nhan_vien ?? 0) > 0 ? 'bg-primary' : 'bg-secondary'); ?>">
                                            <?php echo e($phongBan->so_luong_nhan_vien ?? 0); ?>

                                        </span>
                                    </td>
                                    <td><?php echo e($phongBan->created_at->format('d/m/Y H:i')); ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <!-- <button class="btn btn-sm btn-warning" 
                                                    onclick="editPhongBan(<?php echo e($phongBan->id); ?>, '<?php echo e(addslashes($phongBan->ten_phong)); ?>')"
                                                    title="Chỉnh sửa">
                                                <i class="fas fa-edit"></i>
                                            </button> -->
                                            <form action="<?php echo e(route('admin.phong-ban.destroy', $phongBan->id)); ?>" 
                                                  method="POST" style="display: inline;"
                                                  onsubmit="return confirm('Bạn có chắc muốn xóa phòng ban này?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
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
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Hiển thị <?php echo e($phongBans->firstItem()); ?> - <?php echo e($phongBans->lastItem()); ?> của <?php echo e($phongBans->total()); ?> phòng ban
                        </small>
                    </div>
                    <div>
                        <?php echo e($phongBans->withQueryString()->links()); ?>

                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Không tìm thấy phòng ban nào</h5>
                    <p class="text-muted">Hãy tạo phòng ban đầu tiên của bạn!</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fas fa-plus"></i> Thêm Phòng Ban
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Thêm Phòng Ban -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Thêm Phòng Ban</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('admin.phong-ban.store')); ?>" method="POST" id="addForm">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="ten_phong" class="form-label">Tên Phòng Ban <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="ten_phong" name="ten_phong" required>
                        <?php $__errorArgs = ['ten_phong'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Thêm Phòng Ban</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Chỉnh Sửa Phòng Ban -->
<!-- <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Chỉnh Sửa Phòng Ban</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_ten_phong" class="form-label">Tên Phòng Ban <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_ten_phong" name="ten_phong" required>
                        <?php $__errorArgs = ['ten_phong'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Cập Nhật</button>
                </div>
            </form>
        </div>
    </div>
</div> -->
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
// function editPhongBan(id, tenPhong) {
//     console.log('Editing:', id, tenPhong);
    
//     const editForm = document.getElementById('editForm');
//     const editTenPhong = document.getElementById('edit_ten_phong');
    
//     if (!editForm || !editTenPhong) {
//         console.error('Không tìm thấy form hoặc input cần thiết');
//         return;
//     }
    
//     // Cập nhật action URL
//     editForm.action = "<?php echo e(route('admin.phong-ban.update', '')); ?>/" + id;
//     editTenPhong.value = tenPhong;
    
//     // Khởi tạo và hiển thị modal
//     const editModal = new bootstrap.Modal(document.getElementById('editModal'));
//     editModal.show();
// }

// Handle form submission with AJAX
$(document).ready(function() {
    // Edit form submission
    $('#editForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    // Hiển thị thông báo thành công
                    alert('Cập nhật thành công!');
                    // Tải lại trang để cập nhật dữ liệu
                    window.location.reload();
                }
            },
            error: function(xhr) {
                console.error('Lỗi:', xhr.responseText);
                alert('Có lỗi xảy ra: ' + (xhr.responseJSON?.message || 'Lỗi không xác định'));
            }
        });
    });
});

    // Add form submission
    $('#addForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if(response.success) {
                    $('#addModal').modal('hide');
                    window.location.reload();
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    let errorMessage = '';
                    for (const [key, value] of Object.entries(errors)) {
                        errorMessage += value[0] + '\n';
                    }
                    alert(errorMessage);
                } else {
                    alert('Có lỗi xảy ra: ' + (xhr.responseJSON?.message || 'Lỗi không xác định'));
                }
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/phong-ban/index.blade.php ENDPATH**/ ?>