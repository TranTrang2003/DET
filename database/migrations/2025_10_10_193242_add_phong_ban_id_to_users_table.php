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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phong_ban_id')) {
                $table->foreignId('phong_ban_id')
                      ->nullable()
                      ->constrained('phong_bans')
                      ->onDelete('set null');
            }
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'phong_ban_id')) {
                $table->dropForeign(['phong_ban_id']);
                $table->dropColumn('phong_ban_id');
            }
        });
    }
};
