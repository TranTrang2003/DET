<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NhanVien;
use App\Models\PhongBan;
use App\Models\ChucVu;
use App\Models\UngVien;

//use App\Models\HopDong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Rules\KiemTraViTri;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NhanVienExport;
use App\Exports\NhanVienDetailExport;
use Carbon\Carbon;

class NhanVienController extends Controller
{

    public function index(Request $request)
{
    // Lấy danh sách nhân viên với các mối quan hệ
    $query = NhanVien::with(['phongBan', 'chucVu']);

    // Thống kê
    $tongNhanVien = NhanVien::count();
    $dangLamViec = NhanVien::where('trang_thai', 'dang_lam_viec')->count();
    $nghiViec = NhanVien::where('trang_thai', 'da_nghi_viec')->count();

    // Lọc theo trạng thái
    if ($request->filled('trang_thai')) {
        $query->where('trang_thai', $request->trang_thai);
    }

    // Lọc theo phòng ban
    if ($request->filled('phong_ban_id')) {
        $query->where('phong_ban_id', $request->phong_ban_id);
    }

    // Tìm kiếm
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('ho_ten', 'like', "%{$search}%")
              ->orWhere('ma_nhan_vien', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('sdt', 'like', "%{$search}%");
        });
    }

    // Sắp xếp
    $sortField = $request->get('sort', 'id');
    $sortDirection = $request->get('direction', 'asc');
    $nhanViens = $query->orderBy($sortField, $sortDirection)->paginate(10);

    // Lấy danh sách phòng ban cho filter
    $phongBans = PhongBan::all();

    return view('admin.TTNV.index', compact(
        'nhanViens',
        'phongBans',
        'tongNhanVien',
        'dangLamViec',
        'nghiViec'
    ));
}

    /**
     * Show the form for creating a new resource.
     */
    // public function create()
    // {
    //     $phongBans = PhongBan::all();
    //     $chucVus = ChucVu::all();
    //     return view('admin.TTNV.create', compact('phongBans', 'chucVus'));
    // }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ho_ten' => 'required|string|max:255',
            'email' => 'required|email|unique:nhan_viens,email',
            'sdt' => 'required|string|max:15',
            'cccd' => 'required|string|max:20|unique:nhan_viens,cccd',
            'ngay_sinh' => 'required|date',
            'gioi_tinh' => 'required|in:nam,nu,khac',
            'dia_chi' => 'required|string',
            'phong_ban_id' => 'required|exists:phong_bans,id',
            'chuc_vu_id' => [
            'required',
            'exists:chuc_vus,id',
            new KiemTraViTri($request->phong_ban_id)
            ],
            'ngay_bat_dau' => 'required|date',
            'trang_thai' => 'required|in:' . implode(',', [
                \App\Models\NhanVien::TRANG_THAI_DANG_LAM_VIEC, 
                \App\Models\NhanVien::TRANG_THAI_DA_NGHI_VIEC
            ]),           
             'vi_tri_ung_tuyen' => 'nullable|string|max:255',
            'kinh_nghiem' => 'nullable|string',
            'cv_path' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'ghi_chu' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // Tạo mã nhân viên tự động
        // $maNhanVien = 'NV' . date('Ymd') . (NhanVien::count() + 1);
        // $validated['ma_nhan_vien'] = $maNhanVien;

        // Xử lý upload file CV nếu có
        if ($request->hasFile('cv_path')) {
            $path = $request->file('cv_path')->store('cvs', 'public');
            $validated['cv_path'] = $path;
        }

        NhanVien::create($validated);

        return redirect()->route('admin.nhan-vien.index')
            ->with('success', 'Thêm nhân viên thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
    $nhanVien = NhanVien::with(['phongBan', 'chucVu'])->findOrFail($id);
    return view('admin.TTNV.show', compact('nhanVien'));
}
// anh dai dien
public function uploadAvatar(Request $request, $id)
{
    $nhanVien = NhanVien::findOrFail($id);
    if ($request->hasFile('anh_dai_dien')) {
        $path = $request->file('anh_dai_dien')->store('nhanvien/avatar', 'public');
        $nhanVien->update(['anh_dai_dien' => $path]);
        return response()->json(['success' => true]);
    }
    return response()->json(['success' => false, 'message' => 'Không có file tải lên']);
}

public function exportDetail($id)
{
    $nhanVien = NhanVien::with(['phongBan', 'chucVu'])->findOrFail($id);

    $fileName = 'Thong_tin_nhan_vien_' . $nhanVien->ma_nhan_vien . '.xlsx';
    return Excel::download(new NhanVienDetailExport($nhanVien), $fileName);
}


    /**
     * Show the form for editing the specified resource.
     */
