<?php

namespace App\Http\Controllers\Quanlyphongban;

use App\Http\Controllers\Controller;
use App\Exports\ChamCongExport;
use App\Imports\ChamCongImport;
use App\Models\ChamCong;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelClass;

class ChamCongController extends Controller
{
    protected $excel;

    public function __construct(ExcelClass $excel)
    {
        $this->excel = $excel;
    }

    public function index(Request $request)
    {
        $thang = $request->input('thang', now()->format('Y-m'));
        $search = $request->input('search');

        $query = NhanVien::where('phong_ban_id', auth()->user()->phong_ban_id)
            ->where('trang_thai', 'dang_lam_viec')  // Chỉ lấy nhân viên đang làm việc
            ->with(['chamCongs' => function($q) use ($thang) {
                $q->where('thang', $thang);
            }]);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('ma_nhan_vien', 'like', "%{$search}%")
                  ->orWhere('ho_ten', 'like', "%{$search}%");
            });
        }

        $nhanViens = $query->paginate(15);

        // Count status
        $daChamCong = 0;
        $chuaChamCong = 0;

        foreach ($nhanViens as $nhanVien) {
            if ($nhanVien->chamCongs->isNotEmpty()) {
                $daChamCong++;
            } else {
                $chuaChamCong++;
            }
        }

        // Check if already submitted for approval
        $daGuiDuyet = ChamCong::whereIn('nhan_vien_id', $nhanViens->pluck('id'))
            ->where('thang', $thang)
            ->whereIn('trang_thai', ['cho_duyet', 'da_duyet', 'da_chot'])
            ->exists();

        return view('quanlyphongban.chamcong.index', compact(
            'nhanViens',
            'thang',
            'search',
            'daGuiDuyet',
            'daChamCong',
            'chuaChamCong'
        ));
    }

    public function create(Request $request)
    {
        $nhanVienId = $request->query('nhan_vien_id');
        $thang = $request->query('thang', now()->format('Y-m'));
        
        if (!$nhanVienId) {
            return redirect()->back()->with('error', 'Không tìm thấy thông tin nhân viên');
        }
        
        $nhanVien = NhanVien::findOrFail($nhanVienId);
        
        return view('quanlyphongban.chamcong.create', compact('nhanVien', 'thang'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'thang' => 'required|date_format:Y-m',
            'nhan_vien' => 'required|array',
            'nhan_vien.*.so_ngay_cong' => 'required|numeric|min:0|max:31',
            'nhan_vien.*.so_gio_tang_ca' => 'required|numeric|min:0',
        ]);

        try {
            \DB::beginTransaction();
            
            $thang = $validated['thang'];
            $user = auth()->user();
            $isSubmitting = $request->has('action') && $request->action === 'submit';
            
            foreach ($validated['nhan_vien'] as $nhanVienId => $data) {
                $chamCong = ChamCong::updateOrCreate(
                    [
                        'nhan_vien_id' => $nhanVienId,
                        'thang' => $thang
                    ],
                    [
                        'so_ngay_cong' => $data['so_ngay_cong'] ?? 0,
                        'so_gio_tang_ca' => $data['so_gio_tang_ca'] ?? 0,
                        'trang_thai' => $isSubmitting ? 'cho_duyet' : 'draft',
                        'phong_ban_id' => $user->phong_ban_id,
                        'nguoi_gui_id' => $user->id
                    ]
                );
            }
            
            \DB::commit();

            $message = $isSubmitting 
                ? 'Đã gửi chấm công thành công!' 
                : 'Đã lưu chấm công thành công!';

            return redirect()
                ->route('quanlyphongban.chamcong.index', ['thang' => $thang])
                ->with('success', $message);

        } catch (\Exception $e) {
            \DB::rollBack(); /// Hoàn tác các thay đổi nếu có lỗi
            \Log::error('Lỗi khi lưu chấm công: ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function edit(ChamCong $chamCong)
    {
        if ($chamCong->phong_ban_id !== auth()->user()->phong_ban_id) {
            abort(403, 'Bạn không có quyền chỉnh sửa bản ghi này');
        }
        
        if (in_array($chamCong->trang_thai, ['cho_duyet', 'da_duyet', 'da_chot'])) {
            return redirect()
                ->route('quanlyphongban.chamcong.index', ['thang' => $chamCong->thang])
                ->with('error', 'Không thể chỉnh sửa bản ghi đã gửi duyệt');
        }
        
        return view('quanlyphongban.chamcong.edit', compact('chamCong'));
    }

    public function update(Request $request, ChamCong $chamCong)
    {
        $validated = $request->validate([
            'so_ngay_cong' => 'required|numeric|min:0|max:31',
            'so_gio_tang_ca' => 'required|numeric|min:0',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        try {
            \DB::beginTransaction();
            
            $chamCong->so_ngay_cong = $validated['so_ngay_cong'];
            $chamCong->so_gio_tang_ca = $validated['so_gio_tang_ca'];
            
            if ($request->hasFile('file')) {
                // Delete old file if exists
                if ($chamCong->file_path) {
                    Storage::disk('public')->delete($chamCong->file_path);
                }
                
                $path = $request->file('file')->store('cham_cong_files', 'public');
                $chamCong->file_path = $path;
            }
            
            $chamCong->save();
            \DB::commit();
            
            return redirect()
                ->route('quanlyphongban.chamcong.index', ['thang' => $chamCong->thang])
                ->with('success', 'Cập nhật chấm công thành công!');
                
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Lỗi khi cập nhật chấm công: ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function show(ChamCong $chamCong)
    {
        if ($chamCong->phong_ban_id !== auth()->user()->phong_ban_id) {
            abort(403, 'Bạn không có quyền xem bản ghi này');
        }
        
        return view('quanlyphongban.chamcong.show', compact('chamCong'));
    }

    public function destroy(ChamCong $chamCong)
    {
        try {
            \DB::beginTransaction();
            
            if ($chamCong->file_path) {
                Storage::disk('public')->delete($chamCong->file_path);
            }
            
            $thang = $chamCong->thang;
            $chamCong->delete();
            
            \DB::commit();
            
            return redirect()
                ->route('quanlyphongban.chamcong.index', ['thang' => $thang])
                ->with('success', 'Xóa chấm công thành công!');
                
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Lỗi khi xóa chấm công: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'thang' => 'required|date_format:Y-m',
            'file_chung' => 'required|file|max:10240'
        ]);

        try {
            $thang = $request->input('thang');
            $phongBanId = auth()->user()->phong_ban_id;
            $file = $request->file('file_chung');
            
            $storagePath = 'cham_cong/chung/' . date('Y/m', strtotime($thang));
            $filePath = $file->store($storagePath, 'public');
            $fileType = $file->getClientOriginalExtension();
            
            $nhanViens = NhanVien::where('phong_ban_id', $phongBanId)
                ->where('trang_thai', 'dang_lam_viec')
                ->get();
                
            \DB::beginTransaction();
            
            $count = 0;
            foreach ($nhanViens as $nhanVien) {
                $chamCong = ChamCong::updateOrCreate(
                    [
                        'nhan_vien_id' => $nhanVien->id,
                        'thang' => $thang
                    ],
                    [
                        'file_path' => $filePath,
                        'file_type' => $fileType,
                        'phong_ban_id' => $phongBanId,
                        'nguoi_gui_id' => auth()->id(),
                        'trang_thai' => 'draft'
                    ]
                );
                
                if ($chamCong->wasRecentlyCreated || $chamCong->wasChanged()) {
                    $count++;
                }
            }
            
            \DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => "Đã cập nhật file chứng minh cho {$count} nhân viên",
                'file_path' => $filePath
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Lỗi khi tải lên file chứng minh: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }


    public function submitForApproval(Request $request)
    {
        $validated = $request->validate([
            'thang' => 'required|date_format:Y-m',
        ]);

        try {
            $thang = $validated['thang'];
            $phongBanId = auth()->user()->phong_ban_id;
            
            $updated = ChamCong::where('phong_ban_id', $phongBanId)
                ->where('thang', $thang)
                ->where('trang_thai', 'draft')
                ->update(['trang_thai' => 'cho_duyet']);
                
            return redirect()
                ->route('quanlyphongban.chamcong.index', ['thang' => $thang])
                ->with('success', "Đã gửi $updated bản ghi chấm công chờ duyệt");
                
        } catch (\Exception $e) {
            \Log::error('Lỗi khi gửi duyệt chấm công: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function uploadCommonFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,doc,docx|max:5120',
            'thang' => 'required|date_format:Y-m'
        ]);

        try {
            $user = Auth::user();
            $file = $request->file('file');
            $thang = $request->thang;
            
            $path = $file->store('cham_cong/chung/' . str_replace('-', '/', $thang), 'public');

            $nhanViens = NhanVien::where('phong_ban_id', $user->phong_ban_id)
                ->where('trang_thai', 'dang_lam_viec')
                ->get();

            $updatedCount = 0;
            
            foreach ($nhanViens as $nhanVien) {
                $result = ChamCong::updateOrCreate(
                    [
                        'nhan_vien_id' => $nhanVien->id,
                        'thang' => $thang
                    ],
                    [
                        'phong_ban_id' => $nhanVien->phong_ban_id,
                        'chuc_vu_id' => $nhanVien->chuc_vu_id,
                        'file_path' => $path,
                        'file_type' => $file->getClientOriginalExtension(),
                        'trang_thai' => 'draft',
                        'nguoi_gui_id' => $user->id
                    ]
                );
                
                if ($result->wasRecentlyCreated || $result->wasChanged()) {
                    $updatedCount++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Đã cập nhật file chứng minh chung cho {$updatedCount} nhân viên",
                'file_path' => $path
            ]);

        } catch (\Exception $e) {
            Log::error('Lỗi khi tải lên file chung: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
}