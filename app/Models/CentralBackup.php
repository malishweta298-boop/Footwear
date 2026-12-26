<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CentralBackup extends Model
{
    protected $connection = 'super_footwear';

    protected $table = 'central_backups';

    protected $fillable = [
        'central_company_id',
        'backup_reference',
        'backup_name',
        'file_name',
        'file_path',
        'disk',
        'database_name',
        'backup_type',
        'file_size',
        'checksum',
        'status',
        'error_message',
        'started_at',
        'completed_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(
            CentralCompany::class,
            'central_company_id'
        );
    }
}
