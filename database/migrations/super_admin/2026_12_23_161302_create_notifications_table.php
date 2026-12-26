<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('super_footwear')->create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('type');
            $table->morphs('notifiable');

            $table->longText('data');
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            $table->index('read_at');
        });
    }

    public function down(): void
    {
        Schema::connection('super_footwear')->dropIfExists('notifications');
    }
};