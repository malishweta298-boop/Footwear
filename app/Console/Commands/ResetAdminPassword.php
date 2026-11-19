<?php
namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class ResetAdminPassword extends Command
{
    protected $signature = 'app:reset-admin-password';

    protected $description = 'Reset the administrator password';

    public function handle(): int
    {
        $email = $this->ask('Administrator email');

        $user = User::where('email', $email)
            ->whereHas('roles', function ($query) {
                $query->where('role_code', 'SUPER_ADMIN');
            })
            ->first();

        if (!$user) {
            $this->error('Super Admin account not found.');

            return self::FAILURE;
        }

        $password = $this->secret('Enter new password');

        if (!$password || strlen($password) < 8) {
            $this->error('Password must contain at least 8 characters.');

            return self::FAILURE;
        }

        $user->update([
            'password' => Hash::make($password),
            'is_active' => true,
        ]);

        $this->info('Administrator password reset successfully.');
        $this->info('Administrator account is active.');

        return self::SUCCESS;
    }
}
