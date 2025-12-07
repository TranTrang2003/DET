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
        Schema::create('cham_cong_lich_sus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cham_cong_id')->constrained('cham_congs');
            $table->foreignId('nguoi_thuc_hien_id')->constrained('users');
            // $table->foreignId('nguoi_duyet_id')->constrained('users');
            // $table->foreignId('nguoi_gui_id')->constrained('users');
            $table->foreignId('phong_ban_id')->constrained('phong_bans');
            $table->foreignId('nhan_vien_id')->constrained('nhan_viens');
            $table->string('hanh_dong'); // create, update, submit, approve, reject, lock, unlock
            $table->json('thay_doi')->nullable(); // Lưu dữ liệu cũ và mới
            $table->text('ly_do')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cham_cong_lich_sus');
    }
};
