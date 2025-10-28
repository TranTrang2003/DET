<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class LoginController extends Controller
{
    // Hiển thị form đăng nhập
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('trang_chu');
        }
        return view('dangnhap'); 
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        \Log::info('Thử đăng nhập với: ' . $request->email);
    
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không đúng định dạng',
            'password.required' => 'Vui lòng nhập mật khẩu',
        ]);
    
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            \Log::info('Đăng nhập thành công: ' . $user->email);
            
            return match(true) {
                $user->is_phong_ban => redirect()->route('quanlyphongban.dashboard'),
                $user->role === 'admin' => redirect()->route('admin.dashboard'),
                $user->role === 'nhan_vien' => redirect()->route('nhanvien.dashboard'),
                default => redirect('/')
            };
        }
    
        \Log::warning('Đăng nhập thất bại: ' . $request->email);
        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->withInput($request->only('email'));
    }

    // Xử lý đăng xuất
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('dang_nhap'); // Chuyển hướng về route đăng nhập
    }
}