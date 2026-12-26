<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionUpgradeRequest extends Model
{
    protected $connection = 'super_footwear';

    protected $table = 'subscription_upgrade_requests';

    protected $fillable = [
        'central_company_id',
        'subscription_plan_id',
        'billing_cycle',
        'requested_amount',
        'status',
        'reviewed_by',
        'reviewed_at',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'requested_amount' => 'decimal:2',
            'reviewed_at' => 'datetime',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(
            SubscriptionPlan::class,
            'subscription_plan_id'
        );
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(
            CentralCompany::class,
            'central_company_id'
        );
    }
}
