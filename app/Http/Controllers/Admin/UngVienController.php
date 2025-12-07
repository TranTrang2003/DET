<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UngVien;
use App\Models\NhanVien;
use App\Models\PhongBan;
use App\Models\ChucVu;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Mail\HenPhongVanMail;
use App\Mail\TrungTuyenMail;
use Illuminate\Support\Facades\Mail;
use App\Events\NewApplicant;
use Yajra\DataTables\Facades\DataTables;

class UngVienController extends Controller
{
    /**
     * Hiển thị danh sách ứng viên
     */
    public function index()
    {

 // Thống kê theo trạng thái
    $tongUngVien = UngVien::count();
    $ungVienDangXuLy = UngVien::where('trang_thai', 'dang_xu_ly')->count();
    $ungVienHenPhongVan = UngVien::where('trang_thai', 'hen_phong_van')->count();
    $ungVienDaPhongVan = UngVien::where('trang_thai', 'da_phong_van')->count();
    $ungVienTrungTuyen = UngVien::where('trang_thai', 'trung_tuyen')->count();
    $ungVienLoai = UngVien::where('trang_thai', 'loai')->count();
    $ungVienDaChuyen = UngVien::where('trang_thai', 'da_chuyen_thanh_nhan_vien')->count();



        // Lấy số lần ứng tuyển của từng ứng viên dựa trên CCCD
        $soLanUngTuyen = UngVien::select('cccd', DB::raw('count(*) as total'))
            ->groupBy('cccd')
            ->pluck('total', 'cccd');

        // Lọc & phân trang danh sách
        $ungViens = UngVien::query()
            ->when(request('search'), function ($query) {
                $search = request('search');
                $query->where('ho_ten', 'like', "%{$search}%")
                    ->orWhere('cccd', 'like', "%{$search}%");
            })
            ->when(request('trang_thai'), function ($query) {
                $query->where('trang_thai', request('trang_thai'));
            })
             ->orderBy('id', 'asc')  // Sắp xếp theo ID tăng dần (cũ nhất lên đầu)
            ->paginate(15)
            ->withQueryString();

        return view('admin.ung-vien.index', compact(
            'ungViens',
            'soLanUngTuyen',
            'tongUngVien',
            'ungVienDangXuLy',
            'ungVienHenPhongVan',
            'ungVienDaPhongVan',
            'ungVienTrungTuyen',
            'ungVienLoai',
            'ungVienDaChuyen'
        ));
    }

