<?php

namespace App\Http\Controllers\Quanlyphongban;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HopDong;
use App\Models\NhanVien;
use Illuminate\Support\Facades\Auth;

class HopDongController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Lấy thông tin phòng ban của quản lý đang đăng nhập
        $phongBan = Auth::user()->phongBan;
        
        if (!$phongBan) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn chưa được phân công quản lý phòng ban nào.'
            ], 403);
        }
        
        // Lấy danh sách hợp đồng của nhân viên trong phòng ban
        $hopDongs = HopDong::whereHas('nhanVien', function($query) use ($phongBan) {
                $query->where('phong_ban_id', $phongBan->id);
            })
            ->with(['nhanVien', 'loaiHopDong'])
            ->latest()
            ->paginate(10);
            
        return view('quanlyphongban.hopdong.index', compact('hopDongs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Lấy thông tin phòng ban của quản lý đăng nhập
        $phongBan = Auth::user()->phongBan;
        
        if (!$phongBan) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn chưa được phân công quản lý phòng ban nào.'
            ], 403);
        }
        
        // Lấy danh sách nhân viên thuộc phòng ban
        $nhanViens = NhanVien::where('phong_ban_id', $phongBan->id)
            ->where('trang_thai', 1) // Chỉ lấy nhân viên đang làm việc
            ->get();
            
        return view('quanlyphongban.hopdong.create', compact('nhanViens'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nhan_vien_id' => 'required|exists:nhan_viens,id',
            'loai_hop_dong_id' => 'required|exists:loai_hop_dongs,id',
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'nullable|date|after_or_equal:ngay_bat_dau',
            'luong_co_ban' => 'required|numeric|min:0',
            'he_so_luong' => 'required|numeric|min:0',
            'mo_ta' => 'nullable|string',
        ]);
        
        // Kiểm tra xem nhân viên có thuộc phòng ban của quản lý không
        $phongBan = Auth::user()->phongBan;
        $nhanVien = NhanVien::findOrFail($request->nhan_vien_id);
        
        if ($nhanVien->phong_ban_id !== $phongBan->id) {
            return back()->with('error', 'Bạn không có quyền tạo hợp đồng cho nhân viên này.');
        }
        
        // Tạo hợp đồng mới
        HopDong::create($validated);
        
        return redirect()->route('quanlyphongban.hopdong.index')
            ->with('success', 'Thêm hợp đồng thành công.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $hopDong = HopDong::with(['nhanVien', 'loaiHopDong'])->findOrFail($id);
        
        // Kiểm tra xem hợp đồng có thuộc phòng ban của quản lý không
        $phongBan = Auth::user()->phongBan;
        if ($hopDong->nhanVien->phong_ban_id !== $phongBan->id) {
            abort(403, 'Bạn không có quyền xem hợp đồng này.');
        }
        
        return view('quanlyphongban.hopdong.show', compact('hopDong'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $hopDong = HopDong::findOrFail($id);
        
        // Kiểm tra xem hợp đồng có thuộc phòng ban của quản lý không
        $phongBan = Auth::user()->phongBan;
        if ($hopDong->nhanVien->phong_ban_id !== $phongBan->id) {
            abort(403, 'Bạn không có quyền chỉnh sửa hợp đồng này.');
        }
        
        // Lấy danh sách nhân viên thuộc phòng ban
        $nhanViens = NhanVien::where('phong_ban_id', $phongBan->id)
            ->where('trang_thai', 1) // Chỉ lấy nhân viên đang làm việc
            ->get();
            
        return view('quanlyphongban.hopdong.edit', compact('hopDong', 'nhanViens'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $hopDong = HopDong::findOrFail($id);
        
        // Kiểm tra xem hợp đồng có thuộc phòng ban của quản lý không
        $phongBan = Auth::user()->phongBan;
        if ($hopDong->nhanVien->phong_ban_id !== $phongBan->id) {
            abort(403, 'Bạn không có quyền cập nhật hợp đồng này.');
        }
        
        $validated = $request->validate([
            'nhan_vien_id' => 'required|exists:nhan_viens,id',
            'loai_hop_dong_id' => 'required|exists:loai_hop_dongs,id',
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'nullable|date|after_or_equal:ngay_bat_dau',
            'luong_co_ban' => 'required|numeric|min:0',
            'he_so_luong' => 'required|numeric|min:0',
            'mo_ta' => 'nullable|string',
            'trang_thai' => 'required|in:1,0',
        ]);
        
        // Kiểm tra xem nhân viên mới có thuộc phòng ban của quản lý không
        $nhanVien = NhanVien::findOrFail($request->nhan_vien_id);
        if ($nhanVien->phong_ban_id !== $phongBan->id) {
            return back()->with('error', 'Bạn không có quyền tạo hợp đồng cho nhân viên này.');
        }
        
        $hopDong->update($validated);
        
        return redirect()->route('quanlyphongban.hopdong.index')
            ->with('success', 'Cập nhật hợp đồng thành công.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $hopDong = HopDong::findOrFail($id);
        
        // Kiểm tra xem hợp đồng có thuộc phòng ban của quản lý không
        $phongBan = Auth::user()->phongBan;
        if ($hopDong->nhanVien->phong_ban_id !== $phongBan->id) {
            abort(403, 'Bạn không có quyền xóa hợp đồng này.');
        }
        
        $hopDong->delete();
        
        return redirect()->route('quanlyphongban.hopdong.index')
            ->with('success', 'Xóa hợp đồng thành công.');
    }

    /**
     * Export danh sách hợp đồng ra Excel
     *
     * @return \Illuminate\Http\Response
     */
    public function export()
    {
        // Lấy thông tin phòng ban của quản lý đăng nhập
        $phongBan = Auth::user()->phongBan;
        
        if (!$phongBan) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn chưa được phân công quản lý phòng ban nào.'
            ], 403);
        }
        
        // Lấy danh sách hợp đồng của nhân viên trong phòng ban
        $hopDongs = HopDong::whereHas('nhanVien', function($query) use ($phongBan) {
                $query->where('phong_ban_id', $phongBan->id);
            })
            ->with(['nhanVien', 'loaiHopDong'])
            ->get();
            
        // Tạo file Excel
        return Excel::download(new HopDongExport($hopDongs), 'danh-sach-hop-dong-' . date('d-m-Y') . '.xlsx');
    }
}
