

<?php $__env->startSection('title', 'Chỉnh sửa chấm công'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">
            <i class="fas fa-edit me-2"></i> Chỉnh sửa chấm công nhân viên
        </h1>
        <div>
            <a href="<?php echo e(route('quanlyphongban.chamcong.index', ['thang' => $chamCong->thang])); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Quay lại
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <strong>Thông tin chấm công</strong>
                </div>
                <div class="card-body">
                    <form id="editChamCongForm" action="<?php echo e(route('quanlyphongban.chamcong.update', $chamCong->id)); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" id="chamCongId" value="<?php echo e($chamCong->id); ?>">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Tháng</label>
                                <input type="month" class="form-control" value="<?php echo e($chamCong->thang); ?>" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nhân viên</label>
                                <input type="text" class="form-control" value="<?php echo e(optional($chamCong->nhanVien)->ho_ten ?? ('NV#' . $chamCong->nhan_vien_id)); ?>" disabled>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Số ngày công</label>
                                <input type="number" name="so_ngay_cong" class="form-control" value="<?php echo e($chamCong->so_ngay_cong); ?>" min="0" max="26" step="0.5" required <?php echo e(in_array($chamCong->trang_thai, ['cho_duyet','da_duyet','da_chot']) ? 'disabled' : ''); ?>>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Số giờ tăng ca</label>
                                <input type="number" name="so_gio_tang_ca" class="form-control" value="<?php echo e($chamCong->so_gio_tang_ca); ?>" min="0" step="1" required <?php echo e(in_array($chamCong->trang_thai, ['cho_duyet','da_duyet','da_chot']) ? 'disabled' : ''); ?>>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ghi chú</label>
                            <textarea name="ghi_chu" class="form-control" rows="3" <?php echo e(in_array($chamCong->trang_thai, ['cho_duyet','da_duyet','da_chot']) ? 'disabled' : ''); ?>><?php echo e(old('ghi_chu', $chamCong->ghi_chu ?: $chamCong->ly_do)); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">File đính kèm (ảnh/Word/Excel/PDF)</label>
                            <input type="file" name="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx" <?php echo e(in_array($chamCong->trang_thai, ['cho_duyet','da_duyet','da_chot']) ? 'disabled' : ''); ?>>
                            <?php if($chamCong->file_path): ?>
                                <?php
                                    $paths = explode('|', $chamCong->file_path);
                                ?>
                                
                            <?php endif; ?>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Lưu thay đổi
                            </button>
                            <button type="button" id="btnSubmitForApproval" class="btn btn-success">
                                <i class="fas fa-paper-plane me-1"></i> Gửi duyệt
                            </button>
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
$(function(){
    const recordId = document.getElementById('chamCongId').value;
    const month = `<?php echo e($chamCong->thang); ?>`;

    function submitThisRecord() {
        $.ajax({
            url: "<?php echo e(route('quanlyphongban.chamcong.submit')); ?>",
            type: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                id: recordId
            },
            success: function(res){
                toastr.success(res?.message || 'Đã gửi duyệt bản chấm công');
                setTimeout(() => window.location.href = "<?php echo e(route('quanlyphongban.chamcong.index')); ?>?thang="+month, 800);
            },
            error: function(xhr){
                toastr.error(xhr.responseJSON?.message || 'Không thể gửi duyệt');
                $('#btnSubmitForApproval').prop('disabled', false).html('<i class="fas fa-paper-plane me-1"></i> Gửi duyệt');
            }
        });
    }

    $('#btnSubmitForApproval').on('click', function(){
        const btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Đang gửi...');
        // Lưu thay đổi trước (đúng như index: số ngày, số giờ, file) rồi mới gửi duyệt theo id
        const form = $('#editChamCongForm')[0];
        const formData = new FormData(form);
        $.ajax({
            url: "<?php echo e(route('quanlyphongban.chamcong.update', $chamCong->id)); ?>",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(){
                submitThisRecord();
            },
            error: function(xhr){
                const msg = xhr.responseJSON?.message || 'Lưu thay đổi thất bại, không thể gửi duyệt';
                toastr.error(msg);
                btn.prop('disabled', false).html('<i class="fas fa-paper-plane me-1"></i> Gửi duyệt');
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.quanlyphongban', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/quanlyphongban/chamcong/edit.blade.php ENDPATH**/ ?>