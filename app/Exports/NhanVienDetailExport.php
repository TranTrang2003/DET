<?php

namespace App\Exports;

use App\Models\NhanVien;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Carbon\Carbon;

class NhanVienDetailExport implements WithTitle, FromCollection, WithEvents, WithStyles
{
    protected $nhanVien;

    public function __construct(NhanVien $nhanVien)
    {
        $this->nhanVien = $nhanVien;
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Thông tin chi tiết';
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect($this->array());
    }

    public function array(): array
    {
        $nv = $this->nhanVien;

        return [
            ['THÔNG TIN CHI TIẾT NHÂN VIÊN'],
            [],
            ['Mã nhân viên', $nv->ma_nhan_vien],
            ['Họ tên', $nv->ho_ten],
            ['Ngày sinh', $nv->ngay_sinh ? \Carbon\Carbon::parse($nv->ngay_sinh)->format('d/m/Y') : ''],
            ['Giới tính', ucfirst($nv->gioi_tinh)],
            ['Số điện thoại', $nv->sdt],
            ['Email', $nv->email],
            ['CCCD', $nv->cccd],
            ['Địa chỉ', $nv->dia_chi],
            ['Phòng ban', $nv->phongBan->ten_phong ?? ''],
            ['Chức vụ', $nv->chucVu->ten_chuc_vu ?? ''],
            ['Ngày bắt đầu', $nv->ngay_bat_dau ? \Carbon\Carbon::parse($nv->ngay_bat_dau)->format('d/m/Y') : ''],
            ['Kinh nghiệm', $nv->kinh_nghiem],
            ['Ghi chú', $nv->ghi_chu],
            ['Trạng thái', $nv->trang_thai == 'dang_lam_viec' ? 'Đang làm việc' : 'Đã nghỉ việc'],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet;
                $sheet->mergeCells('A1:B1');
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A1')->getFont()->setSize(14);
                
                // Auto size columns
                foreach(range('A', 'B') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                // Style header
                $sheet->getStyle('A1:B1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4F81BD'],
                    ],
                ]);

                // Style data rows
                $lastRow = count($this->array()) + 1;
                $sheet->getStyle("A3:B{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);
            },
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => ['font' => ['bold' => true]],
            // Center align all cells
            'A1:B100' => [
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
            // Add border to all cells
            'A3:B100' => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ],
        ];
    }
}