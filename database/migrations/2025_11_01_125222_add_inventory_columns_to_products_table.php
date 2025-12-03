<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ THÊM CỘT INVENTORY VÀO BẢNG PRODUCTS
        Schema::table('products', function (Blueprint $table) {
            $table->json('inventory')->nullable()->after('sizes'); 
            // Format: {"Đen-M": 10, "Đen-L": 5, "Trắng-M": 20, ...}
            
            $table->boolean('track_inventory')->default(false)->after('inventory');
            // true = quản lý kho, false = không giới hạn
            
            $table->boolean('is_visible')->default(true)->after('track_inventory');
            // true = hiển thị, false = ẩn (hết hàng)
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['inventory', 'track_inventory', 'is_visible']);
        });
    }
};