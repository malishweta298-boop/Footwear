<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('backups', function (Blueprint $table) {
            $table->id();

            $table->string('backup_name');
            $table->string('file_name')->nullable();
            $table->string('file_path')->nullable();
            $table->string('disk')->default('local');

            $table->enum('backup_type', ['manual', 'automatic']);
            $table->unsignedBigInteger('file_size')->default(0);

            $table->enum('status', [
                'in_progress',
                'success',
                'failed',
            ])->default('in_progress');

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index(['backup_type', 'status']);
            $table->index('started_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backups');
    }
};
