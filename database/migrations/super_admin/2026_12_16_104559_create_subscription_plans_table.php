<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();

            $table->string('plan_name');
            $table->string('plan_code')->unique();
            $table->text('description')->nullable();

            $table->decimal('monthly_price', 12, 2)->default(0);
            $table->decimal('quarterly_price', 12, 2)->default(0);
            $table->decimal('yearly_price', 12, 2)->default(0);

            $table->unsignedInteger('max_users')->default(5);
            $table->unsignedInteger('max_branches')->default(1);

            $table->boolean('is_custom_pricing')->default(false);

            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
