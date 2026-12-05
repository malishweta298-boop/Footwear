<?php

namespace App\Observers;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Colour;
use App\Models\Customer;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\Role;
use App\Models\Sale;
use App\Models\SalePayment;
use App\Models\Size;
use App\Models\StockAdjustment;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\Unit;
use App\Models\User;
use App\Models\Company;
use App\Services\ActivityLogger;
use Illuminate\Database\Eloquent\Model;

class ActivityObserver
{
    private array $modules = [
        Branch::class => 'Branches',
        BranchStock::class => 'Inventory',
        Brand::class => 'Brands',
        Category::class => 'Categories',
        Colour::class => 'Colours',
        Customer::class => 'Customers',
        Purchase::class => 'Purchases',
        PurchaseReturn::class => 'Purchase Returns',
        Role::class => 'Roles & Permissions',
        Sale::class => 'Sales',
        SalePayment::class => 'Sales Payments',
        Size::class => 'Sizes',
        StockAdjustment::class => 'Stock Adjustments',
        StockMovement::class => 'Stock Movements',
        StockTransfer::class => 'Stock Transfers',
        Supplier::class => 'Suppliers',
        SupplierPayment::class => 'Supplier Payments',
        Unit::class => 'Units',
        User::class => 'Staff',
        Company::class => 'Company Settings',
    ];

    private array $hiddenFields = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    public function created(Model $model): void
    {
        $this->record($model, 'Created', [], $this->safeValues($model->getAttributes()));
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $oldValues = [];

        foreach (array_keys($changes) as $field) {
            if (in_array($field, $this->hiddenFields, true)) {
                continue;
            }

            $oldValues[$field] = $model->getRawOriginal($field);
        }

        $this->record(
            $model,
            'Updated',
            $oldValues,
            $this->safeValues($changes)
        );
    }

    public function deleted(Model $model): void
    {
        $this->record(
            $model,
            'Deleted',
            $this->safeValues($model->getAttributes()),
            []
        );
    }

    private function record(
        Model $model,
        string $action,
        array $oldValues,
        array $newValues
    ): void {
        $module = $this->modules[get_class($model)] ?? null;

        if (! $module) {
            return;
        }

        $label = $this->identify($model);

        app(ActivityLogger::class)->log(
            $module,
            $action,
            $label.' '.$action.' successfully.',
            $model,
            $oldValues,
            $newValues
        );
    }

    private function safeValues(array $values): array
    {
        return array_diff_key(
            $values,
            array_flip($this->hiddenFields)
        );
    }

    private function identify(Model $model): string
    {
        foreach ([
            'product_name',
            'brand_name',
            'name',
            'branch_name',
            'customer_name',
            'supplier_name',
            'invoice_number',
            'purchase_number',
            'transfer_number',
            'adjustment_number',
            'code',
            'sku',
        ] as $field) {
            $value = $model->getAttribute($field);

            if (filled($value)) {
                return class_basename($model).' '.$value;
            }
        }

        return class_basename($model).' #'.$model->getKey();
    }
}
