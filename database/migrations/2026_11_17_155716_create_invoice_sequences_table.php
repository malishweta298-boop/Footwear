
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_sequences', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->foreignId('branch_id')
                ->constrained('branches')
                ->restrictOnDelete();

            $table->string('document_type');
            $table->string('prefix')->nullable();
            $table->string('financial_year');

            $table->unsignedBigInteger('last_number')->default(0);
            $table->unsignedTinyInteger('number_padding')->default(4);

            $table->timestamps();

            $table->unique(
                [
                    'company_id',
                    'branch_id',
                    'document_type',
                    'financial_year'
                ],
                'invoice_sequence_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_sequences');
    }
};
