<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhongBan;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PhongBanController extends Controller
{
    public function index(Request $request)
{
    $search = $request->input('search');
    
    $query = PhongBan::withCount(['nhanViens as so_luong_nhan_vien' => function($query) {
        $query->where('trang_thai', 'dang_lam_viec');
    }])
    ->with('user')
    ->orderBy('id', 'asc');
        
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('ma_phong', 'like', "%{$search}%")
              ->orWhere('ten_phong', 'like', "%{$search}%");
        });
    }
    
    $phongBans = $query->paginate(10);
    $tongPhongBan = PhongBan::count();
    
    return view('admin.phong-ban.index', compact('phongBans', 'tongPhongBan'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten_phong' => 'required|string|max:255|unique:phong_bans,ten_phong',
            'mo_ta' => 'nullable|string',
        ]);

        $phongBan = PhongBan::create($validated);

        return redirect()->route('admin.phong-ban.index')->with('success', 'Thêm phòng ban thành công!');

    }

    // public function update(Request $request, PhongBan $phongBan)
    // {
    //     $validated = $request->validate([
    //         'ten_phong' => ['required', 'string', 'max:255', 
    //                        Rule::unique('phong_bans')->ignore($phongBan->id)],
    //         'mo_ta' => 'nullable|string',
    //     ]);
    
    //     $phongBan->update($validated);
    
    //     if ($request->ajax() || $request->wantsJson()) {
    //         return response()->json(['success' => true]);
    //     }
    
    //     return redirect()->route('admin.phong-ban.index')
    //                     ->with('success', 'Cập nhật phòng ban thành công!');
    // }
    
    public function destroy(PhongBan $phongBan)
    {
        if ($phongBan->nhanViens()->exists()) {
            return back()->with('error', 'Không thể xóa phòng ban vì đang có nhân viên!');
        }

        $phongBan->delete();
        return redirect()->route('admin.phong-ban.index')
                        ->with('success', 'Xóa phòng ban thành công!');
    }
}