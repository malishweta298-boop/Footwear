<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backup_settings', function (Blueprint $table) {
            $table->id();

            $table->boolean('automatic_backup_enabled')->default(false);

            $table->enum('backup_frequency', ['daily'])
                ->default('daily');

            $table->time('backup_time')->default('02:00:00');

            $table->unsignedInteger('retention_days')->default(30);

            $table->string('storage_disk')->default('local');

            $table->timestamp('last_backup_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_settings');
    }
};
