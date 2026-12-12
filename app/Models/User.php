<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'company_id',
        'branch_id',
        'name',
        'email',
        'password',
        'is_active',
    ];

   
protected $hidden = [
    'password',
    'remember_token',
    'two_factor_secret',
    'two_factor_recovery_codes',
];

protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'two_factor_secret' => 'encrypted',
        'two_factor_recovery_codes' => 'encrypted:array',
        'two_factor_confirmed_at' => 'datetime',
    ];
}


    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')
            ->withPivot('branch_id', 'assigned_by')
            ->withTimestamps();
    }

    /**
     * Check whether the user has a specific permission.
     */
    public function hasPermission(string $permissionCode): bool
    {
        if (!$this->exists || !$this->company_id || !$this->is_active) {
            return false;
        }

        $assignedRoles = $this->roles()
            ->where('roles.company_id', $this->company_id)
            ->where('roles.is_active', true)
            ->with('permissions')
            ->get();

        foreach ($assignedRoles as $role) {

            // Super Admin has complete access.
            if (strtoupper($role->role_code) === 'SUPER_ADMIN') {
                return true;
            }

            // Check branch-specific role assignment.
            $assignedBranchId = $role->pivot->branch_id;

            if (
                $assignedBranchId !== null &&
                (int) $assignedBranchId !== (int) $this->branch_id
            ) {
                continue;
            }

            // Check permissions assigned to this role.
            if (
                $role->permissions->contains(
                    'permission_code',
                    $permissionCode
                )
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check whether the user has at least one permission.
     */
    public function hasAnyPermission(array $permissionCodes): bool
    {
        foreach ($permissionCodes as $permissionCode) {
            if ($this->hasPermission($permissionCode)) {
                return true;
            }
        }

        return false;
    }
}
