

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0"><i class="fas fa-id-card"></i> Quản Lý Chức Vụ</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
            <i class="fas fa-plus"></i> Thêm Chức Vụ
        </button>
    </div>

    <!-- Bộ lọc -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-filter"></i> Bộ Lọc</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('admin.chuc-vu.index')); ?>">
                <div class="row">
                    <div class="col-md-9">
                        <label for="search" class="form-label">Tìm kiếm</label>
                        <input type="text" class="form-control" id="search" name="search"
                               placeholder="Tìm theo tên chức vụ"
                               value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Tìm Kiếm
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng danh sách -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-list"></i> Danh Sách Chức Vụ</h5>
        </div>
        <div class="card-body">
            <?php if($chucVus->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="10%" class="text-center">STT</th>
                                <th class="text-center">Tên Chức Vụ</th>
                                <th width="15%" class="text-center">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $chucVus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $chucVu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="text-center"><?php echo e($loop->iteration); ?></td>
                                <td class="text-center"><?php echo e($chucVu->ten_chuc_vu); ?></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm edit-btn"
                                            data-id="<?php echo e($chucVu->id); ?>"
                                            data-name="<?php echo e($chucVu->ten_chuc_vu); ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm delete-btn"
                                            data-id="<?php echo e($chucVu->id); ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Phân trang -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <small class="text-muted">
                        Hiển thị <?php echo e($chucVus->firstItem()); ?> - <?php echo e($chucVus->lastItem()); ?> / <?php echo e($chucVus->total()); ?>

                    </small>
                    <?php echo e($chucVus->appends(request()->query())->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-briefcase fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Không tìm thấy chức vụ nào</h5>
                    <p class="text-muted">Hãy tạo chức vụ đầu tiên của bạn!</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
                        <i class="fas fa-plus"></i> Thêm Chức Vụ
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Thêm -->
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="createForm" action="<?php echo e(route('admin.chuc-vu.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Thêm chức vụ mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label for="ten_chuc_vu" class="form-label">Tên chức vụ <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="ten_chuc_vu" name="ten_chuc_vu" required>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Lưu</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Sửa -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <input type="hidden" id="edit_id" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chỉnh sửa chức vụ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label for="edit_ten_chuc_vu" class="form-label">Tên chức vụ <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="edit_ten_chuc_vu" name="ten_chuc_vu" required>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .table th, .table td { vertical-align: middle; }
    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function() {
    // 🟢 Thêm chức vụ
    $('#createForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const btn = form.find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Đang lưu...');
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(res) {
                $('#modalCreate').modal('hide');
                Swal.fire('Thành công!', res.message || 'Đã thêm chức vụ!', 'success');
                setTimeout(() => location.reload(), 1200);
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errs = xhr.responseJSON.errors;
                    $.each(errs, (k, v) => {
                        const input = form.find('[name="'+k+'"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(v[0]);
                    });
                } else {
                    Swal.fire('Lỗi!', 'Không thể thêm chức vụ', 'error');
                }
            },
            complete: () => btn.prop('disabled', false).html('Lưu')
        });
    });

    // 🟡 Mở modal sửa
    $(document).on('click', '.edit-btn', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        $('#edit_id').val(id);
        $('#edit_ten_chuc_vu').val(name);
        $('#editForm').attr('action', "<?php echo e(url('admin/chuc-vu')); ?>/" + id);
        $('#modalEdit').modal('show');
    });

    // 🟠 Cập nhật chức vụ
    $('#editForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const btn = form.find('button[type="submit"]');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Đang cập nhật...');
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            success: function(res) {
                $('#modalEdit').modal('hide');
                Swal.fire('Thành công!', res.message || 'Cập nhật thành công!', 'success');
                setTimeout(() => location.reload(), 1200);
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errs = xhr.responseJSON.errors;
                    $.each(errs, (k, v) => {
                        const input = form.find('[name="'+k+'"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(v[0]);
                    });
                } else {
                    Swal.fire('Lỗi!', 'Không thể cập nhật', 'error');
                }
            },
            complete: () => btn.prop('disabled', false).html('Cập nhật')
        });
    });

    // 🔴 Xóa chức vụ
    $(document).on('click', '.delete-btn', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Xác nhận xóa?',
            text: 'Bạn sẽ không thể khôi phục dữ liệu này!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Xóa',
            cancelButtonText: 'Hủy'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "<?php echo e(url('admin/chuc-vu')); ?>/" + id,
                    method: 'DELETE',
                    data: { _token: '<?php echo e(csrf_token()); ?>' },
                    success: function(res) {
                        Swal.fire('Đã xóa!', res.message || 'Xóa chức vụ thành công!', 'success');
                        setTimeout(() => location.reload(), 1000);
                    },
                    error: function() {
                        Swal.fire('Lỗi!', 'Không thể xóa chức vụ này.', 'error');
                    }
                });
            }
        });
    });

    // Reset form khi đóng modal
    $('.modal').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
        $(this).find('.is-invalid').removeClass('is-invalid');
        $(this).find('.invalid-feedback').text('');
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/admin/chuc-vu/index.blade.php ENDPATH**/ ?>