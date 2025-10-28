<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
        public function up()
    {
        Schema::table('ung_viens', function (Blueprint $table) {
            // Xóa index unique cũ nếu tồn tại
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $indexes = $sm->listTableIndexes('ung_viens');
            
            if (isset($indexes['ung_viens_cccd_unique'])) {
                $table->dropUnique('ung_viens_cccd_unique');
            }
            
            // Thêm index thường để tối ưu hiệu suất tìm kiếm
            $table->index('cccd');
        });
    }

    public function down()
    {
        Schema::table('ung_viens', function (Blueprint $table) {
            // Xóa index thường nếu cần rollback
            $table->dropIndex(['cccd']);
            
            // Khôi phục lại ràng buộc unique
            $table->string('cccd')->unique()->change();
        });
    }
};
