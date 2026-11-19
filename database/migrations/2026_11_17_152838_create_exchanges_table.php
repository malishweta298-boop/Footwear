
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exchanges', function (Blueprint $table) {
            $table->id();

            $table->foreignId('original_sale_id')
                ->constrained('sales')
                ->restrictOnDelete();

            $table->foreignId('sales_return_id')
                ->nullable()
                ->constrained('sales_returns')
                ->nullOnDelete();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete();

            $table->string('exchange_number')->unique();

            $table->date('exchange_date');

            $table->string('status', 30)->default('draft');

            $table->decimal('returned_amount', 12, 2)->default(0);
            $table->decimal('new_items_amount', 12, 2)->default(0);

            $table->decimal('difference_amount', 12, 2)->default(0);

            $table->string('settlement_type', 30)->nullable();

            $table->text('remarks')->nullable();

            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('processed_at')->nullable();

            $table->timestamps();

            $table->index(['branch_id', 'exchange_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchanges');
    }
};
