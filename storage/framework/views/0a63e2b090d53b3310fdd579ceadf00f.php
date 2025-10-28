<!-- FORM IMPORT FILE CHỨNG MINH - Hiển thị trực tiếp trên trang -->
<form id="importForm" action="<?php echo e(route('quanlyphongban.chamcong.import')); ?>" method="POST" enctype="multipart/form-data" class="card p-3 mb-4">
    <?php echo csrf_field(); ?>

    <h5 class="mb-3">Import File Chứng minh cho Nhân viên</h5>

    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Tháng/Năm</label>
            <input type="month" name="thang" class="form-control" value="<?php echo e(now()->format('Y-m')); ?>" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Chọn file chứng minh</label>
            <input type="file" name="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
            <small class="text-muted">Định dạng: JPG, PNG, PDF. Dung lượng tối đa: 5MB</small>
        </div>

        <input type="hidden" name="type" value="chung_minh">

        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Tải lên</button>
        </div>
    </div>
</form>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('importForm');
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalBtnText = submitBtn.innerHTML;

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';

        try {
            // Send request
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            // Check if response is OK
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            // Parse JSON response
            const result = await response.json();
            
            // Check if the response indicates success
            if (result && result.success) {
                // Show success message
                toastr.success(result.message || 'Thành công!');
                
                // Reload the page after 1.5 seconds
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                // Show error message from server
                throw new Error(result.message || 'Có lỗi xảy ra khi xử lý');
            }
        } catch (error) {
            console.error('Error:', error);
            // Show error message
            toastr.error(error.message || 'Đã xảy ra lỗi khi tải lên file');
        } finally {
            // Reset button state
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\xampp\htdocs\DET\resources\views/quanlyphongban/chamcong/import.blade.php ENDPATH**/ ?>