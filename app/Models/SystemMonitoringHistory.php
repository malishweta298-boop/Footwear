<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemMonitoringHistory extends Model
{
    protected $connection = 'super_footwear';

    protected $table = 'system_monitoring_history';

    protected $fillable = [
        'central_company_id',
        'overall_status',
        'database_status',
        'database_name',
        'database_version',
        'database_size_mb',
        'monitoring_details',
        'alerts',
        'checked_at',
    ];

    protected $casts = [
        'database_size_mb' => 'decimal:2',
        'monitoring_details' => 'array',
        'alerts' => 'array',
        'checked_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(
            CentralCompany::class,
            'central_company_id'
        );
    }
}
