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
        Schema::table('cham_congs', function (Blueprint $table) {
            $table->decimal('thuc_lanh', 15, 2)->nullable()->after('ghi_chu');
            $table->decimal('luong_theo_ngay', 15, 2)->nullable()->after('thuc_lanh');
            $table->decimal('luong_tang_ca', 15, 2)->nullable()->after('luong_theo_ngay');
        });
    }

    public function down()
    {
        Schema::table('cham_congs', function (Blueprint $table) {
            $table->dropColumn(['thuc_lanh', 'luong_theo_ngay', 'luong_tang_ca']);
        });
    }
};
