<?php

namespace App\Http\Controllers\Quanlyphongban;

use App\Http\Controllers\Controller;
use App\Models\NhanVien;
use App\Models\PhongBan;
use App\Exports\NhanVienDetailExport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Exports\NhanVienExport;


class QuanLyNhanVienController extends Controller
{
    /**
     * Hiển thị danh sách nhân viên thuộc phòng ban của quản lý đang đăng nhập
     */
public function index(Request $request)
{
    // Lấy thông tin phòng ban của quản lý
    $phongBan = Auth::user()->phongBan;
    
    if (!$phongBan) {
        return response()->json([
            'success' => false,
            'message' => 'Bạn chưa được phân công quản lý phòng ban nào.'
        ], 403);
    }

    // Khởi tạo query với điều kiện cơ bản
    $query = NhanVien::where('phong_ban_id', $phongBan->id)
        ->with(['phongBan', 'chucVu']);

    // Xử lý tìm kiếm
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('ho_ten', 'like', "%{$search}%")
              ->orWhere('ma_nhan_vien', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('sdt', 'like', "%{$search}%")
              ->orWhere('cccd', 'like', "%{$search}%");
        });
    }

    // Lọc theo trạng thái
    if ($request->filled('trang_thai')) {
        $query->where('trang_thai', $request->trang_thai);
    }

    // Sắp xếp
    $sortField = $request->get('sort', 'ho_ten');
    $sortDirection = $request->get('direction', 'asc');
    $query->orderBy($sortField, $sortDirection);

    // Phân trang
    $nhanViens = $query->paginate(10)->withQueryString();

    // Thống kê
    $stats = [
        'tongNhanVien' => NhanVien::where('phong_ban_id', $phongBan->id)->count(),
        'dangLamViec' => NhanVien::where('phong_ban_id', $phongBan->id)
                                ->where('trang_thai', 'dang_lam_viec')
                                ->count(),
        'nghiViec' => NhanVien::where('phong_ban_id', $phongBan->id)
                            ->where('trang_thai', 'da_nghi_viec')
                            ->count(),
    ];

    return view('quanlyphongban.nhanvien.index', array_merge(
        compact('nhanViens', 'phongBan'),
        $stats
    ));
}

public function show($id)
{
    // Lấy thông tin phòng ban của quản lý
    $phongBan = Auth::user()->phongBan;
    
    if (!$phongBan) {
        return response()->json([
            'success' => false,
            'message' => 'Bạn chưa được phân công quản lý phòng ban nào.'
        ], 403);
    }

    // Tìm nhân viên thuộc phòng ban của quản lý
    $nhanVien = NhanVien::where('id', $id)
        ->where('phong_ban_id', $phongBan->id)
        ->with(['chucVu', 'phongBan', 'hopDongs' => function($q) {
            $q->orderBy('ngay_bat_dau', 'desc');
        }])
        ->firstOrFail();

    return view('quanlyphongban.nhanvien.show', compact('nhanVien'));

}
public function export(Request $request)
{
    // Lấy thông tin phòng ban của quản lý
    $phongBan = Auth::user()->phongBan;
    
    if (!$phongBan) {
        return response()->json([
            'success' => false,
            'message' => 'Bạn chưa được phân công quản lý phòng ban nào.'
        ], 403);
    }

    // Tạo tên file
    $fileName = 'danh_sach_nhan_vien_' . now()->format('Y-m-d') . '.xlsx';
    
    // Sử dụng export từ admin nhưng với điều kiện phòng ban
    return Excel::download(new \App\Exports\NhanVienExport([
        'phong_ban_id' => $phongBan->id,
        'search' => $request->search,
        'trang_thai' => $request->trang_thai
    ]), $fileName);
}
}