    /**
     * Dữ liệu cho DataTable (AJAX)
     */
    public function getData(Request $request)
    {
        $query = UngVien::query();

        if ($request->filled('trang_thai')) {
            $query->where('trang_thai', $request->trang_thai);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('trang_thai', function ($ungVien) {
                $labels = [
                    'dang_xu_ly' => '<span class="badge bg-secondary">Đang xử lý</span>',
                    'hen_phong_van' => '<span class="badge bg-primary">Hẹn phỏng vấn</span>',
                    'da_phong_van' => '<span class="badge bg-info">Đã phỏng vấn</span>',
                    'trung_tuyen' => '<span class="badge bg-success">Trúng tuyển</span>',
                    'da_chuyen_nhan_vien' => '<span class="badge bg-dark">Đã chuyển nhân viên</span>',
                    'loai' => '<span class="badge bg-danger">Loại</span>',
                ];
                return $labels[$ungVien->trang_thai] ?? '<span class="badge bg-secondary">Không xác định</span>';
            })
            ->addColumn('cv', function ($ungVien) {
                if ($ungVien->cv_path) {
                    return '<a href="' . asset('storage/' . $ungVien->cv_path) . '" target="_blank" 
                            class="btn btn-sm btn-outline-primary" title="Tải CV">
                            <i class="fas fa-file-download"></i> Tải CV
                        </a>';
                }
                return '<span class="text-muted">Chưa có CV</span>';
            })
            ->addColumn('action', function ($ungVien) {
                $editUrl = route('admin.ung-vien.edit', $ungVien->id);
                $deleteUrl = route('admin.ung-vien.destroy', $ungVien->id);

                return '
                    <div class="btn-group">
                        <a href="' . $editUrl . '" class="btn btn-sm btn-warning" title="Chỉnh sửa">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button data-url="' . $deleteUrl . '" 
                                class="btn btn-sm btn-danger btn-delete" 
                                title="Xóa"
                                data-name="' . htmlspecialchars($ungVien->ho_ten) . '">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['trang_thai', 'cv', 'action'])
            ->make(true);
    }

    /**
     * Form thêm ứng viên
     */
    public function create()
    {
        return view('admin.ung-vien.create');
    }

    /**
     * Lưu ứng viên mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ho_ten'            => 'required|string|max:255',
            'cccd'              => 'required|string|max:18',
            'ngay_sinh'         => 'required|date',
            'gioi_tinh'         => 'required|string',
            'dia_chi'           => 'required|string|max:255',
            'sdt'               => 'required|string|max:20',
            'email'             => 'nullable|email|max:255',
            'vi_tri_ung_tuyen'  => 'required|string|max:255',
            'kinh_nghiem'       => 'nullable|string',
            'ngay_phong_van'    => 'nullable|date',
            'phong_ban_id'      => 'nullable|exists:phong_bans,id',
            'trang_thai' => 'nullable|in:dang_xu_ly,hen_phong_van,da_phong_van,trung_tuyen,da_chuyen_nhan_vien,loai',
            'ghi_chu'           => 'nullable|string',
            'cv'                => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);
        
        // Gửi thông báo
         event(new NewApplicant($ungVien));
       
        // Upload CV nếu có
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $filename = 'cv_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('cv', $filename, 'public');
            $validated['cv_path'] = $path;
        }

        UngVien::create($validated);

        return redirect()->route('admin.ung-vien.index')->with('success', 'Thêm ứng viên thành công!');
    }

    /**
     * Form sửa ứng viên
     */
    public function edit($id)
    {
        $ungVien = UngVien::findOrFail($id);
        $phongBans = PhongBan::all();

        return view('admin.ung-vien.edit', compact('ungVien', 'phongBans'));
    }

    /**
     * Cập nhật ứng viên
     */
    public function update(Request $request, $id)
    {
        $ungVien = UngVien::findOrFail($id);

        $validated = $request->validate([
            'ho_ten'            => 'required|string|max:255',
            'cccd'              => 'required|string|max:18',
            'ngay_sinh'         => 'required|date',
            'gioi_tinh'         => 'required|string',
            'dia_chi'           => 'required|string|max:255',
            'sdt'               => 'required|string|max:20',
            'email'             => 'nullable|email|max:255',
            'vi_tri_ung_tuyen'  => 'required|string|max:255',
            'ghi_chu'           => 'nullable|string',
            'kinh_nghiem'        => 'nullable|string',
            'ngay_phong_van'    => 'nullable|date',
            'phong_ban_id'      => 'nullable|exists:phong_bans,id',
            'cv'                => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'trang_thai' => 'nullable|in:dang_xu_ly,hen_phong_van,da_phong_van,trung_tuyen,da_chuyen_nhan_vien,loai',
        ]);

        $data = $validated;

        // 🔄 Xử lý logic theo trạng thái
        switch ($data['trang_thai']) {
        case 'hen_phong_van':
            if (empty($data['ngay_phong_van'])) {
                return back()->withErrors(['ngay_phong_van' => 'Vui lòng chọn ngày phỏng vấn.'])->withInput();
            }
            $this->guiMailHenPhongVan($ungVien, $data);
            break;

        case 'da_phong_van':
            if (empty($data['phong_ban_id'])) {
                return back()->withErrors(['phong_ban_id' => 'Vui lòng chọn phòng ban.'])->withInput();
            }
            break;

        case 'trung_tuyen':
            $this->guiMailTrungTuyen($ungVien, $data);
            break;
            }

    // Upload CV mới nếu có
    if ($request->hasFile('cv')) {
        if ($ungVien->cv_path && Storage::disk('public')->exists($ungVien->cv_path)) {
            Storage::disk('public')->delete($ungVien->cv_path);
        }

        $file = $request->file('cv');
        $filename = 'cv_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('cv', $filename, 'public');
        $data['cv_path'] = $path;
    }

    $ungVien->update($data);

    return redirect()->route('admin.ung-vien.index')->with('success', 'Cập nhật ứng viên thành công!');
}
    public function destroy($id)
{
    try {
        $ungVien = UngVien::findOrFail($id);
        
        // Xóa file CV nếu có
        if ($ungVien->cv_path) {
            Storage::disk('public')->delete($ungVien->cv_path);
        }
        
        $ungVien->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Xóa ứng viên thành công!'
            ]);
        }

        return redirect()->route('admin.ung-vien.index')
            ->with('success', 'Xóa ứng viên thành công!');
            
    } catch (\Exception $e) {
        \Log::error('Lỗi khi xóa ứng viên: ' . $e->getMessage());
        
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }

        return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
    }
}

   protected function guiMailHenPhongVan($ungVien, $data)
{
    try {
        if (!empty($ungVien->email)) {
            Mail::to($ungVien->email)->send(new HenPhongVanMail($ungVien, $data));
            \Log::info('Đã gửi mail hẹn phỏng vấn đến: ' . $ungVien->email);
            return true;
        }
        return false;
    } catch (\Exception $e) {
        \Log::error('Lỗi gửi mail hẹn phỏng vấn: ' . $e->getMessage());
        return false;
    }
}

