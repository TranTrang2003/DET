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
        Schema::table('cham_congs', function (Blueprint $table) {
            $table->decimal('so_ngay_cong', 4, 1)->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('cham_congs', function (Blueprint $table) {
            $table->integer('so_ngay_cong')->default(0)->change();
        });
    }
};
