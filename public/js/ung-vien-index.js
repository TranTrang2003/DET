document.addEventListener('DOMContentLoaded', function () {

    // ✅ Chọn tất cả / bỏ chọn tất cả@
    const checkAll = document.getElementById('checkAll');
    const items = document.querySelectorAll('.checkItem');

    checkAll.addEventListener('change', function() {
        items.forEach(cb => cb.checked = this.checked);
    });

    // ✅ Nếu bỏ tick từng người → bỏ tick "chọn tất cả"
    items.forEach(cb => {
        cb.addEventListener('change', function() {
            checkAll.checked = document.querySelectorAll('.checkItem:checked').length === items.length;
        });
    });

    // ✅ Nút "Chuyển thành nhân viên"
const btn = document.getElementById('btnChuyenThanhNV');
btn.addEventListener('click', async function() {
    const selected = Array.from(document.querySelectorAll('.checkItem:checked')).map(cb => cb.value);

    if (selected.length === 0) {
        alert('⚠️ Vui lòng chọn ít nhất một ứng viên!');
        return;
    }

    if (confirm('Bạn có chắc chắn muốn chuyển các ứng viên này thành nhân viên?')) {
        try {
            // Hiển thị trạng thái loading
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';

            const url = btn.getAttribute('data-chuyen-url');
            const csrf = btn.getAttribute('data-csrf') || document.querySelector('meta[name="csrf-token"]')?.content;

            if (!url) throw new Error('Thiếu data-chuyen-url trên nút');
            if (!csrf) throw new Error('Không tìm thấy CSRF token');

            console.log('Chuyen URL =', url); // debug

            const response = await fetch(url, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrf,
                    "Accept": "application/json"
                },
                body: JSON.stringify({ 
                    ids: selected
                })
            });

            // Kiểm tra nếu response không phải JSON
            const contentType = response.headers.get("content-type");
            if (!contentType || !contentType.includes("application/json")) {
                const text = await response.text();
                console.error('Unexpected response:', text);
                throw new Error('Server returned non-JSON response');
            }

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Có lỗi xảy ra');
            }

            alert(data.message);
            if (data.success) {
                window.location.reload();
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Lỗi: ' + (error.message || 'Đã xảy ra lỗi khi xử lý yêu cầu'));
        } finally {
            // Khôi phục trạng thái nút
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-user-plus me-1"></i> Chuyển thành nhân viên';
        }
    }
});
});
