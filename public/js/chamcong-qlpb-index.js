document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.querySelector('input[name="file_chung"]');
    const filePreview = document.getElementById('filePreview');
    
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        const fileType = file.type;
        const fileName = file.name;
        const fileSize = (file.size / 1024 / 1024).toFixed(2) + ' MB';
        
        let previewHtml = `
            <div class="card">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file me-2" style="font-size: 2rem;"></i>
                        <div>
                            <div class="fw-bold">${fileName}</div>
                            <small class="text-muted">${fileType} • ${fileSize}</small>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        filePreview.innerHTML = previewHtml;
    });
});

// Hàm mở modal import
function showImportModal() {
    $('#importForm')[0].reset();
    $('.form-text').html('Tải lên file (tối đa 5MB)');
    $('#importModal').modal('show');
}

function showExcelImportModal() {
    const month = $('#filterMonth').val();
    $('#excelMonth').val(month);
    $('#excelImportForm')[0].reset();
    $('#excelImportModal').modal('show');
}

// Xử lý submit form import
$('#importForm').on('submit', function(e) {
    e.preventDefault();
    
    const form = $(this);
    const formData = new FormData(this);
    const url = (window.ChamCongQlpb?.importUrl || '') + '?thang=' + $('#filterMonth').val();
    const loadingToast = toastr.info('Đang xử lý file...', {timeOut: 0, closeButton: false});
    
    // Vô hiệu hóa nút và hiển thị trạng thái loading
    const submitBtn = form.find('button[type="submit"]');
    const originalBtnText = submitBtn.html();
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Đang xử lý...');
    
    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            toastr.clear(loadingToast);
            toastr.success(response.message || 'Nhập dữ liệu thành công!');
            $('#importModal').modal('hide');
            
            // Tự động làm mới trang sau 1 giây
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        },
        error: function(xhr) {
            toastr.clear(loadingToast);
            let errorMsg = 'Có lỗi xảy ra khi nhập file';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            } else if (xhr.responseText) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    errorMsg = response.message || errorMsg;
                } catch (e) {
                    errorMsg = xhr.responseText;
                }
            }
            
            toastr.error(errorMsg);
        },
        complete: function() {
            // Khôi phục trạng thái nút
            submitBtn.prop('disabled', false).html(originalBtnText);
        }
    });
});

// Hiển thị tên file khi chọn
$('#importFile').on('change', function() {
    const fileName = $(this).val().split('\\').pop();
    if (fileName) {
        $(this).next('.form-text').html(`Đã chọn: <strong>${fileName}</strong>`);
    }
});

// Xử lý filter theo tháng
function filterByMonth(month) {
    const url = new URL(window.location.href);
    url.searchParams.set('thang', month);
    window.location.href = url.toString();
}

// Xử lý xuất Excel
function exportExcel() {
    const month = document.getElementById('filterMonth').value;
    window.location.href = (window.ChamCongQlpb?.exportUrl || '') + '?thang=' + month;
}

// Xử lý khi chọn file chung
$('#commonFile').on('change', function() {
    const file = this.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('file', file);
    formData.append('thang', $('input[name="thang"]').val());
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    const loadingToast = toastr.info('Đang tải lên file...', {timeOut: 0, closeButton: false});
    
    $.ajax({
        url: window.ChamCongQlpb?.uploadCommonUrl,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            toastr.clear(loadingToast);
            toastr.success(response.message);
            setTimeout(() => window.location.reload(), 1000);
        },
        error: function(xhr) {
            toastr.clear(loadingToast);
            const errorMsg = xhr.responseJSON?.message || 'Có lỗi xảy ra khi tải lên file';
            toastr.error(errorMsg);
        }
    });
});

// Xác nhận trước khi gửi duyệt
$('#submitForApproval').on('click', function(e) {
    e.preventDefault();
    
    const month = document.getElementById('filterMonth').value;
    const monthName = new Date(month + '-01').toLocaleDateString('vi-VN', {month: 'long', year: 'numeric'});
    
    Swal.fire({
        title: 'Xác nhận gửi duyệt',
        html: `Bạn có chắc chắn muốn gửi chấm công tháng <b>${monthName}</b> lên duyệt?<br><br>
              <small class="text-muted">Sau khi gửi, bạn không thể chỉnh sửa dữ liệu tháng này.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Đồng ý',
        cancelButtonText: 'Hủy',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const loadingToast = toastr.info('Đang gửi duyệt...', {timeOut: 0, closeButton: false});
            $.ajax({
                url: window.ChamCongQlpb?.submitUrl,
                type: 'POST',
                data: {
                    thang: month,
                    _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                success: function(response) {
                    toastr.clear(loadingToast);
                    toastr.success(response.message || 'Đã gửi duyệt thành công');
                    setTimeout(() => window.location.reload(), 1000);
                },
                error: function(xhr) {
                    toastr.clear(loadingToast);
                    const errorMsg = xhr.responseJSON?.message || 'Có lỗi xảy ra khi gửi duyệt';
                    toastr.error(errorMsg);
                }
            });
        }
    });
});
// Thông báo từ session: view nên hiển thị bằng inline script trong Blade nếu cần.

