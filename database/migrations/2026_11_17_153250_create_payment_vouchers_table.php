<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_vouchers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete();

            $table->string('voucher_number')->unique();
            $table->date('voucher_date');

            $table->enum('voucher_type', [
                'payment',
                'receipt',
                'contra',
                'journal'
            ]);

            $table->string('party_type')->nullable();
            $table->unsignedBigInteger('party_id')->nullable();

            $table->foreignId('bank_account_id')
                ->nullable()
                ->constrained('bank_accounts')
                ->nullOnDelete();

            $table->enum('payment_method', [
                'cash',
                'bank',
                'upi',
                'cheque',
                'other'
            ])->nullable();

            $table->decimal('amount', 15, 2);

            $table->string('reference_number')->nullable();
            $table->text('narration')->nullable();

            $table->enum('status', [
                'draft',
                'approved',
                'cancelled'
            ])->default('draft');

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->index(['branch_id', 'voucher_date']);
            $table->index(['party_type', 'party_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_vouchers');
    }
};