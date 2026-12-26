<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'super_footwear';

    public function up(): void
    {
        Schema::connection('super_footwear')->create('central_backups', function (Blueprint $table) {
            $table->id();

            // Company identification
            $table->foreignId('central_company_id')
                ->constrained('central_companies')
                ->cascadeOnDelete();

            // Backup identification
            $table->string('backup_reference')->unique();
            $table->string('backup_name');
            $table->string('file_name');
            $table->string('file_path');
            $table->string('disk')->default('local');

            // Database identification
            $table->string('database_name');

            // Backup information
            $table->enum('backup_type', [
                'manual',
                'safety',
                'pre_restore',
            ])->default('manual');

            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('checksum', 64)->nullable();

            // Backup status
            $table->enum('status', [
                'in_progress',
                'success',
                'failed',
            ])->default('in_progress');

            $table->text('error_message')->nullable();

            // Backup timestamps
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Super Admin who initiated the backup
            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->index(['central_company_id', 'status']);
            $table->index(['backup_type', 'status']);
            $table->index('started_at');
        });
    }

    public function down(): void
    {
        Schema::connection('super_footwear')->dropIfExists('central_backups');
    }
};
