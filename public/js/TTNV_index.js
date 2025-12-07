
// Xử lý xóa nhân viên
$(document).on('click', '.btn-delete', function() {
    var id = $(this).data('id');
    var row = $(this).closest('tr');
    var form = $(this).closest('form');

    // Lấy URL xóa từ action của form và token từ input ẩn
    var url = form.attr('action');
    var token = form.find('input[name="_token"]').val();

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
                url: url,
                type: 'POST',
                data: {
                    _token: token,
                    _method: 'DELETE'
                },
                success: function(response) {
                    if (response && response.success) {
                        // Hiển thị thông báo thành công
                        Swal.fire({
                            position: 'center',
                            icon: 'success',
                            title: response.message || 'Xóa nhân viên thành công!',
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
                            text: (response && response.message) ? response.message : 'Không thể xóa nhân viên.'
                        });
                    }
                },
                error: function(xhr) {
                    let msg = 'Có lỗi xảy ra. Vui lòng thử lại sau!';
                    if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi',
                        text: msg
                    });
                }
            });
        }
    });
});

function exportNhanVienExcel(btn) {
    try {
        const baseUrl = btn.getAttribute('data-export-url');
        if (!baseUrl) {
            console.error('Thiếu data-export-url trên nút export');
            return;
        }

        const trang_thai = document.getElementById('trang_thai')?.value || '';
        const phong_ban_id = document.getElementById('phong_ban_id')?.value || '';

        const params = new URLSearchParams();
        if (trang_thai) params.append('trang_thai', trang_thai);
        if (phong_ban_id) params.append('phong_ban_id', phong_ban_id);

        const url = params.toString() ? `${baseUrl}?${params.toString()}` : baseUrl;
        window.location.href = url;
    } catch (e) {
        console.error('Lỗi khi chuẩn bị export:', e);
    }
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
