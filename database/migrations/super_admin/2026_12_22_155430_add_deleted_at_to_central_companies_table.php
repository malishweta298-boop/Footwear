<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'super_footwear';

    public function up(): void
    {
        Schema::connection('super_footwear')
            ->table('central_companies', function (Blueprint $table) {
                $table->softDeletes();
            });
    }

    public function down(): void
    {
        Schema::connection('super_footwear')
            ->table('central_companies', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
    }
};