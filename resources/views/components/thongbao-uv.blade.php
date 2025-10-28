<div class="position-relative" id="notification-bell" data-count="{{ $count }}">
    <i class="fas fa-bell fa-lg"></i>
    @if($count > 0)
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            {{ $count > 9 ? '9+' : $count }}
        </span>
    @endif
</div>