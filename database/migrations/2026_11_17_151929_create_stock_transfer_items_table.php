
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_transfer_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_transfer_id')
                ->constrained('stock_transfers')
                ->cascadeOnDelete();

            $table->foreignId('product_variant_id')
                ->constrained('product_variants')
                ->restrictOnDelete();

            $table->decimal('requested_quantity', 12, 3)->default(0);
            $table->decimal('dispatched_quantity', 12, 3)->default(0);
            $table->decimal('received_quantity', 12, 3)->default(0);

            $table->decimal('unit_cost', 12, 2)->default(0);

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->unique(
                ['stock_transfer_id', 'product_variant_id'],
                'transfer_variant_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_transfer_items');
    }
};
