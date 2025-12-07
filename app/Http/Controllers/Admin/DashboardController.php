<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\NhanVien;
use App\Models\PhongBan;
use App\Models\ChamCong;
use App\Models\UngVien;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = Carbon::parse($request->input('month', now()->format('Y-m')))->format('Y-m');
        $prevMonth = Carbon::parse($selectedMonth.'-01')->subMonth()->format('Y-m');

        $soPhongBan = PhongBan::count();
        $soNhanVien = NhanVien::count();
        $soNghiViec = NhanVien::where('trang_thai', '!=', 'dang_lam_viec')->count();

        // Nhân viên theo phòng ban
        $nvTheoPhong = NhanVien::select('phong_ban_id', DB::raw('COUNT(*) as so_luong'))
            ->groupBy('phong_ban_id')
            ->with('phongBan:id,ten_phong')
            ->get()
            ->map(function($row){
                return [
                    'phong_ban' => optional($row->phongBan)->ten_phong ?? 'Chưa xác định',
                    'so_luong' => (int)$row->so_luong,
                ];
            })->values();

        // Tính lương theo tháng giống trang Lương index (dựa vào ChamCong đã duyệt + HĐ hiện tại)
        $chamCongThang = ChamCong::with(['nhanVien.phongBan', 'nhanVien.hopDong'])
            ->where('thang', 'like', $selectedMonth.'%')
            ->where('trang_thai', 'da_duyet')
            ->get()
            ->groupBy('nhan_vien_id');

        $tongLuongThang = 0;
        $luongTheoPhong = [];

        foreach ($chamCongThang as $nhanVienId => $dsChamCong) {
            $nv = $dsChamCong->first()->nhanVien;
            if (!$nv) continue;
            $luongCoBan = optional($nv->hopDong()->first())->muc_luong ?? 0;
            $soNgayCong = $dsChamCong->sum('so_ngay_cong');
            $gioTangCa = $dsChamCong->sum('so_gio_tang_ca');
            $tienNgayCong = $luongCoBan * ($soNgayCong / 26);
            $tienTangCa = $gioTangCa * (($luongCoBan / 26) / 8 * 1.5);

            // Thưởng sinh nhật
            $thuong = 0;
            if ($nv->ngay_sinh && date('m', strtotime($nv->ngay_sinh)) == date('m', strtotime($selectedMonth))) {
                $thuong += 200000;
            }

            $thucLanh = $tienNgayCong + $thuong + $tienTangCa; // Không trừ khấu trừ tại đây
            $tongLuongThang += $thucLanh;

            $tenPhong = optional($nv->phongBan)->ten_phong ?? 'Chưa xác định';
            if (!isset($luongTheoPhong[$tenPhong])) $luongTheoPhong[$tenPhong] = 0;
            $luongTheoPhong[$tenPhong] += $thucLanh;
        }

        // Tháng trước
        $chamCongPrev = ChamCong::with(['nhanVien.hopDong'])
            ->where('thang', 'like', $prevMonth.'%')
            ->where('trang_thai', 'da_duyet')
            ->get()
            ->groupBy('nhan_vien_id');
        $tongLuongPrev = 0;
        foreach ($chamCongPrev as $nhanVienId => $dsChamCong) {
            $nv = $dsChamCong->first()->nhanVien; if (!$nv) continue;
            $luongCoBan = optional($nv->hopDong()->first())->muc_luong ?? 0;
            $soNgayCong = $dsChamCong->sum('so_ngay_cong');
            $gioTangCa = $dsChamCong->sum('so_gio_tang_ca');
            $tienNgayCong = $luongCoBan * ($soNgayCong / 26);
            $tienTangCa = $gioTangCa * (($luongCoBan / 26) / 8 * 1.5);
            $thuong = 0;
            if ($nv->ngay_sinh && date('m', strtotime($nv->ngay_sinh)) == date('m', strtotime($prevMonth))) {
                $thuong += 200000;
            }
            $tongLuongPrev += ($tienNgayCong + $thuong + $tienTangCa);
        }
        $chenhLechLuong = $tongLuongThang - $tongLuongPrev;

        // Chuẩn hóa dữ liệu cho chart
        $chartNvLabels = $nvTheoPhong->pluck('phong_ban');
        $chartNvData = $nvTheoPhong->pluck('so_luong');

        $chartLuongLabels = array_keys($luongTheoPhong);
        $chartLuongData = array_values($luongTheoPhong);

        // Tổng lương 3 tháng gần nhất
        $threeMonths = [
            Carbon::parse($selectedMonth.'-01')->format('Y-m'),
            Carbon::parse($selectedMonth.'-01')->subMonth()->format('Y-m'),
            Carbon::parse($selectedMonth.'-01')->subMonths(2)->format('Y-m'),
        ];
        $salary3MonthsLabels = [];
        $salary3MonthsTotals = [];
        foreach ($threeMonths as $m) {
            $cc = ChamCong::with(['nhanVien.hopDong'])
                ->where('thang', 'like', $m.'%')
                ->where('trang_thai', 'da_duyet')
                ->get()
                ->groupBy('nhan_vien_id');
            $sum = 0;
            foreach ($cc as $ds) {
                $nv = $ds->first()->nhanVien; if (!$nv) continue;
                $luongCoBan = optional($nv->hopDong()->first())->muc_luong ?? 0;
                $soNgayCong = $ds->sum('so_ngay_cong');
                $gioTangCa = $ds->sum('so_gio_tang_ca');
                $tienNgayCong = $luongCoBan * ($soNgayCong / 26);
                $tienTangCa = $gioTangCa * (($luongCoBan / 26) / 8 * 1.5);
                $thuong = 0;
                if ($nv->ngay_sinh && date('m', strtotime($nv->ngay_sinh)) == date('m', strtotime($m))) {
                    $thuong += 200000;
                }
                $sum += ($tienNgayCong + $thuong + $tienTangCa);
            }
            $salary3MonthsLabels[] = Carbon::parse($m.'-01')->format('m/Y');
            $salary3MonthsTotals[] = $sum;
        }

        // Ứng viên: thống kê trạng thái và tỷ lệ
        $uvTotal = UngVien::count();
        $uvStatusCounts = [
            'dang_xu_ly'   => UngVien::where('trang_thai','dang_xu_ly')->count(),
            'hen_phong_van'=> UngVien::where('trang_thai','hen_phong_van')->count(),
            'da_phong_van' => UngVien::where('trang_thai','da_phong_van')->count(),
            'trung_tuyen'  => UngVien::where('trang_thai','trung_tuyen')->count(),
            'loai'         => UngVien::where('trang_thai','loai')->count(),
        ];
        $uvLabels = ['Đang xử lý','Hẹn PV','Đã PV','Trúng tuyển','Loại'];
        $uvData = [
            $uvStatusCounts['dang_xu_ly'],
            $uvStatusCounts['hen_phong_van'],
            $uvStatusCounts['da_phong_van'],
            $uvStatusCounts['trung_tuyen'],
            $uvStatusCounts['loai'],
        ];

        return view('admin.dashboard', compact(
            'selectedMonth',
            'soPhongBan', 'soNhanVien', 'soNghiViec',
            'tongLuongThang', 'chenhLechLuong',
            'nvTheoPhong', 'luongTheoPhong',
            'chartNvLabels', 'chartNvData',
            'chartLuongLabels', 'chartLuongData',
            'salary3MonthsLabels', 'salary3MonthsTotals',
            'uvTotal', 'uvLabels', 'uvData'
        ));
    }
}