<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'super_footwear';

    public function up(): void
    {
        Schema::connection('super_footwear')->table('central_companies', function (Blueprint $table) {
            $table->string('company_name');
            $table->string('company_code')->unique();
            $table->string('contact_person')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('database_host')->default('127.0.0.1');
            $table->unsignedInteger('database_port')->default(3306);
            $table->string('database_name')->unique();
            $table->string('database_username');
            $table->text('database_password')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
        });
    }

    public function down(): void
    {
        Schema::connection('super_footwear')->table('central_companies', function (Blueprint $table) {
            $table->dropUnique(['company_code']);
            $table->dropUnique(['database_name']);
            $table->dropColumn([
                'company_name',
                'company_code',
                'contact_person',
                'email',
                'phone',
                'database_host',
                'database_port',
                'database_name',
                'database_username',
                'database_password',
                'status',
            ]);
        });
    }
};
