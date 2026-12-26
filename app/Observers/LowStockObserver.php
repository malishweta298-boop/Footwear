<?php

namespace App\Observers;

use App\Models\BranchStock;
use App\Models\User;
use Illuminate\Notifications\Notification;

class LowStockObserver
{
    public function created(BranchStock $stock): void
    {
        $this->checkLowStock($stock);
    }

    public function updated(BranchStock $stock): void
    {
        $this->checkLowStock($stock);
    }

    private function checkLowStock(BranchStock $stock): void
    {
        $available = (float) $stock->quantity
            - (float) $stock->reserved_quantity;

        $minimum = (float) $stock->minimum_stock;

        if ($minimum <= 0 || $available > $minimum) {
            return;
        }

        $variant = $stock->productVariant;
        $product = $variant?->product;
        $branch = $stock->branch;

        if (!$variant || !$product || !$branch) {
            return;
        }

        // Company Super Admin receives alerts for every branch.
        $admins = User::query()
            ->where('company_id', $branch->company_id)
            ->where('is_active', true)
            ->whereHas('roles', function ($query) {
                $query->where('role_code', 'SUPER_ADMIN')
                    ->where('is_active', true);
            })
            ->get();

        // Branch Manager receives alerts only for their branch.
        $managers = User::query()
            ->where('company_id', $branch->company_id)
            ->where('branch_id', $branch->id)
            ->where('is_active', true)
            ->whereHas('roles', function ($query) {
                $query->where('role_code', 'BRANCH_MANAGER')
                    ->where('is_active', true);
            })
            ->get();

        $recipients = $admins->merge($managers)->unique('id');

        foreach ($recipients as $recipient) {

            $exists = $recipient->notifications()
                ->whereNull('read_at')
                ->where('data->type', 'low_stock')
                ->where('data->stock_id', $stock->id)
                ->exists();

            if ($exists) {
                continue;
            }

            $recipient->notify(new class(
                $stock,
                $product,
                $variant,
                $branch,
                $available,
                $minimum
            ) extends Notification {

                public function __construct(
                    private $stock,
                    private $product,
                    private $variant,
                    private $branch,
                    private $available,
                    private $minimum
                ) {}

                public function via($notifiable): array
                {
                    return ['database'];
                }

                public function toDatabase($notifiable): array
                {
                    return [
                        'type' => 'low_stock',
                        'stock_id' => $this->stock->id,
                        'title' => 'Low Stock Alert',
                        'message' => $this->product->product_name
                            . ' (' . $this->variant->sku . ') at '
                            . $this->branch->branch_name
                            . ' has available stock of '
                            . $this->available
                            . '. Minimum required: '
                            . $this->minimum . '.',
                    ];
                }
            });
        }
    }
}
