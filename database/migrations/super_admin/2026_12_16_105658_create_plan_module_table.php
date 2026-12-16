<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_module', function (Blueprint $table) {
            $table->id();

            $table->foreignId('subscription_plan_id')
                ->constrained('subscription_plans')
                ->cascadeOnDelete();

            $table->foreignId('subscription_module_id')
                ->constrained('subscription_modules')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['subscription_plan_id', 'subscription_module_id'],
                'plan_module_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_module');
    }
};
