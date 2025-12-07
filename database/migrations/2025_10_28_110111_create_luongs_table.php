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
        Schema::create('luongs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nhan_vien_id')->constrained('nhan_viens');
            $table->foreignId('cham_cong_id')->nullable()->constrained('cham_congs');
            $table->decimal('luong_co_ban', 15, 2);
            $table->integer('so_ngay_cong');
            $table->decimal('tien_thuong', 15, 2)->default(0);
            $table->decimal('tien_tang_ca', 15, 2)->default(0);
            $table->decimal('tam_ung', 15, 2)->default(0);
            $table->decimal('thuc_linh', 15, 2);
            $table->string('ngan_hang')->default('');
            $table->string('so_tai_khoan')->default('');
            $table->string('trang_thai');
            $table->string('thang', 7); // Format: YYYY-MM
            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->index(['thang', 'trang_thai', 'nhan_vien_id', 'cham_cong_id']);

        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('luongs');
    }
};
