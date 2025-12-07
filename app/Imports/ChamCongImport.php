<?php

namespace App\Imports;

use App\Models\ChamCong;
use App\Models\NhanVien;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class ChamCongImport implements ToCollection, WithHeadingRow, WithCalculatedFormulas
{
    use SkipsErrors;

    protected $thang;
    protected $phongBanId;
    protected $fileChungPath = null;

    public function __construct($thang, $phongBanId, $fileChungPath = null)
    {
        $this->thang = $thang;
        $this->phongBanId = $phongBanId;
        $this->fileChungPath = $fileChungPath;
    }

    public function headingRow(): int
    {
        // Machine header is generated at row 3 in the template
        return 3;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            try {
                // Bỏ qua hàng tiêu đề phụ (Row 4) sẽ xuất hiện như một dòng dữ liệu với 'STT'
                if (isset($row['stt']) && strtoupper(trim((string)$row['stt'])) === 'STT') {
                    continue;
                }

                // Lấy mã NV theo nhiều khả năng đặt tiêu đề
                $maNv = $row['ma_nhan_vien'] ?? $row['ma_nv'] ?? null;
                if (empty($maNv)) {
                    continue;
                }

                $nhanVien = NhanVien::where('ma_nhan_vien', $maNv)
                    ->where('phong_ban_id', $this->phongBanId)
                    ->first();

                if (!$nhanVien) {
                    \Log::warning("Không tìm thấy nhân viên có mã: {$maNv}");
                    continue;
                }

                // Chỉ đọc từ 2 cột Tổng kết: Tổng ngày công | Tổng giờ tăng ca
                // Ưu tiên đọc bằng tiêu đề (đã được slug thành snake_case), fallback lấy 2 cột cuối của dòng
                $soNgayCong = null;
                $soGioTangCa = null;

                $soNgayCong = $row['tong_ngay_cong'] ?? $row['tong_ngay_cong_'] ?? null;
                $soGioTangCa = $row['tong_gio_tang_ca'] ?? $row['tong_gio_tang_ca_'] ?? null;

                if ($soNgayCong === null || $soGioTangCa === null) {
                    // Fallback: lấy 2 giá trị số cuối cùng (không rỗng) trong dòng - thường tương ứng BN, BO
                    $values = array_values($row->toArray());
                    // Lọc các giá trị từ phải sang trái, lấy số đầu tiên gặp
                    $lastNumeric = [];
                    for ($i = count($values) - 1; $i >= 0; $i--) {
                        $v = $values[$i];
                        if ($v === null || $v === '') continue;
                        if (is_numeric($v)) {
                            $lastNumeric[] = $v + 0; // ép về số
                            if (count($lastNumeric) === 2) break;
                        }
                    }
                    if (count($lastNumeric) === 2) {
                        // lastNumeric[0] là giá trị ngoài cùng bên phải (tổng giờ tc), [1] là kế bên (tổng ngày công)
                        $soGioTangCa = $lastNumeric[0];
                        $soNgayCong = $lastNumeric[1];
                    }
                }

                $soNgayCong = is_numeric($soNgayCong) ? (float)$soNgayCong : 0.0;
                $soGioTangCa = is_numeric($soGioTangCa) ? (float)$soGioTangCa : 0.0;

                $data = [
                    'so_ngay_cong' => $soNgayCong,
                    'so_gio_tang_ca' => $soGioTangCa,
                    'phong_ban_id' => $this->phongBanId,
                    'trang_thai' => 'nhap',
                ];

                if ($this->fileChungPath) {
                    $data['file_path'] = $this->fileChungPath;
                    $data['file_type'] = pathinfo($this->fileChungPath, PATHINFO_EXTENSION);
                }

                ChamCong::updateOrCreate(
                    [
                        'nhan_vien_id' => $nhanVien->id,
                        'thang' => $this->thang,
                    ],
                    $data
                );
            } catch (\Exception $e) {
                \Log::error('Lỗi khi import dữ liệu chấm công: ' . $e->getMessage());
                continue;
            }
        }
    }
}