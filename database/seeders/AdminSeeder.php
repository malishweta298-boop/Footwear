<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed the default company, super admin role, and administrator account.
     */
    public function run(): void
    {
        $email = 'admin@zapcodex.com';
        $password = 'Admin@123';

        DB::transaction(function () use ($email, $password): void {
            $company = Company::where('is_active', true)->orderBy('id')->first();

            if (! $company) {
                $company = Company::firstOrCreate(
                    ['company_code' => 'ZAP001'],
                    [
                        'name' => 'ZAPCODEX Footwear',
                        'email' => $email,
                        'is_active' => true,
                    ]
                );
            }

            $role = Role::firstOrCreate(
                [
                    'company_id' => $company->id,
                    'role_code' => 'SUPER_ADMIN',
                ],
                [
                    'role_name' => 'Super Admin',
                    'description' => 'Initial company administrator.',
                    'is_system_role' => true,
                    'is_active' => true,
                ]
            );

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'company_id' => $company->id,
                    'branch_id' => null,
                    'name' => 'Super Admin',
                    'password' => Hash::make($password),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );

            $user->roles()->syncWithoutDetaching([
                $role->id => [
                    'branch_id' => null,
                    'assigned_by' => null,
                ],
            ]);
        });

        $this->command?->info('Admin user seeded successfully.');
        $this->command?->line('Email: '.$email);
        $this->command?->line('Password: '.$password);
    }
}
