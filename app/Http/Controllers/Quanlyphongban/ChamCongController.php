<?php

namespace App\Http\Controllers\Quanlyphongban;

use App\Http\Controllers\Controller;
use App\Exports\ChamCongExport;
use App\Imports\ChamCongImport;
use App\Models\ChamCong;
use App\Models\NhanVien;
use App\Models\PhongBan;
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

        // Xác định khoảng thời gian của tháng được chọn
        $startOfMonth = \Carbon\Carbon::createFromFormat('Y-m', $thang)->startOfMonth();
        $endOfMonth = (clone $startOfMonth)->endOfMonth();

        $query = NhanVien::where('phong_ban_id', auth()->user()->phong_ban_id)
            // Lấy nhân viên có HỢP ĐỒNG còn hiệu lực trong tháng được chọn (overlap)
            ->whereHas('hopDongs', function($q) use ($startOfMonth, $endOfMonth) {
                $q->whereDate('ngay_bat_dau', '<=', $endOfMonth)
                  ->where(function($q2) use ($startOfMonth) {
                      $q2->whereNull('ngay_ket_thuc')
                         ->orWhereDate('ngay_ket_thuc', '>=', $startOfMonth);
                  });
            })
            ->with(['chamCongs' => function($q) use ($thang) {
                $q->where('thang', $thang);
            }]);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('ma_nhan_vien', 'like', "%{$search}%")
                  ->orWhere('ho_ten', 'like', "%{$search}%");
            });
        }

        $nhanViens = $query->orderBy('ma_nhan_vien')->paginate(15);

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
            'nhan_vien.*.so_ngay_cong' => 'required|numeric|min:0|max:26',
            'nhan_vien.*.so_gio_tang_ca' => 'required|integer|min:0',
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
                        'trang_thai' => $isSubmitting ? 'cho_duyet' : 'nhap',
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
    // rieng cua edi
    public function update(Request $request, ChamCong $chamCong)
    {
        $validated = $request->validate([
            'so_ngay_cong' => 'required|numeric|min:0|max:26',
            'so_gio_tang_ca' => 'required|integer|min:0',
            'ghi_chu' => 'nullable|string|max:1000',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,xls,xlsx,doc,docx|max:5120',
        ]);

        try {
            \DB::beginTransaction();
            
            $chamCong->so_ngay_cong = $validated['so_ngay_cong'];
            $chamCong->so_gio_tang_ca = $validated['so_gio_tang_ca'];
            $chamCong->ghi_chu = $request->input('ghi_chu');
            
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

    public function downloadTemplate(Request $request)
    {
        $thang = $request->query('thang', now()->format('Y-m'));
        $user = Auth::user();
        $phongBan = PhongBan::find($user->phong_ban_id);

        $date = \Carbon\Carbon::createFromFormat('Y-m', $thang);
        $daysInMonth = $date->daysInMonth;
        $monthLabel = $date->format('m/Y');
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();

        $nhanViens = NhanVien::where('phong_ban_id', $user->phong_ban_id)
            ->whereHas('hopDongs', function($q) use ($startOfMonth, $endOfMonth) {
                $q->whereDate('ngay_bat_dau', '<=', $endOfMonth)
                  ->where(function($q2) use ($startOfMonth) {
                      $q2->whereNull('ngay_ket_thuc')
                         ->orWhereDate('ngay_ket_thuc', '>=', $startOfMonth);
                  });
            })
            ->orderBy('ma_nhan_vien')
            ->get(['ma_nhan_vien', 'ho_ten']);

        $export = new class($phongBan, $monthLabel, $daysInMonth, $date, $nhanViens)
            implements 
                \Maatwebsite\Excel\Concerns\WithEvents,
                \Maatwebsite\Excel\Concerns\WithStyles,
                \Maatwebsite\Excel\Concerns\FromArray
        {
            private $pb, $monthLabel, $days, $date, $nv;

            public function __construct($pb, $monthLabel, $days, $date, $nv)
            {
                $this->pb = $pb;
                $this->monthLabel = $monthLabel;
                $this->days = $days;
                $this->date = $date;
                $this->nv = $nv;
            }

            public function array(): array
            {
                $rows = [];

                // Row 1: Phòng ban
                $rows[] = ["Phòng ban: " . ($this->pb?->ten_phong ?? "")];

                // Row 2: Chấm công tháng ...
                $rows[] = ["Chấm công tháng " . $this->monthLabel];

                // Row 3 + Row 4: header 2 tầng
                $headerTop = ["STT", "Mã NV", "Họ tên"];
                $headerBottom = ["", "", ""]; // trống dưới 3 cột đầu

                for ($d = 1; $d <= $this->days; $d++) {
                    $day = \Carbon\Carbon::create($this->date->year, $this->date->month, $d);
                    $iso = $day->isoWeekday(); // 1..7
                    $thu = $iso === 7 ? 'CN' : 'T' . ($iso + 1);
                    $label = $thu . " " . str_pad($d, 2, '0', STR_PAD_LEFT) . "/" . $this->date->format('m');

                    // Hàng trên: merge 2 cột cho mỗi ngày
                    $headerTop[] = $label;
                    $headerTop[] = "";

                    // Hàng dưới: Đi làm | Tăng ca
                    $headerBottom[] = "Đi làm";
                    $headerBottom[] = "Tăng ca";
                }

                // Tổng kết (2 cột)
                $headerTop[] = "Tổng kết";
                $headerTop[] = "";
                $headerBottom[] = "Tổng ngày công";
                $headerBottom[] = "Tổng giờ tăng ca";

                $rows[] = $headerTop;
                $rows[] = $headerBottom;

                // Data rows bắt đầu từ row 5
                $stt = 1;
                foreach ($this->nv as $nv) {
                    $row = [$stt++, $nv->ma_nhan_vien, $nv->ho_ten];

                    for ($i = 1; $i <= $this->days; $i++) {
                        $row[] = ""; // Đi làm
                        $row[] = ""; // Tăng ca
                    }

                    // Tổng kết
                    $row[] = "";
                    $row[] = "";

                    $rows[] = $row;
                }

                return $rows;
            }

            public function registerEvents(): array
            {
                return [
                    \Maatwebsite\Excel\Events\AfterSheet::class => function (\Maatwebsite\Excel\Events\AfterSheet $event) {
                        $sheet = $event->sheet->getDelegate();

                        // Lấy cột cuối cùng theo dữ liệu thực tế
                        $highestCol = $sheet->getHighestColumn();
                        $colLetter = fn($n) => \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($n);

                        // Merge hàng 1 + 2 toàn chiều ngang
                        $sheet->mergeCells("A1:{$highestCol}1");
                        $sheet->mergeCells("A2:{$highestCol}2");

                        // Merge 3 cột đầu (2 hàng)
                        $sheet->mergeCells("A3:A4");
                        $sheet->mergeCells("B3:B4");
                        $sheet->mergeCells("C3:C4");

                        // Merge header ngày (mỗi ngày 2 cột ở hàng 3)
                        $start = 4; // D
                        for ($i = 1; $i <= $this->days; $i++) {
                            $c1 = $colLetter($start);
                            $c2 = $colLetter($start + 1);
                            $sheet->mergeCells("{$c1}3:{$c2}3");
                            $start += 2;
                        }

                        // Merge "Tổng kết" (2 cột ở hàng 3)
                        $c1 = $colLetter($start);
                        $c2 = $colLetter($start + 1);
                        $sheet->mergeCells("{$c1}3:{$c2}3");

                        // --------- Style cơ bản ----------
                        // Row 1: đậm + căn trái
                        $sheet->getStyle("A1")->getFont()->setBold(true)->setSize(13);
                        $sheet->getStyle("A1")->getAlignment()->setHorizontal('left');

                        // Row 2: đậm + đỏ + căn trái (KHÔNG căn giữa)
                        $sheet->getStyle("A2")->getFont()->setBold(true)->setSize(13)->getColor()->setARGB('FFFF0000');
                        $sheet->getStyle("A2")->getAlignment()->setHorizontal('left');

                        // Header rows (3-4): đậm
                        $sheet->getStyle("A3:{$highestCol}4")->getFont()->setBold(true);

                        // Viền: từ A3 đến dòng dữ liệu cuối cùng
                        $lastDataRow = 4 + count($this->nv);
                        $sheet->getStyle("A3:{$highestCol}{$lastDataRow}")
                            ->getBorders()->getAllBorders()
                            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                        // Freeze pane tại D5
                        $sheet->freezePane("D5");

                        // --------- Tô màu 2 cột: Đi làm (xanh) | Tăng ca (vàng) ----------
                        $firstDataRow = 5;
                        $firstWorkColIdx = 4; // D = Đi làm ngày 1
                        $firstOTColIdx   = 5; // E = Tăng ca ngày 1
                        $workFill = 'FFDFFFD6'; // xanh nhạt (ARGB)
                        $otFill   = 'FFFFFFCC'; // vàng nhạt (ARGB)

                        $startIdx = 4; // D
                        for ($i = 0; $i < $this->days; $i++) {
                            $workColL = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($startIdx + ($i * 2));
                            $otColL   = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($startIdx + ($i * 2) + 1);

                            // Tô màu header row 4
                            $sheet->getStyle("{$workColL}4")->getFill()->setFillType(
                                \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID
                            )->getStartColor()->setARGB($workFill);

                            $sheet->getStyle("{$otColL}4")->getFill()->setFillType(
                                \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID
                            )->getStartColor()->setARGB($otFill);

                            // Tô màu vùng dữ liệu theo cột
                            if ($lastDataRow >= $firstDataRow) {
                                $sheet->getStyle("{$workColL}{$firstDataRow}:{$workColL}{$lastDataRow}")
                                    ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                                    ->getStartColor()->setARGB($workFill);

                                $sheet->getStyle("{$otColL}{$firstDataRow}:{$otColL}{$lastDataRow}")
                                    ->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                                    ->getStartColor()->setARGB($otFill);
                            }
                        }

                        // --------- Công thức Tổng kết cho từng dòng dữ liệu ----------
                        $sumDaysColIdx = 4 + 2 * $this->days; // cột "Tổng ngày công"
                        $sumOTColIdx   = $sumDaysColIdx + 1;  // cột "Tổng giờ tăng ca"

                        for ($r = $firstDataRow; $r <= $lastDataRow; $r++) {
                            $workCells = [];
                            $otCells   = [];
                            for ($i = 0; $i < $this->days; $i++) {
                                $workCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($firstWorkColIdx + ($i * 2));
                                $otCol   = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($firstOTColIdx + ($i * 2));
                                $workCells[] = "{$workCol}{$r}";
                                $otCells[]   = "{$otCol}{$r}";
                            }

                            // Tổng ngày công = SUM các ô Đi làm (1=1 ngày, 0.5=nửa ngày)
                            $sumDaysFormula = '=SUM(' . implode(',', $workCells) . ')';

                            // Tổng giờ tăng ca = SUM các ô tăng ca
                            $sumOTFormula   = '=SUM(' . implode(',', $otCells) . ')';

                            $sumDaysCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($sumDaysColIdx);
                            $sumOTCol   = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($sumOTColIdx);

                            $sheet->setCellValueExplicit("{$sumDaysCol}{$r}", $sumDaysFormula, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_FORMULA);
                            $sheet->setCellValueExplicit("{$sumOTCol}{$r}",   $sumOTFormula,   \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_FORMULA);
                        }

                        // --------- Ghi chú ở CUỐI TRANG ----------
                        $noteRow = $lastDataRow + 2;
                        $sheet->mergeCells("A{$noteRow}:{$highestCol}{$noteRow}");
                        $note = "Ghi chú: Đi làm nhập 1 cho cả ngày, 0,5 cho nửa ngày, 0 hoặc trống = 0 ngày. Tăng ca nhập số giờ.";
                        $sheet->setCellValue("A{$noteRow}", $note);
                        $sheet->getStyle("A{$noteRow}")->getAlignment()->setHorizontal('left')->setWrapText(true);
                        $sheet->getStyle("A{$noteRow}")->getFont()->setItalic(true);
                    }
                ];
            }

            public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet)
            {
                return [];
            }
        };

        return Excel::download($export, "Mau_cham_cong_{$date->format('m_Y')}.xlsx");
    }

    // Import Excel chấm công (đọc từ 2 cột Tổng kết)
    public function importExcel(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:xls,xlsx|max:10240',
            'thang' => 'required|date_format:Y-m',
        ]);

        try {
            $user = Auth::user();
            $file = $validated['file'];
            $thang = $validated['thang'];

            // Lưu file để lưu vết đường dẫn vào bản ghi (nếu cần)
            $storedPath = $request->file('file')->store('cham_cong/imports/' . str_replace('-', '/', $thang), 'public');

            // Thực hiện import: chỉ lấy Tổng ngày công & Tổng giờ tăng ca
            Excel::import(new ChamCongImport($thang, $user->phong_ban_id, $storedPath), $request->file('file'));

            return redirect()
                ->route('quanlyphongban.chamcong.index', ['thang' => $thang])
                ->with('success', 'Import chấm công thành công!');
        } catch (\Throwable $e) {
            \Log::error('Import Excel chấm công lỗi: ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Có lỗi khi import: ' . $e->getMessage());
        }
    }

    // Alias để tương thích route cũ nếu có
    public function import(Request $request)
    {
        return $this->importExcel($request);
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
                ->where('trang_thai', 'nhap')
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
            'files' => 'required|array|max:3',
            'files.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx|max:5120',
            'thang' => 'required|date_format:Y-m',
        ]);

        try {
            $user = Auth::user();
            $thang = $request->thang;

            $storedPaths = [];
            foreach ($request->file('files') as $f) {
                $storedPaths[] = $f->store('cham_cong/chung/' . str_replace('-', '/', $thang), 'public');
            }
            $joinedPaths = implode('|', $storedPaths);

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
                        'file_path' => $joinedPaths,
                        'file_type' => null,
                        'trang_thai' => 'nhap',
                        'nguoi_gui_id' => $user->id
                    ]
                );

                if ($result->wasRecentlyCreated || $result->wasChanged()) {
                    $updatedCount++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Đã cập nhật tối đa 3 file chứng minh chung cho {$updatedCount} nhân viên",
                'file_paths' => $storedPaths
            ]);

        } catch (\Exception $e) {
            Log::error('Lỗi khi tải lên file chung: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    // Gửi duyệt một bản ghi
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:cham_congs,id',
        ]);

        $chamCong = ChamCong::findOrFail($validated['id']);

        if ($chamCong->phong_ban_id !== auth()->user()->phong_ban_id) {
            return response()->json(['success' => false, 'message' => 'Không có quyền với bản ghi này'], 403);
        }

        if (!in_array($chamCong->trang_thai, ['nhap', 'bi_tu_choi'])) {
            return response()->json(['success' => false, 'message' => 'Chỉ gửi duyệt khi đang ở Nháp hoặc Bị từ chối'], 422);
        }

        $chamCong->update([
            'trang_thai' => 'cho_duyet',
            'thoi_gian_gui' => now(),
            'nguoi_gui_id' => auth()->id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Đã gửi duyệt thành công']);
    }

    // Thu hồi về nháp khi đang chờ duyệt
    public function recall(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:cham_congs,id',
        ]);

        $chamCong = ChamCong::findOrFail($validated['id']);
        if ($chamCong->phong_ban_id !== auth()->user()->phong_ban_id) {
            return response()->json(['success' => false, 'message' => 'Không có quyền với bản ghi này'], 403);
        }
        if ($chamCong->trang_thai !== 'cho_duyet') {
            return response()->json(['success' => false, 'message' => 'Chỉ thu hồi khi đang chờ duyệt'], 422);
        }
        $chamCong->update([
            'trang_thai' => 'nhap',
        ]);
        return response()->json(['success' => true, 'message' => 'Đã thu hồi về Nháp']);
    }

    // Gửi lại duyệt khi bị từ chối
    public function resubmit(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:cham_congs,id',
        ]);

        $chamCong = ChamCong::findOrFail($validated['id']);
        if ($chamCong->phong_ban_id !== auth()->user()->phong_ban_id) {
            return response()->json(['success' => false, 'message' => 'Không có quyền với bản ghi này'], 403);
        }
        if ($chamCong->trang_thai !== 'bi_tu_choi') {
            return response()->json(['success' => false, 'message' => 'Chỉ gửi lại khi đang Bị từ chối'], 422);
        }
        $chamCong->update([
            'trang_thai' => 'cho_duyet',
            'thoi_gian_gui' => now(),
            'nguoi_gui_id' => auth()->id(),
        ]);
        return response()->json(['success' => true, 'message' => 'Đã gửi lại duyệt thành công']);
    }
}