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
    Schema::create('cham_congs', function (Blueprint $table) {
        $table->id();
        
        // Thông tin nhân viên
        $table->foreignId('nhan_vien_id')->constrained('nhan_viens');
        $table->foreignId('phong_ban_id')->constrained('phong_bans');
        $table->foreignId('chuc_vu_id')->nullable()->constrained('chuc_vus');        
        // Thông tin chấm công
        $table->string('thang', 7); 
        $table->integer('so_ngay_cong')->default(0);
        $table->decimal('so_gio_tang_ca', 5, 2)->default(0);
        $table->text('ghi_chu')->nullable();
        $table->text('ly_do')->nullable();

        // Thông tin file
        $table->string('file_path')->nullable();
        $table->string('file_type')->nullable();
        
        // Trạng thái và xử lý
        $table->enum('trang_thai', ['nhap', 'cho_duyet', 'da_duyet', 'bi_tu_choi', 'da_chot'])
              ->default('nhap');
        
        // Thông tin người gửi/duyệt
        $table->timestamp('thoi_gian_gui')->nullable();
        $table->timestamp('thoi_gian_duyet')->nullable();
        $table->text('ly_do_tu_choi')->nullable();
        
        // Lịch sử thay đổi
        $table->json('thay_doi')->nullable();
        $table->timestamps();

        // Đảm bảo mỗi nhân viên chỉ có một bản ghi chấm công mỗi tháng
        $table->unique(['nhan_vien_id', 'thang']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cham_congs');

    }
};
