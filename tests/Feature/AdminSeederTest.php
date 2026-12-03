<?php

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('admin seeder creates an active company, super admin role, and admin user', function (): void {
    $this->seed(AdminSeeder::class);

    $company = Company::where('company_code', 'ZAP001')->first();
    $role = Role::where('role_code', 'SUPER_ADMIN')->first();
    $user = User::where('email', 'admin@zapcodex.com')->first();

    expect($company)->not->toBeNull()
        ->and($company->is_active)->toBeTrue()
        ->and($role)->not->toBeNull()
        ->and((int) $role->company_id)->toBe($company->id)
        ->and($role->is_system_role)->toBeTrue()
        ->and($role->is_active)->toBeTrue()
        ->and($user)->not->toBeNull()
        ->and((int) $user->company_id)->toBe($company->id)
        ->and($user->branch_id)->toBeNull()
        ->and($user->is_active)->toBeTrue()
        ->and($user->roles->pluck('role_code')->all())->toBe(['SUPER_ADMIN']);
});

test('admin seeder is idempotent when run multiple times', function (): void {
    $this->seed(AdminSeeder::class);
    $this->seed(AdminSeeder::class);

    expect(Company::count())->toBe(1)
        ->and(Role::count())->toBe(1)
        ->and(User::count())->toBe(1)
        ->and(DB::table('user_roles')->count())->toBe(1);
});

test('seeded admin user can log in and view dashboard', function (): void {
    $this->seed(AdminSeeder::class);

    $response = $this->post(route('login.submit'), [
        'email' => 'admin@zapcodex.com',
        'password' => 'Admin@123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
});
