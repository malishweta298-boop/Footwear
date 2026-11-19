<?php
namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreateInitialAdmin extends Command
{
    protected $signature = 'app:create-initial-admin';

    protected $description = 'Create the initial company administrator account';

    public function handle(): int
    {
        if (User::exists()) {
            $this->error('A user account already exists.');

            return self::FAILURE;
        }

        $company = Company::where('is_active', true)->orderBy('id')->first();

        if (!$company) {
            $this->error('No active company found.');

            return self::FAILURE;
        }

        $name = $this->ask('Administrator name');
        $email = $this->ask('Administrator email');
        $password = $this->secret('Administrator password');

        if (
            !$name ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !$password ||
            strlen($password) < 8
        ) {
            $this->error('Enter a valid name, email and password of at least 8 characters.');

            return self::FAILURE;
        }

        try {
            DB::transaction(function () use ($company, $name, $email, $password) {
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

                $user = User::create([
                    'company_id' => $company->id,
                    'branch_id' => null,
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make($password),
                    'is_active' => true,
                ]);

                $user->roles()->attach($role->id, [
                    'branch_id' => null,
                    'assigned_by' => null,
                ]);
            });

            $this->info('Initial administrator created successfully.');
            $this->line('Company: ' . $company->name);
            $this->line('Email: ' . $email);
            $this->line('Role: Super Admin');

            return self::SUCCESS;

        } catch (\Throwable $exception) {
            $this->error('Administrator creation failed: ' . $exception->getMessage());

            return self::FAILURE;
        }
    }
}
