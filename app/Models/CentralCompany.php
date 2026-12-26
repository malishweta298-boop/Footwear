<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CentralCompany extends Model
{
    use SoftDeletes;

    protected $connection = 'super_footwear';

    protected $table = 'central_companies';

    protected $fillable = [
        'company_name',
        'company_code',
        'contact_person',
        'email',
        'phone',
        'database_host',
        'database_port',
        'database_name',
        'database_username',
        'database_password',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'database_password' => 'encrypted',
            'database_port' => 'integer',
        ];
    }

    protected $hidden = [
        'database_password',
    ];
}