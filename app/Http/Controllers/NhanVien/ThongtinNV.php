<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\NhanVien;
use App\Models\HopDong;

class ThongtinNV extends Controller
{
    public function index()
    {
        // Lấy thông tin user đang đăng nhập
        $user = auth()->user();
        
        // Lấy thông tin nhân viên từ user
        $nhanVien = $user->nhanVien;
        
        if (!$nhanVien) {
            return redirect()->back()->with('error', 'Không tìm thấy thông tin nhân viên');
        }
        
        return view('nhanvien.thongtin.index', compact('nhanVien'));
    }
}