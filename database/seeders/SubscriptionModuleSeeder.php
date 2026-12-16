<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionModule;

class SubscriptionModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            ['module_name' => 'Dashboard', 'module_code' => 'DASHBOARD', 'description' => 'Company dashboard and business overview'],
            ['module_name' => 'User Management', 'module_code' => 'USER_MANAGEMENT', 'description' => 'Manage company users'],
            ['module_name' => 'Roles & Permissions', 'module_code' => 'ROLES_PERMISSIONS', 'description' => 'Manage roles and access permissions'],
            ['module_name' => 'Branch Management', 'module_code' => 'BRANCH_MANAGEMENT', 'description' => 'Manage company branches'],
            ['module_name' => 'Product Management', 'module_code' => 'PRODUCT_MANAGEMENT', 'description' => 'Manage products and categories'],
            ['module_name' => 'Supplier Management', 'module_code' => 'SUPPLIER_MANAGEMENT', 'description' => 'Manage suppliers'],
            ['module_name' => 'Purchases', 'module_code' => 'PURCHASES', 'description' => 'Manage purchase transactions'],
            ['module_name' => 'Purchase Returns', 'module_code' => 'PURCHASE_RETURNS', 'description' => 'Manage purchase returns'],
            ['module_name' => 'Inventory', 'module_code' => 'INVENTORY', 'description' => 'Manage stock and inventory'],
            ['module_name' => 'Stock Transfers', 'module_code' => 'STOCK_TRANSFERS', 'description' => 'Transfer stock between branches'],
            ['module_name' => 'Retail Sales', 'module_code' => 'RETAIL_SALES', 'description' => 'Manage retail sales'],
            ['module_name' => 'Wholesale Sales', 'module_code' => 'WHOLESALE_SALES', 'description' => 'Manage wholesale sales'],
            ['module_name' => 'Sales Returns', 'module_code' => 'SALES_RETURNS', 'description' => 'Manage sales returns'],
            ['module_name' => 'Expenses', 'module_code' => 'EXPENSES', 'description' => 'Manage business expenses'],
            ['module_name' => 'Accounting', 'module_code' => 'ACCOUNTING', 'description' => 'Manage financial records'],
            ['module_name' => 'Bank Accounts', 'module_code' => 'BANK_ACCOUNTS', 'description' => 'Manage company bank accounts'],
            ['module_name' => 'Reports', 'module_code' => 'REPORTS', 'description' => 'Access business reports'],
            ['module_name' => 'Activity Logs', 'module_code' => 'ACTIVITY_LOGS', 'description' => 'View system activity logs'],
        ];

        foreach ($modules as $module) {
            SubscriptionModule::updateOrCreate(
                ['module_code' => $module['module_code']],
                array_merge($module, ['is_active' => true])
            );
        }
    }
}
