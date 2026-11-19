<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('model_number')->nullable()->after('product_code');
            $table->decimal('wholesale_selling_price', 12, 2)->default(0)->after('default_selling_price');
            $table->unsignedInteger('minimum_stock')->default(0)->after('gst_rate');
            $table->string('cloudinary_public_id')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'model_number',
                'wholesale_selling_price',
                'minimum_stock',
                'cloudinary_public_id',
            ]);
        });
    }
};
