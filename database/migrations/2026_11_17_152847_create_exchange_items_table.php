
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exchange_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exchange_id')
                ->constrained('exchanges')
                ->cascadeOnDelete();

            $table->foreignId('product_variant_id')
                ->constrained('product_variants')
                ->restrictOnDelete();

            $table->string('item_type', 20);

            $table->decimal('quantity', 12, 3)->default(0);

            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            $table->timestamps();

            $table->index(['exchange_id', 'item_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchange_items');
    }
};
