<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete();

            $table->foreignId('product_variant_id')
                ->constrained('product_variants')
                ->restrictOnDelete();

            $table->string('batch_number');
            $table->date('purchase_date')->nullable();
            $table->date('manufacturing_date')->nullable();
            $table->date('expiry_date')->nullable();

            $table->decimal('received_quantity', 12, 3)->default(0);
            $table->decimal('remaining_quantity', 12, 3)->default(0);

            $table->decimal('unit_cost', 15, 2)->default(0);

            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();

            $table->enum('status', [
                'active',
                'depleted',
                'expired',
                'blocked'
            ])->default('active');

            $table->timestamps();

            $table->unique(
                ['branch_id', 'product_variant_id', 'batch_number'],
                'stock_batch_branch_variant_number_unique'
            );

            $table->index(['branch_id', 'expiry_date']);
            $table->index(['product_variant_id', 'status']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_batches');
    }
};