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
    Schema::table('products', function (Blueprint $table) {
        // Thêm cột long_description, cho phép null, đặt sau cột description
        $table->text('long_description')->nullable()->after('description');
    });
}

public function down()
{
    Schema::table('products', function (Blueprint $table) {
        // Xóa cột nếu rollback
        $table->dropColumn('long_description');
    });
}

};
