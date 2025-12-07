<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\ChamCong;
use App\Models\NhanVien;
use App\Models\Luong;
use App\Models\HopDong;
use Maatwebsite\Excel\Facades\Excel;


class LuongController extends Controller
{
    public function index(Request $request)
    {
        // Lấy tháng hiện tại nếu không có tháng được chọn
        $selectedMonth = Carbon::parse($request->input('month', now()->format('Y-m')))->format('Y-m');
        $maNhanVien = $request->input('ma_nhan_vien');
        $birthdayOnly = $request->boolean('birthday_only');

        // Query chấm công theo tháng + filter
        $query = ChamCong::with(['nhanVien.phongBan'])
            ->where('thang', 'LIKE', $selectedMonth . '%')
            ->whereIn('trang_thai', ['da_duyet']);

        if (!empty($maNhanVien)) {
            $query->whereHas('nhanVien', function ($q) use ($maNhanVien) {
                $q->where('ma_nhan_vien', 'like', "%{$maNhanVien}%");
            });
        }

        if ($birthdayOnly) {
            $monthNum = Carbon::parse($selectedMonth . '-01')->format('m');
            $query->whereHas('nhanVien', function ($q) use ($monthNum) {
                $q->whereMonth('ngay_sinh', $monthNum);
            });
        }

        $chamCongs = $query
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('nhan_vien_id');

        $luongThang = [];

        foreach ($chamCongs as $nhanVienId => $dsChamCong) {
            $nhanVien = $dsChamCong->first()->nhanVien;
            if (!$nhanVien) continue;

            // Lương cơ bản theo hợp đồng còn hiệu lực trong tháng được chọn (overlap)
            $dateCalc = Carbon::parse($selectedMonth . '-01');
            $startOfMonth = $dateCalc->copy()->startOfMonth();
            $endOfMonth = $dateCalc->copy()->endOfMonth();
            $hopDongHienTai = HopDong::where('nhan_vien_id', $nhanVien->id)
                ->whereDate('ngay_bat_dau', '<=', $endOfMonth)
                ->where(function($q) use ($startOfMonth) {
                    $q->whereNull('ngay_ket_thuc')
                      ->orWhereDate('ngay_ket_thuc', '>=', $startOfMonth);
                })
                ->orderBy('ngay_bat_dau', 'desc')
                ->first();
            $luongCoBan = $hopDongHienTai->muc_luong ?? 0;
            $soNgayCong = $dsChamCong->sum('so_ngay_cong');
            
            // Tính tiền ngày công
            $tienNgayCong = $luongCoBan * ($soNgayCong / 26);

            // Thưởng sinh nhật
            $thuong = 0;
            if (date('m', strtotime($nhanVien->ngay_sinh)) == date('m', strtotime($selectedMonth))) {
                $thuong += 200000;
            }

            // Tăng ca (đồng bộ tên cột với show)
            $gioTangCa = $dsChamCong->sum('so_gio_tang_ca');
            $tienTangCa = $gioTangCa * (($luongCoBan / 26) / 8 * 1.5);

            // Khấu trừ: tổng các khoản đã nhập (lưu trong bảng luongs.tam_ung) cho tháng này
            $khauTru = Luong::where('nhan_vien_id', $nhanVien->id)
                ->where('thang', 'like', $selectedMonth . '%')
                ->sum('tam_ung');

            $thucLanh = $tienNgayCong + $thuong + $tienTangCa - $khauTru;

            $luongThang[] = [
                'nhan_vien' => $nhanVien,
                'ma_nv' => $nhanVien->ma_nhan_vien,
                'phong_ban' => $nhanVien->phongBan->ten_phong,
                'thang' => $selectedMonth,
                'thuong' => $thuong,
                'khau_tru' => $khauTru,
                'thuc_lanh' => $thucLanh,
                'luong_thuc_lanh_number' => $thucLanh,
            ];
        }

        $luongThang = collect($luongThang)->sortBy('nhan_vien.ho_ten')->values();

        // Tổng lương tất cả và theo phòng ban
        $tongTatCa = $luongThang->sum('luong_thuc_lanh_number');
        $tongTheoPhongBan = $luongThang->groupBy(function ($item) {
            return $item['phong_ban'] ?: 'Chưa xác định';
        })->map(function ($group) {
            return $group->sum('luong_thuc_lanh_number');
        })->sortDesc();

        return view('admin.luong.index', compact('luongThang', 'selectedMonth', 'tongTatCa', 'tongTheoPhongBan', 'maNhanVien', 'birthdayOnly'));
    }

