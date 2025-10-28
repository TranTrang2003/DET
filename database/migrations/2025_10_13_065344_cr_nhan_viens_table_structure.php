<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    // Xóa bảng cũ nếu tồn tại
    Schema::dropIfExists('nhan_viens');

    // Tạo lại bảng với cấu trúc đầy đủ
    Schema::create('nhan_viens', function (Blueprint $table) {
        $table->id();
        $table->string('ma_nhan_vien', 20)->unique();
        $table->string('ho_ten', 100);
        $table->string('email')->unique();
        $table->string('sdt', 15);
        $table->string('cccd', 20)->unique();
        $table->date('ngay_sinh');
        $table->enum('gioi_tinh', ['nam', 'nu', 'khac']);
        $table->text('dia_chi');
//        $table->string('chuc_vu_ung_tuyen', 100)->nullable();
        $table->enum('trang_thai', ['dang_lam_viec', 'da_nghi_viec'])->default('dang_lam_viec');
        
        // Khóa ngoại
        $table->unsignedBigInteger('phong_ban_id')->nullable();
        $table->foreign('phong_ban_id')->references('id')->on('phong_bans')->onDelete('set null');
        
        $table->unsignedBigInteger('chuc_vu_id')->nullable();
        $table->foreign('chuc_vu_id')->references('id')->on('chuc_vus')->onDelete('set null');
        
        $table->date('ngay_bat_dau');
        $table->text('kinh_nghiem')->nullable();
        $table->string('cv_path')->nullable();
        $table->text('ghi_chu')->nullable();
        $table->unsignedBigInteger('user_id')->nullable();
        $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        $table->string('anh_dai_dien')->nullable();
        
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('nhan_viens');
}
};
