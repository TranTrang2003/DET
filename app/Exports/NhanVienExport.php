<?php

namespace App\Exports;

use App\Models\NhanVien;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class NhanVienExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize, WithEvents
{
    protected $data;
    protected $rowIndex = 0;

    public function __construct($data = [])
    {
        $this->data = $data;
    }

    public function title(): string
    {
        return 'Danh sách nhân viên';
    }

    public function collection()
    {
        $query = NhanVien::with(['phongBan', 'chucVu'])->orderBy('id', 'asc');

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
            ['THÔNG TIN NHÂN VIÊN'], // Hàng 1
            [
                'STT',
                'Mã NV',
                'Họ và tên',
                'Ngày sinh',
                'Giới tính',
                'Số điện thoại',
                'CCCD',
                'Ngày bắt đầu',
                'Email',
                'Địa chỉ',
                'Phòng ban',
                'Chức vụ',
                'Trạng thái',
                'Hình ảnh'
            ] // Hàng 2
        ];
    }

    public function map($nhanVien): array
    {
        // Tăng số thứ tự mỗi lần map
        $this->rowIndex++;

        $avatar = $nhanVien->anh_dai_dien;
        $avatarUrl = $avatar
            ? (preg_match('/^https?:\/\//i', $avatar) ? $avatar : asset('storage/' . $avatar))
            : '';

        return [
            $this->rowIndex,
            $nhanVien->ma_nhan_vien,
            $nhanVien->ho_ten,
            $nhanVien->ngay_sinh ? \Carbon\Carbon::parse($nhanVien->ngay_sinh)->format('d/m/Y') : '',
            $nhanVien->gioi_tinh ? ucfirst($nhanVien->gioi_tinh) : '',
            $nhanVien->sdt,
            $nhanVien->cccd,
            $nhanVien->ngay_bat_dau ? \Carbon\Carbon::parse($nhanVien->ngay_bat_dau)->format('d/m/Y') : '',
            $nhanVien->email,
            $nhanVien->dia_chi,
            $nhanVien->phongBan?->ten_phong ?? '',
            $nhanVien->chucVu?->ten_chuc_vu ?? '',
            $nhanVien->trang_thai == 'dang_lam_viec' ? 'Đang làm việc' : 'Nghỉ việc',
            $avatarUrl,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            2 => [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet;
                $colCount = 14; // Thêm STT → tổng 14 cột
                $colLetter = Coordinate::stringFromColumnIndex($colCount);

                // Merge tiêu đề chính
                $sheet->mergeCells("A1:{$colLetter}1");
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getRowDimension(1)->setRowHeight(25);

                // Tô màu nền hàng tiêu đề
                $sheet->getStyle("A2:{$colLetter}2")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'color' => ['rgb' => 'D9E1F2']
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000']
                        ]
                    ]
                ]);

                // Viền toàn bộ dữ liệu
                $highestRow = $sheet->getHighestRow();
                if ($highestRow >= 2) {
                    $sheet->getStyle("A2:{$colLetter}{$highestRow}")->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color' => ['rgb' => '000000']
                            ]
                        ]
                    ]);
                }

                // Căn giữa STT, Mã NV, Giới tính, Trạng thái
                foreach (['A', 'B', 'E', 'M'] as $col) {
                    $sheet->getStyle("{$col}3:{$col}{$highestRow}")
                        ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // Wrap text cho cột địa chỉ
                $sheet->getStyle("J3:J{$highestRow}")
                    ->getAlignment()->setWrapText(true);

                // Canh giữa tiêu đề
                $sheet->getStyle("A2:{$colLetter}2")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}
