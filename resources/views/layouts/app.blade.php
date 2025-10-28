<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('tieu_de') - Công Ty Dệt May </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('trang_chu') }}">
                <i class="fas fa-building me-2"></i>Chào mừng bạn !!!
            </a>
            <div class="ms-auto">
                <a href="{{ route('dang_nhap') }}" class="btn btn-outline-light me-2">
                    <i class="fas fa-sign-in-alt me-1"></i> Đăng Nhập
                </a>
                <a href="{{ route('dang_ky') }}" class="btn btn-light">
                    <i class="fas fa-user-plus me-1"></i> Đăng Ký
                </a>
            </div>
        </div>
    </nav>

    @yield('noi_dung')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>