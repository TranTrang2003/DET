<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChamCong;
use App\Models\PhongBan;
use App\Models\HopDong;
use Illuminate\Support\Facades\DB;
use App\Notifications\ChamCongStatusChanged;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ChamCongExport;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;


class ChamCongController extends Controller
{
    public function index(Request $request)
    {
        // Tháng được chọn (giữ value cho input và dùng để lọc)
        $selectedMonth = $request->input('month', Carbon::now()->format('Y-m'));

        // Xây dựng câu truy vấn thống kê (lọc theo tháng nếu có)
        $statsQuery = ChamCong::query();
        if ($selectedMonth) {
            $statsQuery->where('thang', $selectedMonth);
        }

        // Lấy thống kê cho kết quả đã lọc
        $thongKe = [
            'tong_so'   => (clone $statsQuery)->count(),
            'cho_duyet' => (clone $statsQuery)->where('trang_thai', 'cho_duyet')->count(),
            'da_duyet'  => (clone $statsQuery)->where('trang_thai', 'da_duyet')->count(),
        ];

        // Lấy danh sách phòng ban cho bộ lọc
        $phongBans = PhongBan::all(['id', 'ten_phong as ten_phong_ban']);

        // Xây dựng câu truy vấn chính
        $query = ChamCong::with([
            'nhanVien' => function ($q) {
                $q->select('id', 'ma_nhan_vien', 'ho_ten', 'phong_ban_id');
            },
            'phongBan' => function ($q) {
                $q->select('id', 'ten_phong as ten_phong_ban');
            },
            'hopDong' => function ($q) {
                $q->select('id', 'nhan_vien_id', 'muc_luong');
            },
        ])->latest();

        // Áp dụng bộ lọc tháng (dùng tham số 'month' từ form)
        if ($selectedMonth) {
            $query->where('thang', $selectedMonth);
        }

        // Lọc theo phòng ban nếu có
        if ($request->phong_ban_id) {
            $query->where('phong_ban_id', $request->phong_ban_id);
        }

        // Lọc theo trạng thái nếu có
        if ($request->trang_thai) {
            $query->where('trang_thai', $request->trang_thai);
        }

        // Phân trang kết quả
        $chamCongs = $query->paginate(20)->withQueryString();

        return view('admin.cham-cong.index', compact(
            'chamCongs',
            'phongBans',
            'thongKe',
            'selectedMonth',
        ));
    }

    public function show(ChamCong $chamCong)
    {
        $chamCong->load([
            'nhanVien' => function($query) {
                $query->with(['hopDong', 'chucVu']);
            },
            'phongBan',
            'nguoiDuyet' => function($q) {
                $q->select('id', 'name');
            }
        ]);

        return view('admin.cham-cong.show', compact('chamCong'));
    }

    // Admin: duyệt một bản ghi (cho_duyet -> da_duyet)
    public function approve(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:cham_congs,id'
        ]);
        $chamCong = ChamCong::findOrFail($validated['id']);
        if ($chamCong->trang_thai !== 'cho_duyet') {
            return response()->json(['success' => false, 'message' => 'Chỉ duyệt được bản chờ duyệt'], 422);
        }
        $chamCong->update([
            'trang_thai' => 'da_duyet',
            'nguoi_duyet_id' => auth()->id(),
            'thoi_gian_duyet' => now(),
            'ly_do' => null,
        ]);
        return response()->json(['success' => true]);
    }

    // Admin: từ chối (cho_duyet -> bi_tu_choi)
    public function reject(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:cham_congs,id',
            'ly_do' => 'nullable|string'
        ]);
        $chamCong = ChamCong::findOrFail($validated['id']);
        if ($chamCong->trang_thai !== 'cho_duyet') {
            return response()->json(['success' => false, 'message' => 'Chỉ từ chối được bản chờ duyệt'], 422);
        }
        $chamCong->update([
            'trang_thai' => 'bi_tu_choi',
            'nguoi_duyet_id' => auth()->id(),
            'thoi_gian_duyet' => now(),
            'ly_do' => $validated['ly_do'] ?? null,
        ]);
        return response()->json(['success' => true]);
    }

    // Admin: mở khóa bản đã duyệt (da_duyet -> nhap)
    public function unlock(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:cham_congs,id',
            'ly_do' => 'nullable|string'
        ]);
        $chamCong = ChamCong::findOrFail($validated['id']);
        if ($chamCong->trang_thai !== 'da_duyet') {
            return response()->json(['success' => false, 'message' => 'Chỉ mở khóa được bản đã duyệt'], 422);
        }
        $chamCong->update([
            'trang_thai' => 'nhap',
            'ly_do' => $validated['ly_do'] ?? null,
        ]);
        return response()->json(['success' => true]);
    }


    public function duyetNhieu(Request $request)
{
    DB::beginTransaction();
    try {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:cham_congs,id',
        ]);

        $soLuongDuyetThanhCong = 0;
        $loi = [];

        foreach ($validated['ids'] as $id) {
            try {
                $chamCong = ChamCong::with(['nhanVien', 'hopDong'])->findOrFail($id);
                
                // Bỏ qua nếu đã duyệt rồi
                if ($chamCong->trang_thai === 'da_duyet') {
                    continue;
                }

                \Log::info("Xử lý chấm công #{$id} cho nhân viên #{$chamCong->nhan_vien_id}");


                // Cập nhật thông tin chấm công (không gán hop_dong_id)
                $chamCong->update([
                    'trang_thai' => 'da_duyet',
                    'nguoi_duyet_id' => auth()->id(),
                    'thoi_gian_duyet' => now(),
                ]);

                // Bỏ tính lương khi duyệt để không phụ thuộc hợp đồng
                $soLuongDuyetThanhCong++;
                \Log::info("Đã duyệt thành công chấm công #{$id} ");
            } catch (\Exception $e) {
                $errorMsg = "Lỗi khi xử lý chấm công #{$id}: " . $e->getMessage();
                \Log::error($errorMsg);
                \Log::error($e->getTraceAsString());
                $loi[] = $errorMsg;
                continue;
            }
        }

        DB::commit();

        return response()->json([
            'thanh_cong' => $soLuongDuyetThanhCong > 0,
            'thong_bao' => $soLuongDuyetThanhCong > 0 
                ? "Đã duyệt thành công {$soLuongDuyetThanhCong} bản chấm công" . (count($loi) ? ". Có " . count($loi) . " lỗi xảy ra." : "")
                : "Không có bản chấm công nào được duyệt" . (count($loi) ? ". Lỗi: " . implode("; ", $loi) : ""),
            'so_luong' => $soLuongDuyetThanhCong,
            'loi' => $loi
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        $errorMsg = 'Lỗi khi duyệt hàng loạt: ' . $e->getMessage();
        \Log::error($errorMsg);
        \Log::error($e->getTraceAsString());
        
        return response()->json([
            'thanh_cong' => false,
            'thong_bao' => 'Có lỗi xảy ra khi xử lý yêu cầu',
            'loi' => [$errorMsg]
        ], 500);
    }
}
    
}