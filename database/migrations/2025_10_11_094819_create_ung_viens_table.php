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
    Schema::create('ung_viens', function (Blueprint $table) {
        $table->id();
        $table->string('ho_ten');
        $table->string('cccd');
        $table->date('ngay_sinh');
        $table->string('gioi_tinh');
        $table->string('dia_chi');
        $table->string('sdt');
        $table->string('email')->nullable();
        $table->string('vi_tri_ung_tuyen');
        $table->text('ghi_chu')->nullable();
        $table->foreignId('phong_ban_id')->nullable()->constrained('phong_bans')->nullOnDelete();
        $table->text('kinh_nghiem')->nullable();
        $table->date('ngay_ung_tuyen')->nullable();
        $table->string('cv_path');
        $table->dateTime('ngay_phong_van')->nullable(); 
        $table->string('trang_thai')->default('dang_xu_ly');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ung_viens');
    }
};
