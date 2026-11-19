<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->cascadeOnDelete();

            $table->string('setting_group')->default('general');
            $table->string('setting_key');
            $table->longText('setting_value')->nullable();
            $table->string('value_type')->default('string');

            $table->timestamps();

            $table->unique(
                ['company_id', 'setting_group', 'setting_key'],
                'company_setting_unique'
            );

            $table->index(['company_id', 'setting_group']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};