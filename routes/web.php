<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UngTuyenController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NguoiDungController;
use App\Http\Controllers\Admin\ChucVuController;
use App\Http\Controllers\Admin\NhanVienController;
use App\Http\Controllers\Admin\UngVienController;  
use App\Http\Controllers\Admin\HopDongController;
use App\Http\Controllers\Admin\MailController;
use App\Http\Controllers\Admin\LuongController;
use App\Http\Controllers\Admin\BaoCaoController;
use App\Http\Controllers\Admin\TTNVController;
use App\Http\Controllers\Quanlyphongban\QuanlyphongbanDashboardController;
//Route::get('/admin/cham-cong', [\App\Http\Controllers\Admin\ChamCongController::class, 'index']);
use App\Http\Controllers\Admin\ChamCongController;
Route::get('/quanly/cham-cong', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'index']);use App\Http\Controllers\Quanlyphongban\QuanLyNhanVienController;
use App\Http\Controllers\NhanVien\NhanVienDashboardController;
use App\Http\Controllers\NhanVien\ThongtinNV;
use App\Http\Controllers\NhanVien\ChamcongNV;
use App\Http\Controllers\QuanLyPhongBan\LuongController as QlplLuongController;
use App\Http\Controllers\Admin\PhongBanController;
use app\Mail\HenPhongVanMail;
use app\Mail\TrungTuyenMail;
use Illuminate\Support\Facades\Mail;
use app\Mail\TestMail;


// Public routes
Route::get('/', function () {
    return view('trangchu');
})->name('trang_chu');


// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [LoginController::class, 'showLoginForm'])->name('dang_nhap');
    Route::post('/dang-nhap', [LoginController::class, 'login'])->name('xu_ly_dang_nhap');
    Route::get('/dang-ky', [UngTuyenController::class, 'create'])->name('dang-ky');
    Route::post('/dang-ky', [UngTuyenController::class, 'store'])->name('dang-ky.store');
});
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/dang-xuat', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('dang_xuat');

