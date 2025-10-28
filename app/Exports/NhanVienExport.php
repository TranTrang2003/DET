<?php

namespace App\Exports;

use App\Models\NhanVien;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Maatwebsite\Excel\Facades\Excel;

class NhanVienExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    protected $data;

    public function __construct($data = [])
    {
        $this->data = $data;
    }

    // Thêm phương thức title() bắt buộc
    public function title(): string
    {
        return 'Danh sách nhân viên';
    }

   public function collection()
    {
        $query = NhanVien::with(['phongBan', 'chucVu'])
            ->orderBy('id', 'asc');

        if (!empty($this->data['trang_thai'])) {
            $query->where('trang_thai', $this->data['trang_thai']);
        }

        if (!empty($this->data['phong_ban_id'])) {
            $query->where('phong_ban_id', $this->data['phong_ban_id']);
        }

        return $query->get();
    }

public function headings(): array
{
    return [
        'Mã NV',
        'Họ và tên',
        'Email',
        'Số điện thoại',
        'Phòng ban',
        'Chức vụ',
        'Trạng thái'
    ];
}

public function map($nhanVien): array
{
    return [
        $nhanVien->ma_nhan_vien,
        $nhanVien->ho_ten,
        $nhanVien->email,
        $nhanVien->sdt,
        $nhanVien->phongBan ? $nhanVien->phongBan->ten_phong_ban : '',
        $nhanVien->chucVu ? $nhanVien->chucVu->ten_chuc_vu : '',
        $nhanVien->trang_thai == 'dang_lam_viec' ? 'Đang làm việc' : 'Nghỉ việc'
    ];
}

public function styles(Worksheet $sheet)
{
    return [
        1 => ['font' => ['bold' => true]],
        'A:G' => ['alignment' => ['horizontal' => 'left']]
    ];
}
}