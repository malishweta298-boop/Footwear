<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SubscriptionModule extends Model
{
    protected $connection = 'super_footwear';

    protected $table = 'subscription_modules';

    protected $fillable = [
        'module_name',
        'module_code',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(
            SubscriptionPlan::class,
            'plan_module',
            'subscription_module_id',
            'subscription_plan_id'
        )->withTimestamps();
    }
}
