<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('super_footwear')
            ->table('system_monitoring_history', function (Blueprint $table) {

                $table->foreignId('central_company_id')
                    ->nullable()
                    ->constrained('central_companies')
                    ->nullOnDelete();

                $table->enum('overall_status', [
                    'healthy',
                    'warning',
                    'critical',
                ])->default('healthy');

                $table->enum('database_status', [
                    'connected',
                    'disconnected',
                ])->default('disconnected');

                $table->string('database_name')->nullable();
                $table->string('database_version')->nullable();

                $table->decimal('database_size_mb', 12, 2)
                    ->default(0);

                $table->json('monitoring_details')->nullable();
                $table->json('alerts')->nullable();

                $table->timestamp('checked_at')
                    ->nullable()
                    ->useCurrent();

                $table->index('overall_status');
                $table->index('database_status');
                $table->index('checked_at');
                $table->index(
                    ['central_company_id', 'checked_at'],
                    'monitoring_company_checked_index'
                );
            });
    }

    public function down(): void
    {
        Schema::connection('super_footwear')
            ->table('system_monitoring_history', function (Blueprint $table) {

                $table->dropForeign(
                    ['central_company_id']
                );

                $table->dropIndex(['overall_status']);
                $table->dropIndex(['database_status']);
                $table->dropIndex(['checked_at']);

                $table->dropIndex(
                    'monitoring_company_checked_index'
                );

                $table->dropColumn([
                    'central_company_id',
                    'overall_status',
                    'database_status',
                    'database_name',
                    'database_version',
                    'database_size_mb',
                    'monitoring_details',
                    'alerts',
                    'checked_at',
                ]);
            });
    }
};
