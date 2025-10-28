<?php

namespace Database\Seeders;

use App\Models\UngVien;
use App\Models\PhongBan;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class UngVienSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('vi_VN');
        // Tạo thư mục nếu chưa tồn tại
        if (!Storage::exists('public/cv')) {
            Storage::makeDirectory('public/cv');
        }

        // Tạo file CV mẫu
        $cvPath1 = 'cv/mau_cv_1.pdf';
        Storage::put('public/' . $cvPath1, 'Nội dung CV mẫu 1');
        
        $cvPath2 = 'cv/mau_cv_2.pdf';
        Storage::put('public/' . $cvPath2, 'Nội dung CV mẫu 2');

        // Tạo 5 ứng viên trúng tuyển
        $ungVienData = [
            // Ứng viên 1 - Trưởng phòng Dệt
            [
                'ho_ten' => 'Lê Văn C',
                'cccd' => $faker->unique()->numerify('##########'),
                'ngay_sinh' => '1985-06-15',
                'gioi_tinh' => 'nam',
                'dia_chi' => '789 Đường Lê Duẩn, Quận 1, TP.HCM',
                'sdt' => '0912345680',
                'email' => 'levanc@example.com',
                'vi_tri_ung_tuyen' => 'Trưởng phòng',
                'phong_ban_id' => 1, // Phòng Dệt
                'kinh_nghiem' => '3 năm ',
                'ghi_chu' => 'Có kinh nghiệm làm việc tại các tập đoàn lớn',
                'cv_path' => $cvPath1,
                'trang_thai' => 'trung_tuyen',
                'ngay_phong_van' => now()->subDays(5)->format('Y-m-d'),
            ],
            // Ứng viên 2 - Nhân viên May
            [
                'ho_ten' => 'Phạm Thị D',
                'cccd' => $faker->unique()->numerify('##########'),
                'ngay_sinh' => '1992-09-22',
                'gioi_tinh' => 'nu',
                'dia_chi' => '321 Đường Cách Mạng Tháng 8, Quận 3, TP.HCM',
                'sdt' => '0912345681',
                'email' => 'phamthid@example.com',
                'vi_tri_ung_tuyen' => 'Nhân viên',
                'phong_ban_id' => 2, // Phòng May
                'kinh_nghiem' => '3 năm ',
                'ghi_chu' => 'Thành thạo các loại máy may công nghiệp',
                'cv_path' => $cvPath2,
                'trang_thai' => 'trung_tuyen',
                'ngay_phong_van' => now()->subDays(4)->format('Y-m-d'),
            ],
            // Ứng viên 3 - Trưởng phòng Kho
            [
                'ho_ten' => 'Trần Văn E',
                'cccd' => $faker->unique()->numerify('##########'),
                'ngay_sinh' => '1988-11-30',
                'gioi_tinh' => 'nam',
                'dia_chi' => '456 Đường Nguyễn Văn Cừ, Quận 5, TP.HCM',
                'sdt' => '0912345682',
                'email' => 'tranvane@example.com',
                'vi_tri_ung_tuyen' => 'Trưởng phòng',
                'phong_ban_id' => 3, // Phòng Kho
                'kinh_nghiem' => '3 năm ',
                'ghi_chu' => 'Có chứng chỉ quản lý kho chuyên nghiệp',
                'cv_path' => $cvPath1,
                'trang_thai' => 'trung_tuyen',
                'ngay_phong_van' => now()->subDays(3)->format('Y-m-d'),
            ],
            // Ứng viên 4 - Nhân viên Dệt
            [
                'ho_ten' => 'Nguyễn Thị F',
                'cccd' => $faker->unique()->numerify('##########'),
                'ngay_sinh' => '1993-04-18',
                'gioi_tinh' => 'nu',
                'dia_chi' => '159 Đường Lý Thường Kiệt, Quận 10, TP.HCM',
                'sdt' => '0912345683',
                'email' => 'nguyenthif@example.com',
                'vi_tri_ung_tuyen' => 'Nhân viên',
                'phong_ban_id' => 1, // Phòng Dệt
                'kinh_nghiem' => '3 năm ',
                'ghi_chu' => 'Có thể làm ca đêm',
                'cv_path' => $cvPath2,
                'trang_thai' => 'trung_tuyen',
                'ngay_phong_van' => now()->subDays(2)->format('Y-m-d'),
            ],
            // Ứng viên 5 - Nhân viên Kho
            [
                'ho_ten' => 'Hoàng Văn G',
                'cccd' => $faker->unique()->numerify('##########'),
                'ngay_sinh' => '1990-07-25',
                'gioi_tinh' => 'nam',
                'dia_chi' => '753 Đường Hùng Vương, Quận 5, TP.HCM',
                'sdt' => '0912345684',
                'email' => 'hoangvang@example.com',
                'vi_tri_ung_tuyen' => 'Nhân viên',
                'phong_ban_id' => 3, // Phòng Kho
                'kinh_nghiem' => '3 năm ',
                'ghi_chu' => 'Có bằng lái xe tải hạng C',
                'cv_path' => $cvPath1,
                'trang_thai' => 'trung_tuyen',
                'ngay_phong_van' => now()->subDays(1)->format('Y-m-d'),
            ]
        ];

        foreach ($ungVienData as $data) {
            UngVien::create($data);
        }

        $this->command->info('Đã tạo 5 ứng viên trúng tuyển và 3 phòng ban thành công!');
    }
}