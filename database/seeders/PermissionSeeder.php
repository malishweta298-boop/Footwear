<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'Dashboard' => ['View'],

            'User Management' => [
                'View', 'Create', 'Edit', 'Delete', 'Assign Roles',
            ],

            'Roles & Permissions' => [
                'View', 'Create', 'Edit', 'Delete', 'Manage Permissions',
            ],

            'Branches' => [
                'View', 'Create', 'Edit', 'Delete',
            ],

            'Products' => [
                'View', 'Create', 'Edit', 'Delete',
            ],

            'Inventory' => [
                'View', 'Add Stock', 'Remove Stock', 'Correct Stock',
                'Transfer Stock', 'Manage Minimum Stock',
            ],

            'Stock Adjustments' => [
                'View', 'Create', 'Approve', 'Reject',
            ],

            'Purchases' => [
                'View', 'Create', 'Edit', 'Delete', 'Receive Stock',
            ],

            'Purchase Returns' => [
                'View', 'Create', 'Approve',
            ],

            'Suppliers' => [
                'View', 'Create', 'Edit', 'Delete',
            ],

            'Retail POS' => [
                'View', 'Create Sale', 'Apply Discount',
                'Accept Payment', 'Cancel Sale',
            ],

            'Wholesale Sales' => [
                'View', 'Create', 'Edit', 'Cancel',
            ],

            'Customers' => [
                'View', 'Create', 'Edit', 'Delete',
                'Manage Payments',
            ],

            'Sales Returns' => [
                'View', 'Create', 'Approve',
            ],

            'Expenses' => [
                'View', 'Create', 'Edit', 'Delete', 'Approve',
            ],

            'Approval Requests' => [
                'View', 'Approve', 'Reject',
            ],

            'Reports' => [
                'View', 'Export', 'Print',
            ],

            'Company Settings' => [
                'View', 'Edit',
            ],

            'Activity Logs' => [
                'View',
            ],

            'Backup Management' => [
    'View',
    'Create',
    'Delete',
    'Restore',
],

'Backup Settings' => [
    'Edit',
],

            'Login History' => [
                'View',
            ],
        ];

        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $code = strtoupper(
                    preg_replace(
                        '/[^A-Za-z0-9]+/',
                        '_',
                        $module . '_' . $action
                    )
                );

                DB::table('permissions')->updateOrInsert(
                    ['permission_code' => $code],
                    [
                        'module_name' => $module,
                        'permission_name' => $action,
                        'description' => $action . ' access for ' . $module,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
