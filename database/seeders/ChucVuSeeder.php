<?php

namespace Database\Seeders;

use App\Models\ChucVu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChucVuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kiểm tra xem đã có dữ liệu chưa
        if (DB::table('chuc_vus')->count() > 0) {
            $this->command->info('Bảng chức vụ đã có dữ liệu, bỏ qua việc thêm mới.');
            return;
        }

    $chucVus = [
        [
            'ten_chuc_vu' => 'Trưởng phòng',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'ten_chuc_vu' => 'Phó phòng',
            'created_at' => now(),
            'updated_at' => now(),
        ], 
        [
            'ten_chuc_vu' => 'Nhân viên',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ];

        try {
            DB::beginTransaction();
            
            foreach ($chucVus as $chucVu) {
                if (!ChucVu::where('ten_chuc_vu', $chucVu['ten_chuc_vu'])->exists()) {
                    ChucVu::create($chucVu);
                }
            }
            
            DB::commit();
            $this->command->info('Đã thêm thành công dữ liệu chức vụ mặc định.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Có lỗi xảy ra khi thêm dữ liệu chức vụ: ' . $e->getMessage());
        }
    }
}