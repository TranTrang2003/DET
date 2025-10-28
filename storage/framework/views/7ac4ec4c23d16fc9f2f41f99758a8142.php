<!-- Modal Sửa chấm công -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cập nhật chấm công</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="modal-body">
                    <input type="hidden" name="nhan_vien_id" id="edit_nhan_vien_id">
                    <div class="mb-3">
                        <label class="form-label">Số ngày công</label>
                        <input type="number" class="form-control" name="so_ngay_cong" id="edit_so_ngay_cong" min="0" max="31" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số giờ tăng ca</label>
                        <input type="number" class="form-control" name="so_gio_tang_ca" id="edit_so_gio_tang_ca" step="0.5" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File đính kèm</label>
                        <input type="file" class="form-control" name="file" id="edit_file" accept=".pdf,.doc,.docx,.jpg,.png">
                        <small class="text-muted">Chấp nhận file: Word, hình ảnh,...</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" name="ghi_chu" id="edit_ghi_chu" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function openEditModal(nhanVienId) {
    // Lấy dữ liệu từ hàng tương ứng
    const row = $(`input[name^="so_ngay_cong"][name$="[${nhanVienId}]"]`).closest('tr');
    
    // Điền dữ liệu vào form
    $('#edit_nhan_vien_id').val(nhanVienId);
    $('#edit_so_ngay_cong').val(row.find('input[name^="so_ngay_cong"]').val());
    $('#edit_so_gio_tang_ca').val(row.find('input[name^="so_gio_tang_ca"]').val());
    
    // Xử lý submit form
    $('#editForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        $.ajax({
            url: '/quanlyphongban/cham-cong/' + nhanVienId + '/update',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                location.reload();
            },
            error: function(xhr) {
                alert(xhr.responseJSON?.message || 'Có lỗi xảy ra');
            }
        });
    });
    
    // Mở modal
    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}
</script>
<?php $__env->stopPush(); ?><?php /**PATH C:\xampp\htdocs\DET\resources\views/quanlyphongban/chamcong/edit.blade.php ENDPATH**/ ?>