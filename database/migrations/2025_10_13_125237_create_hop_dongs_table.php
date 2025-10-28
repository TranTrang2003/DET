<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('hop_dongs', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('nhan_vien_id');
        $table->string('so_hop_dong', 50)->unique();
        $table->string('loai_hop_dong');
        $table->date('ngay_bat_dau');
        $table->date('ngay_ket_thuc');
        $table->decimal('muc_luong', 12, 2);
        $table->enum('trang_thai', ['dang_hieu_luc', 'sap_het_han', 'het_han'])->default('dang_hieu_luc');
        $table->text('mo_ta')->nullable();
        $table->text('ghi_chu')->nullable();
        $table->timestamps();
        
        $table->foreign('nhan_vien_id')
            ->references('id')
            ->on('nhan_viens')
            ->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hop_dongs');
    }
};
