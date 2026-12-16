<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'super_footwear';

    public function up(): void
    {
        Schema::connection('super_footwear')->create('central_companies', function (Blueprint $table) {
            $table->id();

            // Company information
            $table->string('company_name');
            $table->string('company_code')->unique();
            $table->string('contact_person')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();

            // Company database connection
            $table->string('database_host')->default('127.0.0.1');
            $table->unsignedInteger('database_port')->default(3306);
            $table->string('database_name')->unique();
            $table->string('database_username');
            $table->text('database_password')->nullable();

            // Company status
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('super_footwear')
            ->dropIfExists('central_companies');
    }
};
