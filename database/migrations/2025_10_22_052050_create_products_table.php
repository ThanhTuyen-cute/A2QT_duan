<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();   //Số thứ tự tự động tăng (1, 2, 3,...)        
            
            // Thông tin cơ bản 
            $table->string('name');                        // Tên sản phẩm (VD: "Áo Thun Nam Basic")
            $table->string('slug')->unique();              // URL thân thiện (VD: "ao-thun-nam-basic")
            $table->longText('description')->nullable();   // Mô tả chi tiết (LONGTEXT cho mô tả dài) 

            // GIÁ SẢN PHẨM
            $table->decimal('price', 10, 2)->unsigned();  // Giá gốc: 250000.00
            $table->decimal('sale_price', 10, 2)->nullable()->unsigned(); // Giá sale: 199000.00

            // CỜ ĐÁNH DẤU (True/False)
            $table->boolean('is_sale')->default(false); // Có đang sale không? (true/false)
            $table->boolean('is_new_arrival')->default(false); // Có phải hàng mới không? (true/false)
            
            // DỮ LIỆU DẠNG MẢNG (JSON)
            $table->json('images')->nullable();   // Danh sách ảnh: ["anh1.jpg", "anh2.jpg"]
            $table->json('colors')->nullable();   // Danh sách màu: ["Đen", "Trắng", "Xám"]
            $table->json('sizes')->nullable();    // Danh sách size: ["S", "M", "L", "XL"]
            $table->json('tags')->nullable();    // Nhãn: ["hot", "new", "sale"]

            // Phân loại
            $table->string('category_slug')->nullable()->index();    // Danh mục chính: "nam", "nu"
            $table->string('subcategory_slug')->nullable()->index(); // Danh mục con: "ao-thun", "quan-jean"
            
            $table->timestamps(); // Tự động lưu thời gian tạo/cập nhật
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};