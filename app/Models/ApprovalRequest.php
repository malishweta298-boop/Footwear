<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalRequest extends Model
{
    protected $fillable = [
        'company_id',
        'branch_id',
        'requested_by',
        'reviewed_by',
        'module_name',
        'action_name',
        'reason',
        'request_data',
        'status',
        'review_remarks',
        'reviewed_at',
    ];

    protected $casts = [
        'request_data' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
