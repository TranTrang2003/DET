<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Role;


class RoleSeeder extends Seeder
{

public function run()
{
    // Xóa dữ liệu cũ nếu có
    \DB::table('user_roles')->delete();
    \DB::table('roles')->delete();

    // Tạo các vai trò
    $roles = [
        ['ten_vai_tro' => 'admin', 'mo_ta' => 'Quản trị viên'],
        ['ten_vai_tro' => 'nhan_vien', 'mo_ta' => 'Nhân viên'],
        ['ten_vai_tro' => 'truong_phong', 'mo_ta' => 'Trưởng phòng']
    ];

    foreach ($roles as $role) {
        \DB::table('roles')->insert($role);
    }

    // Gán quyền admin cho user đầu tiên
    $adminRole = \DB::table('roles')->where('ten_vai_tro', 'admin')->first();
    $user = \App\Models\User::first();
    
    if ($user && $adminRole) {
        \DB::table('user_roles')->insert([
            'user_id' => $user->id,
            'role_id' => $adminRole->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
}