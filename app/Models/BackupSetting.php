<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupSetting extends Model
{
    protected $fillable = [
        'company_id',
        'automatic_backup_enabled',
        'backup_frequency',
        'backup_time',
        'retention_days',
        'storage_disk',
        'last_backup_at',
    ];

    protected function casts(): array
    {
        return [
            'automatic_backup_enabled' => 'boolean',
            'retention_days' => 'integer',
            'last_backup_at' => 'datetime',
        ];
    }
}
