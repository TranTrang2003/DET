<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('luong_nhan_thangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nhan_vien_id')->constrained('nhan_viens')->cascadeOnDelete();
            $table->string('thang', 7); // YYYY-MM
            $table->boolean('da_nhan')->default(false);
            $table->timestamp('received_at')->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['nhan_vien_id', 'thang']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('luong_nhan_thangs');
    }
};