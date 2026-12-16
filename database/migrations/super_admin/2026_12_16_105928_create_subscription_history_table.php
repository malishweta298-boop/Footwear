<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::connection('super_footwear')->statement("
            ALTER TABLE subscription_history
            MODIFY action ENUM(
                'assigned',
                'upgraded',
                'downgraded',
                'renewed',
                'suspended',
                'cancelled',
                'updated'
            ) NOT NULL
        ");
    }

    public function down(): void
    {
        DB::connection('super_footwear')->table('subscription_history')
            ->where('action', 'updated')
            ->update(['action' => 'assigned']);

        DB::connection('super_footwear')->statement("
            ALTER TABLE subscription_history
            MODIFY action ENUM(
                'assigned',
                'upgraded',
                'downgraded',
                'renewed',
                'suspended',
                'cancelled'
            ) NOT NULL
        ");
    }
};
