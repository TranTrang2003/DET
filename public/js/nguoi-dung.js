$(document).ready(function () {
    // Department checkboxes
    $('#checkAllPhongBan').on('change', function() {
        const isChecked = $(this).prop('checked');
        $('.phong-ban-checkbox').prop('checked', isChecked);
    });

    // Employee checkboxes
    $('#checkAllNhanVien').on('change', function() {
        const isChecked = $(this).prop('checked');
        $('.nhan-vien-checkbox').prop('checked', isChecked);
    });

    // Department account creation
    $('#createPhongBanAccount').on('click', function() {
        const selected = $('.phong-ban-checkbox:checked');
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ Vui lòng chọn ít nhất một phòng ban!',
                confirmButtonText: 'Đã hiểu'
            });
            return;
        }

        const btn = $(this);
        const btnText = btn.html();
        
        btn.prop('disabled', true)
           .html('<span class="btn-loading"></span> Đang xử lý...');

        // Prepare form data
        const formData = new FormData();
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrf) formData.append('_token', csrf);
        selected.each(function() {
            formData.append('phong_ban_ids[]', $(this).val());
        });

        // Send AJAX request
        const url = $('#createPhongBanAccount').data('url');
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Thành công!',
                    text: 'Đã tạo tài khoản cho ' + selected.length + ' phòng ban',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.reload();
                });
            },
            error: function(xhr) {
                let errorMessage = 'Đã xảy ra lỗi khi tạo tài khoản';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: errorMessage,
                    confirmButtonText: 'Đã hiểu'
                });
            },
            complete: function() {
                btn.prop('disabled', false).html(btnText);
            }
        });
    });

    // Employee form submission
    $('#createUserForm').on('submit', function(e) {
        e.preventDefault();

        const selected = $('.nhan-vien-checkbox:checked');
        if (selected.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: '⚠️ Vui lòng chọn ít nhất một nhân viên!',
                confirmButtonText: 'Đã hiểu'
            });
            return;
        }

        const btn = $('#submitBtn');
        const btnText = btn.html();
        
        btn.prop('disabled', true)
           .html('<span class="btn-loading"></span> Đang xử lý...');
        
        // Submit the form
        this.submit();
    });
});
