document.addEventListener('DOMContentLoaded', function () {
  // Xử lý xóa
  $(document).on('click', '.btn-delete', function (e) {
    e.preventDefault();
    const url = $(this).data('url');
    if (!url) {
      alert('Thiếu URL xóa.');
      return;
    }

    if (confirm('Bạn có chắc chắn muốn xóa hợp đồng này?')) {
      const row = $(this).closest('tr');
      const token =
        document.querySelector('meta[name="csrf-token"]')?.content || '';

      $.ajax({
        url: url,
        type: 'POST',
        data: {
          _method: 'DELETE',
          _token: token,
        },
        success: function (response) {
          if (response && response.success) {
            row.fadeOut(400, function () {
              $(this).remove();
              // Cập nhật lại số thứ tự
              $('tbody tr').each(function (index) {
                $(this).find('td:first').text(index + 1);
              });
            });
          } else {
            alert(response?.message || 'Có lỗi xảy ra khi xóa hợp đồng');
          }
        },
        error: function () {
          alert('Có lỗi xảy ra khi xóa hợp đồng');
        },
      });
    }
  });
});