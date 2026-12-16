<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_subscriptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('central_company_id')
                ->constrained('central_companies')
                ->cascadeOnDelete();

            $table->foreignId('subscription_plan_id')
                ->constrained('subscription_plans')
                ->restrictOnDelete();

            $table->enum('billing_cycle', [
                'monthly',
                'quarterly',
                'yearly',
                'custom'
            ]);

            $table->date('start_date');
            $table->date('expiry_date');

            $table->decimal('subscription_amount', 12, 2)->default(0);

            $table->enum('payment_status', [
                'pending',
                'paid',
                'partially_paid',
                'overdue'
            ])->default('pending');

            $table->enum('status', [
                'active',
                'expired',
                'suspended',
                'cancelled'
            ])->default('active');

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->index(['status', 'expiry_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_subscriptions');
    }
};
