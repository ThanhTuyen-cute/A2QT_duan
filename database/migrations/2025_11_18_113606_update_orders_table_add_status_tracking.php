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
        Schema::table('orders', function (Blueprint $table) {
            // Thay đổi enum status
            $table->enum('status', [
                'pending',      // Chờ xác nhận
                'processing',   // Đang xử lý
                'shipping',     // Đang giao hàng
                'completed',    // Hoàn thành
                'cancelled'     // Đã hủy
            ])->default('pending')->change();
            
            // Thêm cột ghi chú admin (nếu hủy đơn cần lý do)
            $table->text('admin_note')->nullable()->after('status');
            
            // Thêm cột theo dõi thời gian
            $table->timestamp('confirmed_at')->nullable()->after('admin_note');
            $table->timestamp('processing_at')->nullable()->after('confirmed_at');
            $table->timestamp('shipped_at')->nullable()->after('processing_at');
            $table->timestamp('completed_at')->nullable()->after('shipped_at');
            $table->timestamp('cancelled_at')->nullable()->after('completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'admin_note',
                'confirmed_at',
                'processing_at',
                'shipped_at',
                'completed_at',
                'cancelled_at'
            ]);
            
            // Khôi phục enum cũ
            $table->enum('status', ['pending', 'completed', 'cancelled'])
                  ->default('pending')->change();
        });
    }
};