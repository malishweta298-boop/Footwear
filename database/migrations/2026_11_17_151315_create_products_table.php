
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->foreignId('brand_id')
                ->nullable()
                ->constrained('brands')
                ->nullOnDelete();

            $table->foreignId('unit_id')
                ->constrained('units')
                ->restrictOnDelete();

            $table->string('product_code');
            $table->string('product_name');
            $table->text('description')->nullable();

            $table->string('gender')->nullable();
            $table->string('shoe_type')->nullable();
            $table->string('material')->nullable();

            $table->decimal('default_purchase_price', 12, 2)->default(0);
            $table->decimal('default_selling_price', 12, 2)->default(0);
            $table->decimal('default_mrp', 12, 2)->default(0);

            $table->decimal('gst_rate', 5, 2)->default(0);

            $table->string('image')->nullable();

            $table->boolean('has_variants')->default(true);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['company_id', 'product_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
