<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HopDong;
use App\Exports\HopDongExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\NhanVien;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class HopDongController extends Controller
{
    public function index(Request $request)
    {
        $query = HopDong::with('nhanVien')
            ->latest();

        // Lọc theo từ khóa tìm kiếm
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('so_hop_dong', 'like', "%{$search}%")
                ->orWhereHas('nhanVien', function($q) use ($search) {
                    $q->where('ho_ten', 'like', "%{$search}%");
                });
            });
        }

        // Lọc theo loại hợp đồng
        if ($request->has('loai_hop_dong') && !empty($request->loai_hop_dong)) {
            $query->where('loai_hop_dong', $request->loai_hop_dong);
        }

        // Lọc theo trạng thái
        if ($request->has('trang_thai') && !empty($request->trang_thai)) {
            $query->where('trang_thai', $request->trang_thai);
        }

        // Thống kê
        $stats = [
            'total' => HopDong::count(),
            'active' => HopDong::where('trang_thai', 'dang_hieu_luc')->count(),
            'expiring' => HopDong::where('trang_thai', 'sap_het_han')->count(),
            'expired' => HopDong::where('trang_thai', 'het_han')->count(),
        ];

        $hopDongs = $query->paginate(10)->withQueryString();

        return view('admin.hop-dong.index', compact('hopDongs', 'stats'));
    }

    public function create()
    {
        // Lấy danh sách nhân viên chưa có hợp đồng hiện tại
        $nhanViens = NhanVien::whereDoesntHave('hopDongs', function($query) {
            $query->where('ngay_ket_thuc', '>=', now())
                ->orWhereNull('ngay_ket_thuc');
        })->get();

        return view('admin.hop-dong.create', compact('nhanViens'));
    }

    // Thêm phương thức tạo số hợp đồng  
    protected function generateSoHopDong($maNhanVien)
    {
        $count = HopDong::where('nhan_vien_id', $maNhanVien)->count() + 1;
        
        return 'HD-' . $maNhanVien;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nhan_vien_id' => 'required|exists:nhan_viens,id',
            'loai_hop_dong' => 'required|in:' . implode(',', array_keys(HopDong::$loaiHopDongText)),
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'nullable|date|after:ngay_bat_dau',
            'muc_luong' => 'nullable|numeric|min:0',
            'mo_ta' => 'nullable|string',
            'ghi_chu' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {
            // Lấy thông tin nhân viên
            $nhanVien = NhanVien::findOrFail($validated['nhan_vien_id']);
            
            // Tạo số hợp đồng mới với mã nhân viên
            $soHopDong = $this->generateSoHopDong($nhanVien->ma_nhan_vien);
            
            // Kiểm tra trùng lặp (đảm bảo an toàn)
            if (HopDong::where('so_hop_dong', $soHopDong)->exists()) {
                throw new \Exception('Số hợp đồng đã tồn tại, vui lòng thử lại');
            }

            // Thêm số hợp đồng vào dữ liệu đã validate
            $validated['so_hop_dong'] = $soHopDong;

            $hopDong = HopDong::create($validated);

            DB::commit();

            return redirect()
                ->route('admin.hop-dong.index')
                ->with('success', 'Thêm hợp đồng thành công!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi tạo hợp đồng: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $hopDong = HopDong::with('nhanVien')->findOrFail($id);
        return view('admin.hop-dong.show', compact('hopDong'));
    }

    public function edit(HopDong $hopDong)
    {
        $nhanViens = NhanVien::all();
        return view('admin.hop-dong.edit', compact('hopDong', 'nhanViens'));
    }

    public function update(Request $request, HopDong $hopDong)
    {
        $validated = $request->validate([
            'nhan_vien_id' => 'required|exists:nhan_viens,id',
            'loai_hop_dong' => 'required|in:' . implode(',', array_keys(HopDong::$loaiHopDongText)),
            'ngay_bat_dau' => 'required|date',
            'ngay_ket_thuc' => 'nullable|date|after:ngay_bat_dau',
            'muc_luong' => 'nullable|numeric|min:0',
            'mo_ta' => 'nullable|string',
            'ghi_chu' => 'nullable|string'
        ]);

        $hopDong->update($validated);

        return redirect()
            ->route('admin.hop-dong.index')
            ->with('success', 'Cập nhật hợp đồng thành công!');
    }

    public function destroy(HopDong $hopDong)
    {
        try {
            $hopDong->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function export(Request $request)
{
    $query = HopDong::with('nhanVien')
        ->latest();

    // Apply the same filters as the index method
    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('so_hop_dong', 'like', "%{$search}%")
              ->orWhereHas('nhanVien', function($q) use ($search) {
                  $q->where('ho_ten', 'like', "%{$search}%");
              });
        });
    }

    if ($request->has('loai_hop_dong') && !empty($request->loai_hop_dong)) {
        $query->where('loai_hop_dong', $request->loai_hop_dong);
    }

    if ($request->has('trang_thai') && !empty($request->trang_thai)) {
        $query->where('trang_thai', $request->trang_thai);
    }

    $hopDongs = $query->get();

    return Excel::download(new HopDongExport($hopDongs), 'hop-dong-' . now()->format('Y-m-d') . '.xlsx');
}
}