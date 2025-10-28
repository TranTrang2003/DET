<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('cham_congs', function (Blueprint $table) {
            // Add hop_dong_id as a foreign key to hop_dongs table
            $table->foreignId('hop_dong_id')
                  ->nullable()
                  ->after('nhan_vien_id')
                  ->constrained('hop_dongs')
                  ->nullOnDelete();
            
            // Add muc_luong column
            $table->decimal('muc_luong', 15, 2)
                  ->nullable()
                  ->after('hop_dong_id');
            
            // Add luong_theo_ngay, luong_tang_ca, and thuc_lanh columns if they don't exist
            if (!Schema::hasColumn('cham_congs', 'luong_theo_ngay')) {
                $table->decimal('luong_theo_ngay', 15, 2)
                      ->nullable()
                      ->after('muc_luong');
            }
            
            if (!Schema::hasColumn('cham_congs', 'luong_tang_ca')) {
                $table->decimal('luong_tang_ca', 15, 2)
                      ->nullable()
                      ->after('luong_theo_ngay');
            }
            
            if (!Schema::hasColumn('cham_congs', 'thuc_lanh')) {
                $table->decimal('thuc_lanh', 15, 2)
                      ->nullable()
                      ->after('luong_tang_ca');
            }
        });
    }

    public function down()
    {
        Schema::table('cham_congs', function (Blueprint $table) {
            $table->dropForeign(['hop_dong_id']);
            $table->dropColumn([
                'hop_dong_id',
                'muc_luong',
                'luong_theo_ngay',
                'luong_tang_ca',
                'thuc_lanh'
            ]);
        });
    }
};