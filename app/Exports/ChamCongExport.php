<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ChamCongExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $chamCongs;

    public function __construct($chamCongs)
    {
        $this->chamCongs = $chamCongs;
    }

    public function collection()
    {
        return $this->chamCongs;
    }

    public function headings(): array
    {
        return [
            'Mã NV',
            'Họ tên',
            'Phòng ban',
            'Tháng',
            'Số ngày công',
            'Số giờ tăng ca',
            'Lương cơ bản',
            'Thực lãnh',
            'Trạng thái'
        ];
    }

    public function map($chamCong): array
    {
        return [
            $chamCong->nhanVien->ma_nhan_vien ?? 'N/A',
            $chamCong->nhanVien->ho_ten ?? 'N/A',
            $chamCong->phongBan->ten_phong_ban ?? 'N/A',
            $chamCong->thang ?? 'N/A',
            $chamCong->so_ngay_cong ?? 0,
            $chamCong->so_gio_tang_ca ?? 0,
            isset($chamCong->hopDong->muc_luong) ? number_format($chamCong->hopDong->muc_luong, 0, ',', '.') . ' đ' : '0 đ',
            isset($chamCong->thuc_lanh) ? number_format($chamCong->thuc_lanh, 0, ',', '.') . ' đ' : '0 đ',
            $chamCong->trang_thai == 'da_duyet' ? 'Đã duyệt' : 'Chờ duyệt'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A:I' => ['alignment' => ['horizontal' => 'left']]
        ];
    }
}