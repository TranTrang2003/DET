<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NhanVienDashboardController extends Controller
{
    public function index()
    {
        return view('nhanvien.dashboard', [
            'user' => Auth::user()
        ]);
    }
    public function chamCong()
    {
        return view('nhanvien.chamcong.index', [  // Changed from 'nhanvien.chamcong'
            'user' => Auth::user()
        ]);
    }
    // public function chamCongStore(Request $request)
    // {
        
    // }
}