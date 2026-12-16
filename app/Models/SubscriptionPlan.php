<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionPlan extends Model
{
    protected $connection = 'super_footwear';

    protected $table = 'subscription_plans';

    protected $fillable = [
        'plan_name',
        'plan_code',
        'description',
        'monthly_price',
        'quarterly_price',
        'yearly_price',
        'max_users',
        'max_branches',
        'is_custom_pricing',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'monthly_price' => 'decimal:2',
            'quarterly_price' => 'decimal:2',
            'yearly_price' => 'decimal:2',
            'is_custom_pricing' => 'boolean',
        ];
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(
            SubscriptionModule::class,
            'plan_module',
            'subscription_plan_id',
            'subscription_module_id'
        )->withTimestamps();
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(CompanySubscription::class);
    }

    public function previousHistory(): HasMany
    {
        return $this->hasMany(SubscriptionHistory::class, 'previous_plan_id');
    }

    public function newHistory(): HasMany
    {
        return $this->hasMany(SubscriptionHistory::class, 'new_plan_id');
    }
}