// Thông báo
Route::prefix('notifications')->middleware('auth')->group(function() {
    Route::post('/{notification}/mark-as-read', function($notificationId) {
        auth()->user()->unreadNotifications()->where('id', $notificationId)->update(['read_at' => now()]);
        return response()->json(['success' => true]);
    })->name('notifications.mark-as-read');
    
    Route::post('/mark-all-as-read', function() {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    })->name('notifications.mark-all-as-read');
});
// Registration Routes
Route::get('/dang-ky', function () {
    return view('dangky');
})->name('dang_ky');
Route::get('/dang-ky', [UngTuyenController::class, 'create'])->name('dang-ky');
Route::post('/dang-ky', [UngTuyenController::class, 'store'])->name('dang-ky.store');
Route::post('/ung-tuyen', [UngTuyenController::class, 'store'])->name('ung-tuyen.store');

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
      
        // Quản lý phòng ban
        Route::resource('phong-ban', PhongBanController::class);
        
        // Quản lý người dùng
        Route::resource('nguoi-dung', NguoiDungController::class);
        Route::get('nguoi-dung/tao-tai-khoan-phong-ban', [NguoiDungController::class, 'createPhongBan'])
            ->name('nguoi-dung.tao-tai-khoan-phong-ban');
        Route::post('nguoi-dung/tao-tai-khoan-phong-ban', [NguoiDungController::class, 'storePhongBan'])
            ->name('nguoi-dung.luu-tai-khoan-phong-ban');
        Route::post('nguoi-dung/tao-tai-khoan-tu-dong', [NguoiDungController::class, 'taoTaiKhoanTuDong'])
            ->name('nguoi-dung.tao-tai-khoan-tu-dong');
        Route::post('nguoi-dung/{id}/reset-password', [NguoiDungController::class, 'resetPassword'])
            ->name('nguoi-dung.reset-password');
        Route::put('nguoi-dung/{user}/toggle-status', [NguoiDungController::class, 'toggleStatus'])
            ->name('nguoi-dung.toggle-status');
        Route::delete('nguoi-dung/{user}', [NguoiDungController::class, 'destroy'])
            ->name('admin.nguoi-dung.destroy');
            
        // Route for creating department accounts
        Route::post('phong-ban/tao-tai-khoan', [NguoiDungController::class, 'storePhongBan'])
            ->name('phong-ban.tao-tai-khoan');
            
        Route::delete('phong-ban/{user}', [NguoiDungController::class, 'destroyPhongBan'])
            ->name('phong-ban.destroy-account');
        Route::post('phong-ban/{user}/reset-password', [NguoiDungController::class, 'resetPasswordPhongBan'])
            ->name('phong-ban.reset-password');
        
    
        // Quản lý nhân viên
        Route::resource('nhan-vien', NhanVienController::class);
        Route::get('cuu-nhan-vien', [NhanVienController::class, 'cuuNhanVien'])->name('cuu-nhan-vien.index');
        Route::get('cuu-nhan-vien/{id}', [NhanVienController::class, 'showCuuNhanVien'])->name('cuu-nhan-vien.show');
        Route::put('cuu-nhan-vien/{id}/ngay-nghi-viec', [NhanVienController::class, 'updateNgayNghiViec'])->name('cuu-nhan-vien.update-ngay-nghi-viec');
        Route::get('nhan-vien/export/excel', [NhanVienController::class, 'export'])
            ->name('nhan-vien.export-excel');
        Route::get('nhan-vien/export-detail/{id}', [NhanVienController::class, 'exportDetail'])
            ->name('nhan-vien.exportDetail');
        Route::post('nhan-vien/upload-avatar/{id}', [NhanVienController::class, 'uploadAvatar'])
            ->name('nhan-vien.upload-avatar');
        Route::get('nhan-vien/{id}', [NhanVienController::class, 'show'])
            ->name('nhan-vien.show');
        Route::get('/nhanvien/export', [NhanVienController::class, 'export'])->name('nhanvien.export');


        // Quản lý chức vụ
        Route::get('chuc-vu', [ChucVuController::class, 'index'])->name('chuc-vu.index');
        Route::get('chuc-vu/getData', [ChucVuController::class, 'getData'])->name('chuc-vu.getData');
        Route::post('chuc-vu', [ChucVuController::class, 'store'])->name('chuc-vu.store');
        Route::post('chuc-vu/{chuc_vu}', [ChucVuController::class, 'update'])->name('chuc-vu.update');
        Route::delete('chuc-vu/{chuc_vu}', [ChucVuController::class, 'destroy'])->name('chuc-vu.destroy');
        
        // Quản lý ứng viên
        Route::resource('ung-vien', UngVienController::class)->except(['destroy']);
        Route::delete('ung-vien/{ung_vien}', [UngVienController::class, 'destroy'])->name('ung-vien.destroy');
        Route::get('ung-vien/{id}/trung-tuyen', [UngVienController::class, 'trungTuyen'])->name('ung-vien.trung-tuyen');
        Route::post('ung-vien/chuyen-nhan-su', [UngVienController::class, 'chuyenNhanSu'])->name('ung-vien.chuyen-nhan-su');
        Route::get('ung-vien/{id}/loai', [UngVienController::class, 'loai'])->name('ung-vien.loai');
        Route::post('ung-vien/chuyen-thanh-nhan-vien', [UngVienController::class, 'chuyenThanhNhanVien'])
            ->name('ung-vien.chuyen-thanh-nhan-vien');

        // Hợp đồng
        Route::resource('hop-dong', HopDongController::class);
        Route::get('hop-dong/export', [HopDongController::class, 'export'])->name('hop-dong.export');

        // Lương - tiện ích
        Route::get('luong/find-nv', [\App\Http\Controllers\Admin\LuongController::class, 'findNhanVienByCode'])->name('luong.find-nv');
        Route::post('luong/khau-tru', [\App\Http\Controllers\Admin\LuongController::class, 'storeKhauTru'])->name('luong.khau-tru.store');

        // Chấm công
        Route::resource('cham-cong', ChamCongController::class);
        // Hành động theo trạng thái
        Route::post('cham-cong/approve', [ChamCongController::class, 'approve'])->name('cham-cong.approve');
        Route::post('cham-cong/reject', [ChamCongController::class, 'reject'])->name('cham-cong.reject');
        Route::post('cham-cong/unlock', [ChamCongController::class, 'unlock'])->name('cham-cong.unlock');

        // Xử lý hàng loạt
        Route::post('cham-cong/duyet-nhieu', [ChamCongController::class, 'duyetNhieu'])
            ->name('cham-cong.duyet-nhieu');
        Route::get('cham-cong/xuat-bao-cao', [\App\Http\Controllers\Admin\ChamCongController::class, 'xuatBaoCao'])
            ->name('cham-cong.xuat-bao-cao');


        // Luong
        Route::get('luong/export-all', [LuongController::class, 'exportAll'])->name('luong.export-all');
        Route::get('luong/{id}/export-one', [LuongController::class, 'exportOne'])->name('luong.export-one');
        Route::resource('luong', LuongController::class);

    });

