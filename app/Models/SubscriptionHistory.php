<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionHistory extends Model
{
    protected $connection = 'super_footwear';

    protected $table = 'subscription_history';

    protected $fillable = [
        'company_subscription_id',
        'central_company_id',
        'previous_plan_id',
        'new_plan_id',
        'action',
        'previous_expiry_date',
        'new_expiry_date',
        'amount',
        'changed_by',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'previous_expiry_date' => 'date',
            'new_expiry_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(CompanySubscription::class, 'company_subscription_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(CentralCompany::class, 'central_company_id');
    }

    public function previousPlan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'previous_plan_id');
    }

    public function newPlan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'new_plan_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(SuperAdmin::class, 'changed_by');
    }
}

