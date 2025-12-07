$(document).ready(function() {
    if ($.fn.DataTable) {
        $('#dataTable').DataTable({
            language: { url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Vietnamese.json" },
            order: [[2, "asc"]],
            pageLength: 25
        });
    }

    function timNhanVienTheoMa(code) {
        if (!code) return;
        fetch(`${window.LuongConfig.findNvUrl}?code=${encodeURIComponent(code)}`)
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    $('#kt_ho_ten').val(res.data.ho_ten || '');
                    $('#kt_phong_ban').val(res.data.phong_ban || 'Chưa xác định');
                    $('#kt_ngay_sinh').val(res.data.ngay_sinh || '');
                } else {
                    $('#kt_ho_ten, #kt_phong_ban, #kt_ngay_sinh').val('');
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({icon:'warning', title:'Thông báo', text: res.message || 'Không tìm thấy nhân viên'});
                    } else {
                        alert(res.message || 'Không tìm thấy nhân viên');
                    }
                }
            })
            .catch(() => {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({icon:'error', title:'Lỗi', text:'Không thể tìm nhân viên'});
                } else {
                    alert('Không thể tìm nhân viên');
                }
            });
    }

    $('#btnTimNV').on('click', function(){
        timNhanVienTheoMa($('#kt_ma_nhan_vien').val());
    });
    $('#kt_ma_nhan_vien').on('keyup', function(e){
        if (e.key === 'Enter') timNhanVienTheoMa($(this).val());
    });

    $('#modalKhauTru').on('show.bs.modal', function(){
        $('#kt_thang').val(window.LuongConfig.selectedMonth);
    });
});