    // API: Tìm nhân viên theo mã
    public function findNhanVienByCode(Request $request)
    {
        $raw = $request->query('code');
        $code = strtoupper(trim((string)$raw));
        if (!$code) {
            return response()->json(['success' => false, 'message' => 'Thiếu mã nhân viên'], 400);
        }

        $nv = NhanVien::where('ma_nhan_vien', $code)->first();
        if (!$nv) {
            $nv = NhanVien::where('ma_nhan_vien', 'like', "%{$code}%")->first();
        }

        if (!$nv) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy nhân viên'], 404);
        }
        $dob = $nv->ngay_sinh ? Carbon::parse($nv->ngay_sinh)->format('d-m-Y') : null;
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $nv->id,
                'ma_nhan_vien' => $nv->ma_nhan_vien,
                'ho_ten' => $nv->ho_ten,
                'ngay_sinh' => $dob,
                'phong_ban' => optional($nv->phongBan)->ten_phong,
            ]
        ]);
    }

    // Lưu khấu trừ
    public function storeKhauTru(Request $request)
    {
        $validated = $request->validate([
            'ma_nhan_vien' => 'required|string',
            'thang' => 'required|date_format:Y-m',
            'so_tien' => 'required|numeric|min:0',
            'ly_do' => 'nullable|string|max:255',
        ]);

        $nv = NhanVien::where('ma_nhan_vien', $validated['ma_nhan_vien'])->first();
        if (!$nv) {
            return back()->withErrors(['ma_nhan_vien' => 'Không tìm thấy nhân viên'])->withInput();
        }

        Luong::create([
            'nhan_vien_id'   => $nv->id,
            'cham_cong_id'   => null,
            'thang'          => $validated['thang'],
            'luong_co_ban'   => 0,
            'so_ngay_cong'   => 0,
            'tien_thuong'    => 0,
            'tien_tang_ca'   => 0,
            'tam_ung'        => $validated['so_tien'], // dùng làm Khấu trừ
            'thuc_linh'      => 0,
            'ngan_hang'      => '',
            'so_tai_khoan'   => '',
            'trang_thai'     => 'da_tinh',
            'ghi_chu'        => $validated['ly_do'] ?? null,
        ]);

        return redirect()->route('admin.luong.index', ['month' => $validated['thang']])
            ->with('success', 'Thêm ứng lương thành công');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $selectedMonth = Carbon::parse(request()->input('month', now()->format('Y-m')))->format('Y-m');

        // Lấy nhân viên + phòng ban
        $nv = NhanVien::with(['phongBan'])->findOrFail($id);

        // Lương cơ bản theo hợp đồng còn hiệu lực trong tháng được chọn (overlap)
        $dateCalc = Carbon::parse($selectedMonth . '-01');
        $startOfMonth = $dateCalc->copy()->startOfMonth();
        $endOfMonth = $dateCalc->copy()->endOfMonth();
        $hopDongHienTai = HopDong::where('nhan_vien_id', $nv->id)
            ->whereDate('ngay_bat_dau', '<=', $endOfMonth)
            ->where(function($q) use ($startOfMonth) {
                $q->whereNull('ngay_ket_thuc')
                  ->orWhereDate('ngay_ket_thuc', '>=', $startOfMonth);
            })
            ->orderBy('ngay_bat_dau', 'desc')
            ->first();
        $luongCoBan = $hopDongHienTai->muc_luong ?? 0;

        // Chấm công theo tháng
        $chamCongQuery = \App\Models\ChamCong::where('nhan_vien_id', $nv->id)
            ->where('thang', 'like', $selectedMonth.'%')
            ->whereIn('trang_thai', ['da_duyet', 'da_chot']);
        $soNgayCong = (clone $chamCongQuery)->sum('so_ngay_cong');
        $tienNgayCong = $soNgayCong * ($luongCoBan / 26);
        $gioTangCa = (clone $chamCongQuery)->sum('so_gio_tang_ca');
        $tienTangCa = $gioTangCa * (($luongCoBan / 26) / 8 * 1.5);

        // Thưởng sinh nhật nếu tháng sinh trùng tháng chọn
        $thuong = 0;
        $lyDoThuong = null;
        if ($nv->ngay_sinh && date('m', strtotime($nv->ngay_sinh)) == date('m', strtotime($selectedMonth))) {
            $thuong += 200000;
            $lyDoThuong = 'Thưởng sinh nhật';
        }

        // Khấu trừ (các khoản tạm ứng/khấu trừ đã nhập trong tháng)
        $khauTru = Luong::where('nhan_vien_id', $nv->id)
            ->where('thang', 'like', $selectedMonth.'%')
            ->sum('tam_ung');

        // Thực lãnh (tổng lương ngày công + thưởng + tăng ca - khấu trừ)
        $thucLanh = $tienNgayCong + $thuong + $tienTangCa - $khauTru;

        $detail = [
            'ma_nhan_vien' => $nv->ma_nhan_vien,
            'ho_ten' => $nv->ho_ten,
            'phong_ban' => optional($nv->phongBan)->ten_phong ?? 'Chưa xác định',
            'thang' => $selectedMonth,
            'ngay_sinh' => $nv->ngay_sinh,
            'luong_co_ban' => $luongCoBan,
            'thuong' => $thuong,
            'ly_do_thuong' => $lyDoThuong,
            'khau_tru' => $khauTru,
            'thuc_lanh' => $thucLanh,
            'so_ngay_cong' => $soNgayCong,
            'tien_ngay_cong' => $tienNgayCong,
            'so_gio_tang_ca' => $gioTangCa,
            'tien_tang_ca' => $tienTangCa,
        ];

        $nhanVien = $nv;
        return view('admin.luong.show', compact('detail', 'selectedMonth', 'nhanVien'));
    }

    // Xuất Excel: toàn bộ lương theo tháng
    public function exportAll(Request $request)
    {
        $selectedMonth = Carbon::parse($request->input('month', now()->format('Y-m')))->format('Y-m');

        // Lấy danh sách chấm công đã duyệt trong tháng (đồng bộ index)
        $chamCongs = \App\Models\ChamCong::with(['nhanVien.phongBan'])
            ->where('thang', 'LIKE', $selectedMonth . '%')
            ->whereIn('trang_thai', ['da_duyet', 'da_chot'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('nhan_vien_id');

        // Tính tổng và theo phòng ban như index
        $records = [];
        foreach ($chamCongs as $nhanVienId => $dsChamCong) {
            $nv = $dsChamCong->first()->nhanVien;
            if (!$nv) continue;

            // Hợp đồng overlap tháng
            $dateCalc = Carbon::parse($selectedMonth . '-01');
            $startOfMonth = $dateCalc->copy()->startOfMonth();
            $endOfMonth = $dateCalc->copy()->endOfMonth();
            $hopDongHienTai = HopDong::where('nhan_vien_id', $nv->id)
                ->whereDate('ngay_bat_dau', '<=', $endOfMonth)
                ->where(function($q) use ($startOfMonth) {
                    $q->whereNull('ngay_ket_thuc')
                      ->orWhereDate('ngay_ket_thuc', '>=', $startOfMonth);
                })
                ->orderBy('ngay_bat_dau', 'desc')
                ->first();
            $luongCoBan = $hopDongHienTai->muc_luong ?? 0;
            $soNgayCong = $dsChamCong->sum('so_ngay_cong');
            $gioTangCa  = $dsChamCong->sum('so_gio_tang_ca');

            $tienNgayCong = $luongCoBan * ($soNgayCong / 26);
            $tienTangCa = $gioTangCa * (($luongCoBan / 26) / 8 * 1.5);

            $thuong = 0;
            if ($nv->ngay_sinh && date('m', strtotime($nv->ngay_sinh)) == date('m', strtotime($selectedMonth))) {
                $thuong += 200000;
            }
            $khauTru = Luong::where('nhan_vien_id', $nv->id)
                ->where('thang', 'like', $selectedMonth . '%')
                ->sum('tam_ung');
            $thucLanh = $tienNgayCong + $thuong + $tienTangCa - $khauTru;

            $records[] = [
                'nv' => $nv,
                'phong_ban' => optional($nv->phongBan)->ten_phong ?: 'Chưa xác định',
                'thang' => $selectedMonth,
                'thuong' => $thuong,
                'ung' => $khauTru,
                'thuc_lanh' => $thucLanh,
            ];
        }

        $tongTatCa = collect($records)->sum('thuc_lanh');
        $tongTheoPhongBan = collect($records)->groupBy('phong_ban')->map(fn($g) => $g->sum('thuc_lanh'))->sortDesc();

        // Xây rows: H1 tháng, H2 tổng, H3.. thống kê PB, trống đến H6, dữ liệu từ H7
        $rows = [];
        $rows[] = ["Tháng xuất lương: " . Carbon::parse($selectedMonth.'-01')->format('m/Y')]; // Row1
        $rows[] = ["Tổng lương tháng: " . number_format($tongTatCa) . " VND"]; // Row2
        foreach ($tongTheoPhongBan as $pb => $sum) { // Row3..n
            $rows[] = [($pb ?: 'Chưa xác định') . ": " . number_format($sum) . " VND"];
        }
        // Đảm bảo có ít nhất đến hàng 6
        while (count($rows) < 6) { $rows[] = ['']; }

        // Row7: header bảng
        $rows[] = ['STT','Mã NV','Họ tên','Ngày sinh','Phòng ban','Tháng','Thưởng','Ứng lương','Thực lãnh'];

        // Dữ liệu bảng
        $stt = 1;
        foreach ($records as $rec) {
            $rows[] = [
                $stt++,
                $rec['nv']->ma_nhan_vien,
                $rec['nv']->ho_ten,
                $rec['nv']->ngay_sinh ? Carbon::parse($rec['nv']->ngay_sinh)->format('d-m-Y') : '',
                $rec['phong_ban'],
                Carbon::parse($rec['thang'].'-01')->format('m/Y'),
                $rec['thuong'],
                $rec['ung'],
                $rec['thuc_lanh'],
            ];
        }

        $fileName = 'Luong_thang_' . str_replace('-', '_', $selectedMonth) . '.xlsx';

        $export = new class($rows) implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithEvents {
            private $rows;
            public function __construct($rows) { $this->rows = $rows; }
            public function array(): array { return $this->rows; }
            public function registerEvents(): array
            {
                return [
                    \Maatwebsite\Excel\Events\AfterSheet::class => function(\Maatwebsite\Excel\Events\AfterSheet $event) {
                        $sheet = $event->sheet->getDelegate();
                        $highestCol = $sheet->getHighestColumn();
                        // In đậm header hàng 1..7 phù hợp
                        $sheet->getStyle('A1:A2')->getFont()->setBold(true)->setSize(13);
                        // Merge A1..I1 và A2..I2 cho đẹp (tối đa 9 cột)
                        $sheet->mergeCells('A1:I1');
                        $sheet->mergeCells('A2:I2');
                        // Header bảng (hàng 7)
                        $sheet->getStyle('A7:I7')->getFont()->setBold(true);
                        // Kẻ viền bảng từ hàng 7 đến hết
                        $lastRow = $sheet->getHighestRow();
                        if ($lastRow >= 7) {
                            $sheet->getStyle("A7:I{$lastRow}")
                                ->getBorders()->getAllBorders()
                                ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
                        }
                        // Căn phải các cột số tiền
                        $sheet->getStyle("G8:I{$lastRow}")->getAlignment()->setHorizontal('right');
                    }
                ];
            }
        };

        return Excel::download($export, $fileName);
    }

    // Xuất Excel: lương của một nhân viên trong tháng
    public function exportOne(Request $request, $id)
    {
        // ...
        $selectedMonth = Carbon::parse($request->input('month', now()->format('Y-m')))->format('Y-m');
        $nv = NhanVien::with('phongBan')->findOrFail($id);

        // Hợp đồng overlap
        $dateCalc = Carbon::parse($selectedMonth . '-01');
        $startOfMonth = $dateCalc->copy()->startOfMonth();
        $endOfMonth = $dateCalc->copy()->endOfMonth();
        $hopDongHienTai = HopDong::where('nhan_vien_id', $nv->id)
            ->whereDate('ngay_bat_dau', '<=', $endOfMonth)
            ->where(function($q) use ($startOfMonth) {
                $q->whereNull('ngay_ket_thuc')
                  ->orWhereDate('ngay_ket_thuc', '>=', $startOfMonth);
            })
            ->orderBy('ngay_bat_dau', 'desc')
            ->first();
        $luongCoBan = $hopDongHienTai->muc_luong ?? 0;

        $chamCongQuery = \App\Models\ChamCong::where('nhan_vien_id', $nv->id)
            ->where('thang', 'like', $selectedMonth.'%')
            ->whereIn('trang_thai', ['da_duyet', 'da_chot']);
        $soNgayCong = (clone $chamCongQuery)->sum('so_ngay_cong');
        $gioTangCa  = (clone $chamCongQuery)->sum('so_gio_tang_ca');

        $tienNgayCong = $luongCoBan * ($soNgayCong / 26);
        $tienTangCa = $gioTangCa * (($luongCoBan / 26) / 8 * 1.5);

        $thuong = 0;
        if ($nv->ngay_sinh && date('m', strtotime($nv->ngay_sinh)) == date('m', strtotime($selectedMonth))) {
            $thuong += 200000;
        }
        $khauTru = Luong::where('nhan_vien_id', $nv->id)
            ->where('thang', 'like', $selectedMonth.'%')
            ->sum('tam_ung');

        $thucLanh = $tienNgayCong + $thuong + $tienTangCa - $khauTru;

        $rows = [];
        $rows[] = ['Mã NV', 'Họ tên', 'Phòng ban', 'Tháng'];
        $rows[] = [$nv->ma_nhan_vien, $nv->ho_ten, optional($nv->phongBan)->ten_phong, $selectedMonth];
        $rows[] = [];
        $rows[] = ['Lương cơ bản', 'Số ngày công', 'Tiền ngày công', 'Giờ tăng ca', 'Tiền tăng ca', 'Thưởng', 'Ứng lương', 'Thực lãnh'];
        $rows[] = [
            $luongCoBan,
            $soNgayCong,
            $tienNgayCong,
            $gioTangCa,
            $tienTangCa,
            $thuong,
            $khauTru,
            $thucLanh
        ];

        $fileName = 'Luong_' . ($nv->ma_nhan_vien ?? ('NV'.$nv->id)) . '_' . str_replace('-', '_', $selectedMonth) . '.xlsx';
        $export = new class($rows) implements \Maatwebsite\Excel\Concerns\FromArray {
            private $rows;
            public function __construct($rows) { $this->rows = $rows; }
            public function array(): array { return $this->rows; }
        };
        return Excel::download($export, $fileName);
    }
}
