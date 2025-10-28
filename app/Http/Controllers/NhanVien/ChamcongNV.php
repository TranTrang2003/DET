<?php

namespace App\Http\Controllers\NhanVien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ChamCong;


class ChamcongNV extends Controller
{
    public function chamCong(Request $request)
    {
        $user = Auth::user()->load('nhanVien.chamCongs');
            
        $thang = $request->input('thang', now()->format('Y-m'));

        $chamCongs = ChamCong::with(['phongBan'])
            ->where('nhan_vien_id', $user->nhan_vien_id)
            ->where('thang', 'like', "$thang%")
            ->orderBy('thang', 'desc')
            ->paginate(10);

        return view('nhanvien.chamcong.index', compact('chamCongs'));
    }
    
}