// Quanlyphongban routes
Route::middleware(['auth', 'is_phong_ban'])
    ->prefix('quanlyphongban')
    ->name('quanlyphongban.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Quanlyphongban\QuanlyphongbanDashboardController::class, 'index'])
            ->name('dashboard');

        // Quản lý nhân viên
        Route::prefix('nhan-vien')
            ->name('nhanvien.')
            ->group(function () {
                Route::get('/', [\App\Http\Controllers\Quanlyphongban\QuanLyNhanVienController::class, 'index'])
                    ->name('index');
                Route::get('/{id}', [\App\Http\Controllers\Quanlyphongban\QuanLyNhanVienController::class, 'show'])
                    ->name('show');
                Route::get('/export/excel', [\App\Http\Controllers\Quanlyphongban\QuanLyNhanVienController::class, 'export'])
                    ->name('export-excel');
           
            });
        
        // Luong - Quản lý phòng ban
        // Route::resource('luong', \App\Http\Controllers\Quanlyphongban\LuongController::class)
        //     ->only(['index', 'show']);

        // Route::post('luong/mark-received', [\App\Http\Controllers\Quanlyphongban\LuongController::class, 'markReceived'])
        //     ->name('luong.mark-received');

        // // (tuỳ chọn nếu bạn cần export cho QLPB)
        // Route::get('luong/export-all', [\App\Http\Controllers\Quanlyphongban\LuongController::class, 'exportAll'])
        //     ->name('luong.export-all');
        // Route::get('luong/{id}/export-one', [\App\Http\Controllers\Quanlyphongban\LuongController::class, 'exportOne'])
        //     ->name('luong.export-one');

        // Chấm công qlpb
        Route::prefix('cham-cong')
            ->name('chamcong.')
            ->group(function () {
            Route::get('/', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'create'])->name('create');
            Route::get('/{chamCong}/edit', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'edit'])->name('edit');
            Route::post('/', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'store'])->name('store');
            Route::post('/{chamCong}/update', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'update'])->name('update');

            // Upload file chứng minh chung (hiện có)
            Route::post('/import', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'import'])->name('import');
            Route::post('/upload-common-file', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'uploadCommonFile'])->name('upload-common-file');

            // Excel: tải template và import Excel chấm công
            Route::get('/download-template', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'downloadTemplate'])
                ->name('download-template');
            Route::get('cham-cong/xuat-bao-cao', [\App\Http\Controllers\Admin\ChamCongController::class, 'xuatBaoCao'])
            ->name('cham-cong.xuat-bao-cao');

            // Gửi duyệt chấm công theo tháng
            Route::post('/submit-for-approval', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'submitForApproval'])
                ->name('submit-for-approval');

            Route::post('/import-excel', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'importExcel'])->name('import-excel');

            Route::get('/export', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'export'])   ->name('export');
            // Hành động theo trạng thái
            Route::post('/submit', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'submit'])->name('submit');
            Route::post('/recall', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'recall'])->name('recall');
            Route::post('/resubmit', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'resubmit'])->name('resubmit');

            // Đặt các route động ở cuối để không nuốt các route tĩnh như /download-template
            Route::get('/{chamCong}', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'show'])->name('show');
            Route::delete('/{chamCong}', [\App\Http\Controllers\Quanlyphongban\ChamCongController::class, 'destroy'])->name('destroy');
        });
                

        // Hợp đồng
        Route::prefix('hop-dong')
            ->name('hopdong.')
            ->group(function () {
                Route::get('/', [\App\Http\Controllers\Quanlyphongban\HopDongController::class, 'index'])
                    ->name('index');
                // Add other HopDong routes here as needed
            });

    });

// Nhân viên routes
Route::middleware(['auth', 'role:nhan_vien'])
    ->prefix('nhanvien')
    ->name('nhanvien.')
    ->group(function () {
       Route::get('/dashboard', [NhanVienDashboardController::class, 'index'])->name('dashboard');
        Route::get('/thong-tin', [ThongtinNV::class, 'index'])->name('thongtin.index');
        Route::get('/cham-cong', [ChamcongNV::class, 'chamCong'])->name('chamcong.index');
    });


// Home redirect
Route::get('/home', function () {
    if (!auth()->check()) {
        return redirect()->route('dang_nhap');
    }
    
    $user = auth()->user();
    
    if ($user->is_phong_ban) {
        return redirect()->route('quanlyphongban.dashboard');
    }
    
    return match($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'nhan_vien' => redirect()->route('nhanvien.dashboard'),
        default => redirect('/')
    };
})->name('home');
