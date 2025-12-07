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
        $nv = $this->nhanVien->load(['phongBan','chucVu','hopDongs']);

        // Avatar URL (ưu tiên URL tuyệt đối, nếu không dùng storage path)
        $avatar = $nv->anh_dai_dien;
        $avatarUrl = $avatar
            ? (preg_match('/^https?:\/\//i', $avatar) ? $avatar : asset('storage/'.$avatar))
            : '';

        // CV URL + tên file
        $cvUrl = $nv->cv_path ? asset('storage/'.$nv->cv_path) : '';
        $cvName = $nv->cv_path ? basename($nv->cv_path) : '';

        $rows = [
            ['THÔNG TIN CHI TIẾT NHÂN VIÊN'],
            [],
            ['Mã nhân viên', $nv->ma_nhan_vien],
            ['Họ tên', $nv->ho_ten],
            ['Ngày sinh', $nv->ngay_sinh ? \Carbon\Carbon::parse($nv->ngay_sinh)->format('d/m/Y') : ''],
            ['Giới tính', $nv->gioi_tinh ? ucfirst($nv->gioi_tinh) : ''],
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
            ['Avatar', $avatarUrl],
            ['CV', $cvUrl ?: ''],
            ['Tên file CV', $cvName],
        ];

        // Bảng Hợp đồng
        $rows[] = [];
        $rows[] = ['DANH SÁCH HỢP ĐỒNG'];
        $rows[] = ['#','Số HĐ','Loại HĐ','Ngày bắt đầu','Ngày kết thúc','Mức lương','Trạng thái'];

        if ($nv->hopDongs && $nv->hopDongs->count()) {
            foreach ($nv->hopDongs as $i => $hd) {
                $rows[] = [
                    $i + 1,
                    $hd->so_hop_dong,
                    $hd->ten_loai_hop_dong,
                    $hd->ngay_bat_dau ? Carbon::parse($hd->ngay_bat_dau)->format('d/m/Y') : '',
                    $hd->ngay_ket_thuc ? Carbon::parse($hd->ngay_ket_thuc)->format('d/m/Y') : 'Không xác định',
                    $hd->muc_luong,
                    $hd->ten_trang_thai ?? $hd->trang_thai,
                ];
            }
        } else {
            $rows[] = ['','Chưa có hợp đồng','','','','',''];
        }

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet;
                $data = $this->array();
                $lastRow = count($data) + 1; // +1 vì bắt đầu từ dòng 1
                $maxCols = 0;
                foreach ($data as $row) { $maxCols = max($maxCols, count($row)); }
                $colLetter = Coordinate::stringFromColumnIndex(max(2, $maxCols));

                // Merge title theo số cột
                $sheet->mergeCells("A1:{$colLetter}1");
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('A1')->getFont()->setBold(true);
                $sheet->getStyle('A1')->getFont()->setSize(14);
                
                // Auto size columns
                foreach(range('A', $colLetter) as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                // Style header
                $sheet->getStyle("A1:{$colLetter}1")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '4F81BD'],
                    ],
                ]);

                // Style all data area
                $sheet->getStyle("A3:{$colLetter}{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);

                // Format currency column if exists (Mức lương cột F = index 6)
                // Tìm hàng tiêu đề hợp đồng và format cột mức lương bên dưới
                foreach ($data as $i => $row) {
                    if (isset($row[0]) && $row[0] === '#') {
                        $start = $i + 2; // Excel row index (array index + 1) + 1 tiếp theo
                        $sheet->getStyle("F{$start}:F{$lastRow}")
                            ->getNumberFormat()
                            ->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);
                        break;
                    }
                }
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