public function edit(string $id)
{
    $nhanVien = NhanVien::findOrFail($id);
    $phongBans = PhongBan::all();
    $chucVus = ChucVu::all();
    
    // Get the counts for the dashboard
    $tongNhanVien = NhanVien::count();
    $nhanVienDangLamViec = NhanVien::where('trang_thai', 'dang_lam_viec')->count();
    $nhanVienDaNghiViec = NhanVien::where('trang_thai', 'nghi_viec')->count();
    
    return view('admin.TTNV.edit', compact(
        'nhanVien', 
        'phongBans',
        'chucVus',
        'tongNhanVien',
        'nhanVienDangLamViec',
        'nhanVienDaNghiViec'
    ));
}
public function destroy($id)
{
    try {
        $nhanVien = NhanVien::findOrFail($id);
        
        // Xóa file CV nếu có
        if ($nhanVien->cv_path) {
            Storage::disk('public')->delete($nhanVien->cv_path);
        }
        
        // Xóa ảnh đại diện nếu có
        if ($nhanVien->anh_dai_dien) {
            Storage::disk('public')->delete($nhanVien->anh_dai_dien);
        }
        
        $nhanVien->delete();

        return response()->json([
            'success' => true,
            'message' => 'Xóa nhân viên thành công!'
        ]);
    } catch (\Exception $e) {
        \Log::error('Lỗi khi xóa nhân viên: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra khi xóa nhân viên: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $nhanVien = NhanVien::findOrFail($id);

        $validated = $request->validate([
            'ho_ten' => 'required|string|max:255',
            'email' => 'required|email|unique:nhan_viens,email,' . $id,
            'sdt' => 'required|string|max:15',
            'cccd' => 'required|string|max:20|unique:nhan_viens,cccd,' . $id,
            'ngay_sinh' => 'required|date',
            'gioi_tinh' => 'required|in:nam,nu,khac',
            'dia_chi' => 'required|string',
            'phong_ban_id' => 'required|exists:phong_bans,id',
            'chuc_vu_id' => [
                        'required',
                        'exists:chuc_vus,id',
                        new KiemTraViTri($request->phong_ban_id, $id)
                    ],
            'ngay_bat_dau' => 'required|date',
            'trang_thai' => 'required|in:dang_lam_viec,da_nghi_viec',
            'vi_tri_ung_tuyen' => 'nullable|string|max:255',
            'kinh_nghiem' => 'nullable|string',
            'cv_path' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'ghi_chu' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
        ]);

        // Xử lý upload file CV nếu có
        if ($request->hasFile('cv_path')) {
            // Xóa file CV cũ nếu tồn tại
            if ($nhanVien->cv_path) {
                Storage::disk('public')->delete($nhanVien->cv_path);
            }
            $cvPath = $request->file('cv_path')->store('cvs', 'public');
            $validated['cv_path'] = $cvPath;
        }


        $nhanVien->update($validated);

        return redirect()->route('admin.nhan-vien.index')
            ->with('success', 'Cập nhật nhân viên thành công!');
    }

    public function chuyenUngVien(Request $request)
    {
        $ids = $request->input('ids'); // danh sách ID ứng viên được chọn

        if (empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng chọn ít nhất một ứng viên.'
            ], 400);
        }

        $ungViens = UngVien::whereIn('id', $ids)->get();
        $dem = 0;

        foreach ($ungViens as $ungVien) {
            // Tạo nhân viên mới từ thông tin ứng viên
            NhanVien::create([
                'ma_nhan_vien' => NhanVien::taoMaNhanVien(),
                'ho_ten' => $ungVien->ho_ten,
                'email' => $ungVien->email,
                'sdt' => $ungVien->sdt,
                'cccd' => $ungVien->cccd,
                'ngay_sinh' => $ungVien->ngay_sinh,
                'gioi_tinh' => $ungVien->gioi_tinh,
                'dia_chi' => $ungVien->dia_chi,
                'vi_tri_ung_tuyen' => $ungVien->vi_tri_ung_tuyen,
                'phong_ban_id' => $ungVien->phong_ban_id ?? null,
                'chuc_vu_id' => $ungVien->chuc_vu_id ?? null,
                'ngay_bat_dau' => now(),
                'kinh_nghiem' => $ungVien->kinh_nghiem,
                'cv_path' => $ungVien->cv_path,
                'anh_dai_dien' => $ungVien->anh_dai_dien,
                'ghi_chu' => 'Chuyển từ ứng viên ID ' . $ungVien->id,
                'trang_thai' => 'dang_lam_viec',
            ]);

            // Cập nhật trạng thái ứng viên
            $ungVien->update(['trang_thai' => 'da_duoc_tuyen']);

            $dem++;
        }

        return response()->json([
            'success' => true,
            'message' => "Đã chuyển {$dem} ứng viên thành nhân viên thành công!"
        ]);
    }



//Export danh sách nhân viên ra Excel
    public function export()
    {
        try {
            $filters = [
                'trang_thai' => request('trang_thai'),
                'phong_ban_id' => request('phong_ban_id')
            ];

            $fileName = 'danh_sach_nhan_vien_' . date('Y-m-d_His') . '.xlsx';
            
            \Log::info('Starting export with filters:', $filters);
            
            // Return the download response directly
            return Excel::download(new NhanVienExport($filters), $fileName, \Maatwebsite\Excel\Excel::XLSX);
            
        } catch (\Exception $e) {
            \Log::error('Export error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xuất file: ' . $e->getMessage()
            ], 500);
        }
    }
}