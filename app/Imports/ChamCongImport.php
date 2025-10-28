<?php

namespace App\Imports;

use App\Models\ChamCong;
use App\Models\NhanVien;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ChamCongImport implements ToCollection, WithHeadingRow
{
    use SkipsErrors;

    protected $thang;
    protected $phongBanId;

    public function __construct($thang, $phongBanId)
    {
        $this->thang = $thang;
        $this->phongBanId = $phongBanId;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            try {
                if (empty($row['ma_nhan_vien'])) {
                    continue;
                }

                $nhanVien = NhanVien::where('ma_nhan_vien', $row['ma_nhan_vien'])
                                ->where('phong_ban_id', $this->phongBanId)
                                ->first();

                if (!$nhanVien) {
                    \Log::warning("Không tìm thấy nhân viên có mã: {$row['ma_nhan_vien']}");
                    continue;
                }

                $data = [
                    'so_ngay_cong' => $row['so_ngay_cong'] ?? 0,
                    'so_gio_tang_ca' => $row['so_gio_tang_ca'] ?? 0,
                    'phong_ban_id' => $this->phongBanId,
                    'trang_thai' => 'draft'
                ];

                // Nếu có file chung, thêm vào dữ liệu
                if ($this->fileChungPath) {
                    $data['file_path'] = $this->fileChungPath;
                    $data['file_type'] = pathinfo($this->fileChungPath, PATHINFO_EXTENSION);
                }

                // Tạo hoặc cập nhật bản ghi chấm công
                ChamCong::updateOrCreate(
                    [
                        'nhan_vien_id' => $nhanVien->id,
                        'thang' => $this->thang
                    ],
                    $data
                );

            } catch (\Exception $e) {
                \Log::error("Lỗi khi import dữ liệu chấm công: " . $e->getMessage());
                continue;
            }
        }
    }


}