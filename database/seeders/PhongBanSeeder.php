<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PhongBan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class PhongBanSeeder extends Seeder
{
    public function run()
    {
        // Tạm thời tắt kiểm tra khóa ngoại
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Xóa dữ liệu cũ
        DB::table('phong_bans')->truncate();
        
        // Bật lại kiểm tra khóa ngoại
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $phongBans = [
            [
                'ma_phong' => 'PB001',
                'ten_phong' => 'Phòng Dệt',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ma_phong' => 'PB002',
                'ten_phong' => 'Phòng May',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'ma_phong' => 'PB003',
                'ten_phong' => 'Phòng Kho',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('phong_bans')->insert($phongBans);
    }
}