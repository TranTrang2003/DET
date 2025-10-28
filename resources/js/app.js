import './bootstrap';
// resources/js/app.js

$(document).on('click', '.mark-as-read', function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    const notificationId = $(this).data('id');
    const $notification = $(this).closest('li');
    
    $.post(`/notifications/${notificationId}/mark-as-read`, {
        _token: '{{ csrf_token() }}'
    }, function() {
        $notification.fadeOut(300, function() {
            $(this).remove();
            updateNotificationCount();
        });
    });
});

function updateNotificationCount() {
    const count = $('.dropdown-item:not(.text-muted)').length - 1; // Trừ đi mục "Không có thông báo"
    const $badge = $('#notificationsDropdown .badge');
    
    if (count > 0) {
        $badge.text(count).show();
    } else {
        $badge.hide();
    }
}
