<?php

namespace App\Services\SuperAdmin;

use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PDO;
use RuntimeException;
use Throwable;

class TenantProvisioningService
{
    public function provision(
        array $data,
        ?callable $afterProvision = null
    ): array {
        // Read tenant database credentials from platform configuration.
        $mysql = config('database.connections.mysql');

        $databaseHost = $mysql['host'] ?? '127.0.0.1';
        $databasePort = $mysql['port'] ?? 3306;
        $databaseUsername = $mysql['username'] ?? 'root';
        $databasePassword = $mysql['password'] ?? '';

        // Generate a unique database name from the company code.
        $companyCode = preg_replace(
            '/[^A-Za-z0-9_]/',
            '_',
            $data['company_code']
        );

        $databasePrefix = 'zap_' . Str::lower($companyCode);
        $databasePrefix = substr($databasePrefix, 0, 48);

        $connectionName = 'tenant_provisioning';
        $databaseCreated = false;
        $databaseName = null;
        $originalDefault = Config::get('database.default');

        try {
            // Connect to MySQL without selecting a database.
            $pdo = new PDO(
                'mysql:host=' . $databaseHost
                . ';port=' . $databasePort
                . ';charset=utf8mb4',
                $databaseUsername,
                $databasePassword,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_TIMEOUT => 5,
                ]
            );

            // Generate a name that does not already exist.
            for ($attempt = 0; $attempt < 10; $attempt++) {
                $candidate = $databasePrefix . '_'
                    . Str::lower(Str::random(6));

                $check = $pdo->prepare(
                    'SELECT SCHEMA_NAME
                     FROM INFORMATION_SCHEMA.SCHEMATA
                     WHERE SCHEMA_NAME = ?'
                );

                $check->execute([$candidate]);

                if (!$check->fetchColumn()) {
                    $databaseName = $candidate;
                    break;
                }
            }

            if (!$databaseName) {
                throw new RuntimeException(
                    'Unable to generate a unique tenant database name.'
                );
            }

            // Create the new tenant database.
            $pdo->exec(
                'CREATE DATABASE `' . $databaseName . '`
                 CHARACTER SET utf8mb4
                 COLLATE utf8mb4_unicode_ci'
            );

            $databaseCreated = true;
            $pdo = null;

            // Configure the temporary tenant connection.
            Config::set("database.connections.{$connectionName}", [
                'driver' => 'mysql',
                'host' => $databaseHost,
                'port' => $databasePort,
                'database' => $databaseName,
                'username' => $databaseUsername,
                'password' => $databasePassword,
                'unix_socket' => '',
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'prefix_indexes' => true,
                'strict' => true,
                'engine' => null,
                'options' => [],
            ]);

            DB::purge($connectionName);

            // Install the operational database tables.
            $exitCode = Artisan::call('migrate', [
                '--database' => $connectionName,
                '--path' => 'database/migrations',
                '--force' => true,
            ]);

            if ($exitCode !== 0) {
                throw new RuntimeException(
                    'Company database migrations failed: ' . Artisan::output()
                );
            }

            // Make the tenant the default for permission seeding.
            Config::set('database.default', $connectionName);
            DB::purge($connectionName);

            app(PermissionSeeder::class)->run();

            // Create the initial tenant records.
            $result = DB::connection($connectionName)->transaction(
                function () use ($data, $connectionName, $databaseName) {

                    $db = DB::connection($connectionName);
                    $now = now();

                    $isActive = ($data['status'] ?? 'active') === 'active';

                    $companyId = $db->table('companies')->insertGetId([
                        'name' => $data['company_name'],
                        'company_code' => $data['company_code'],
                        'email' => $data['email'] ?? null,
                        'phone' => $data['phone'] ?? null,
                        'gst_number' => $data['gst_number'] ?? null,
                        'pan_number' => $data['pan_number'] ?? null,
                        'address' => $data['address'] ?? null,
                        'city' => $data['city'] ?? null,
                        'state' => $data['state'] ?? null,
                        'pincode' => $data['pincode'] ?? null,
                        'is_active' => $isActive,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    $branchId = $db->table('branches')->insertGetId([
                        'company_id' => $companyId,
                        'branch_name' => $data['branch_name'],
                        'branch_code' => $data['branch_code'],
                        'address' => $data['branch_address'] ?? null,
                        'phone' => $data['branch_phone'] ?? null,
                        'is_main_branch' => true,
                        'is_active' => $isActive,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    $roleId = $db->table('roles')->insertGetId([
                        'company_id' => $companyId,
                        'role_name' => 'Company Admin',
                        'role_code' => 'COMPANY_ADMIN',
                        'description' => 'Main administrator of this company.',
                        'is_system_role' => true,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    $permissions = $db->table('permissions')->pluck('id');

                    foreach ($permissions as $permissionId) {
                        $db->table('role_permissions')->insert([
                            'role_id' => $roleId,
                            'permission_id' => $permissionId,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    $adminId = $db->table('users')->insertGetId([
                        'company_id' => $companyId,
                        'branch_id' => $branchId,
                        'name' => $data['admin_name'],
                        'email' => $data['admin_email'],
                        'password' => Hash::make($data['admin_password']),
                        'email_verified_at' => $now,
                        'is_active' => $isActive,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    $db->table('user_roles')->insert([
                        'user_id' => $adminId,
                        'role_id' => $roleId,
                        'branch_id' => $branchId,
                        'assigned_by' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    return [
                        'company_id' => $companyId,
                        'branch_id' => $branchId,
                        'admin_user_id' => $adminId,
                        'database_name' => $databaseName,
                    ];
                }
            );

            // Supply connection details to the central registry callback.
            $result['database_host'] = $databaseHost;
            $result['database_port'] = $databasePort;
            $result['database_username'] = $databaseUsername;
            $result['database_password'] = $databasePassword;

            if ($afterProvision !== null) {
                $afterProvision($result);
            }

            return $result;

        } catch (Throwable $exception) {

            DB::purge($connectionName);

            // Drop only the database created by this operation.
            if ($databaseCreated && $databaseName) {
                try {
                    $cleanup = new PDO(
                        'mysql:host=' . $databaseHost
                        . ';port=' . $databasePort
                        . ';charset=utf8mb4',
                        $databaseUsername,
                        $databasePassword,
                        [
                            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                            PDO::ATTR_TIMEOUT => 5,
                        ]
                    );

                    $cleanup->exec(
                        'DROP DATABASE IF EXISTS `' . $databaseName . '`'
                    );

                } catch (Throwable $cleanupError) {
                    report($cleanupError);
                }
            }

            throw $exception;

        } finally {
            Config::set('database.default', $originalDefault);
            DB::purge($connectionName);
        }
    }
}
