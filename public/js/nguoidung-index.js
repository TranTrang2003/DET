$(function(){
    $(document).on('click', '[data-action]', function(e){
        e.preventDefault();
        const btn = $(this);
        const action = btn.data('action');
        const url = btn.data('url');
        const confirmMsg = {
            delete: 'Bạn có chắc muốn xóa tài khoản này?',
            reset: 'Đặt lại mật khẩu cho tài khoản này?',
            toggle: 'Thay đổi trạng thái tài khoản?'
        };

        if (action === 'delete' && !confirm(confirmMsg[action])) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const payload = {_token: csrf};
        // Map HTTP override only when cần
        if (action === 'delete') {
            payload._method = 'DELETE';
        } else if (action === 'toggle') {
            payload._method = 'PUT';
        } // action === 'reset' => giữ POST mặc định, không _method

        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        $.ajax({
            url: url,
            type: 'POST',
            data: payload,
            success: function(res){
                Swal.fire({
                    icon: 'success',
                    title: (res && res.message) ? res.message : 'Hoàn tất',
                    showConfirmButton: false,
                    timer: 1200
                }).then(() => location.reload());
            },
            error: function(){
                Swal.fire('Lỗi', 'Không thể thực hiện thao tác', 'error');
                btn.prop('disabled', false).html('<i class="fas fa-redo"></i>');
            }
        });
    });
});