protected function guiMailTrungTuyen($ungVien, $data)
{
    try {
        if (!empty($ungVien->email)) {
            Mail::to($ungVien->email)->send(new TrungTuyenMail($ungVien, $data));
            \Log::info('Đã gửi mail trúng tuyển đến: ' . $ungVien->email);
            return true;
        }
        return false;
    } catch (\Exception $e) {
        \Log::error('Lỗi gửi mail trúng tuyển: ' . $e->getMessage());
        return false;
    }
}

// Chuyển ứng viên trúng tuyển thành nhân viên
public function chuyenThanhNhanVien(Request $request)
{
    $ids = $request->input('ids');

    if (empty($ids)) {
        return response()->json([
            'success' => false,
            'message' => 'Vui lòng chọn ít nhất một ứng viên.'
        ], 400);
    }

    $ungViens = UngVien::whereIn('id', $ids)->get();
    $dem = 0;
    $boQua = [];

    foreach ($ungViens as $ungVien) {

        // 🔹 Chỉ cho phép chuyển ứng viên có trạng thái "trúng tuyển"
        if ($ungVien->trang_thai !== 'trung_tuyen') {
            $boQua[] = "{$ungVien->ho_ten} (Không ở trạng thái trúng tuyển)";
            continue;
        }

        // 🔹 Xác định chức vụ tương ứng theo vị trí ứng tuyển
        $chucVuId = null;
        if (!empty($ungVien->vi_tri_ung_tuyen)) {
            $chucVu = \App\Models\ChucVu::where('ten_chuc_vu', 'like', '%' . $ungVien->vi_tri_ung_tuyen . '%')->first();
            if ($chucVu) {
                $chucVuId = $chucVu->id;
            }
        }

        // 🔹 Kiểm tra giới hạn trưởng & phó phòng
        if ($chucVuId) {
            $chucVu = \App\Models\ChucVu::find($chucVuId);
            if ($chucVu) {
                $ten = strtolower($chucVu->ten_chuc_vu);
                if (str_contains($ten, 'trưởng')) {
                    $daCoTruong = \App\Models\NhanVien::where('phong_ban_id', $ungVien->phong_ban_id)
                        ->whereHas('chucVu', function($q) {
                            $q->where('ten_chuc_vu', 'like', '%trưởng%');
                        })
                        ->exists();

                    if ($daCoTruong) {
                        $boQua[] = "{$ungVien->ho_ten} (Phòng đã có Trưởng phòng)";
                        continue;
                    }
                }

                if (str_contains($ten, 'phó')) {
                    $daCoPho = \App\Models\NhanVien::where('phong_ban_id', $ungVien->phong_ban_id)
                        ->whereHas('chucVu', function($q) {
                            $q->where('ten_chuc_vu', 'like', '%phó%');
                        })
                        ->exists();

                    if ($daCoPho) {
                        $boQua[] = "{$ungVien->ho_ten} (Phòng đã có Phó phòng)";
                        continue;
                    }
                }
            }
        }

        // 🔹 Tạo nhân viên mới
        NhanVien::create([
            'ma_nhan_vien' => NhanVien::taoMaNhanVien(),
            'ho_ten' => $ungVien->ho_ten,
            'email' => $ungVien->email,
            'sdt' => $ungVien->sdt,
            'cccd' => $ungVien->cccd,
            'ngay_sinh' => $ungVien->ngay_sinh,
            'gioi_tinh' => $ungVien->gioi_tinh,
            'dia_chi' => $ungVien->dia_chi,
            'phong_ban_id' => $ungVien->phong_ban_id,
            'chuc_vu_id' => $chucVuId,
            'ngay_bat_dau' => now(),
            'vi_tri_ung_tuyen' => $ungVien->vi_tri_ung_tuyen,
            'kinh_nghiem' => $ungVien->kinh_nghiem,
            'cv_path' => $ungVien->cv_path,
            'anh_dai_dien' => $ungVien->anh_dai_dien,
            'ghi_chu' => 'Chuyển từ ứng viên ID ' . $ungVien->id,
            'trang_thai' => 'dang_lam_viec',
        ]);

        // 🔹 Cập nhật trạng thái ứng viên sau khi chuyển
        $ungVien->update(['trang_thai' => 'da_chuyen_thanh_nhan_vien']);

        $dem++;
    }

    $message = "✅ Đã chuyển {$dem} ứng viên thành nhân viên.";
    if (!empty($boQua)) {
        $message .= " ⚠️ Một số ứng viên bị bỏ qua:\n- " . implode("\n- ", $boQua);
    }

    return response()->json([
        'success' => true,
        'message' => $message
    ]);
}
}


