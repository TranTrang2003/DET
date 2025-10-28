<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
public function run()   
{
    // Tạm thời vô hiệu hóa kiểm tra khóa ngoại
    \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    
    // Xóa tất cả dữ liệu cũ
    User::truncate();
    
    // Kích hoạt lại kiểm tra khóa ngoại
    \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

    // Tài khoản Admin
    User::create([
        'name' => 'Quản trị viên',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('12345'),
        'role' => 'admin',
    ]);

    // Tài khoản Trưởng phòng 1
    User::create([
        'name' => 'Trưởng phòng 1',
        'email' => 'truongphong1@gmail.com',
        'password' => Hash::make('12345'),
        'role' => 'truong_phong',
    ]);

    // Tài khoản Nhân viên 1
    User::create([
        'name' => 'Nhân viên 1',
        'email' => 'nhanvien1@gmail.com',
        'password' => Hash::make('12345'),
        'role' => 'nhan_vien',
    ]);
}
}
