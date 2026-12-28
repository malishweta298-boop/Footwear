<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\Company;
use App\Models\Customer;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalePayment;
use App\Models\StockMovement;
use App\Services\InvoiceNumberService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WholesaleSalesController extends Controller
{
    private function companyId(): int
    {
        return (int) auth()->user()->company_id;
    }

    private function branches()
    {
        $query = Branch::where('company_id', $this->companyId())
            ->where('is_active', true);

        if (auth()->user()->branch_id) {
            $query->where('id', auth()->user()->branch_id);
        }

        return $query;
    }

  private function taxPolicy(): string
{
    $policy = DB::table('company_settings')
        ->where('company_id', $this->companyId())
        ->where('setting_group', 'pos')
        ->where('setting_key', 'tax_pricing_policy')
        ->value('setting_value');

    return $policy ?: 'exclusive';
}

    private function wholesalePrice(ProductVariant $variant, string $date): float
    {
        $price = DB::table('product_prices')
            ->join('price_lists', 'price_lists.id', '=', 'product_prices.price_list_id')
            ->where('price_lists.company_id', $this->companyId())
            ->where('price_lists.price_list_type', 'wholesale')
            ->where('price_lists.is_active', true)
            ->where('price_lists.is_default', true)
            ->where('product_prices.product_variant_id', $variant->id)
            ->where('product_prices.is_active', true)
            ->where(function ($q) use ($date) {
                $q->whereNull('product_prices.effective_from')
                    ->orWhereDate('product_prices.effective_from', '<=', $date);
            })
            ->where(function ($q) use ($date) {
                $q->whereNull('product_prices.effective_until')
                    ->orWhereDate('product_prices.effective_until', '>=', $date);
            })
            ->value('product_prices.selling_price');

        if ($price !== null && (float) $price > 0) {
            return (float) $price;
        }

        return (float) ($variant->product->wholesale_selling_price ?? 0);
    }

    public function index()
    {
        $branches = $this->branches()->orderBy('branch_name')->get();

        $customers = Customer::where('company_id', $this->companyId())
            ->where('customer_type', 'wholesale')
            ->where('is_active', true)
            ->orderBy('customer_name')
            ->get();

        return view('wholesale-sales.index', [
            'branches' => $branches,
            'customers' => $customers,
            'taxPricingPolicy' => $this->taxPolicy(),
        ]);
    }

public function categoryLookup(Request $request)
{
    $request->validate([
        'branch_id' => ['required', 'integer'],
    ]);

    $branch = $this->branches()->findOrFail($request->branch_id);

    $categories = Category::where('company_id', $this->companyId())
        ->where('is_active', true)
        ->whereHas('products', function ($query) {
            $query->where('company_id', $this->companyId())
                ->where('is_active', true)
                ->whereHas('variants', function ($variantQuery) {
                    $variantQuery->where('is_active', true);
                });
        })
        ->orderBy('category_name')
        ->get();

    return response()->json($categories->map(function ($category) {
        return [
            'id' => $category->id,
            'name' => $category->category_name,
            'category_name' => $category->category_name,
            'category_code' => $category->category_code,
        ];
    }));
}

    public function productLookup(Request $request)
    {
      $request->validate([
    'branch_id' => ['required', 'integer'],
    'category_id' => ['nullable', 'integer'],
    'q' => ['nullable', 'string', 'max:100'],
]);

$branch = $this->branches()->findOrFail($request->branch_id);

if ($request->filled('category_id')) {
    Category::where('company_id', $this->companyId())
        ->where('is_active', true)
        ->findOrFail($request->category_id);
}

$search = trim($request->q ?? '');

        $variants = ProductVariant::with([
                'product',
                'size',
                'colour',
                'branchStocks' => function ($q) use ($branch) {
                    $q->where('branch_id', $branch->id);
                },
            ])
            ->where('is_active', true)
            ->whereHas('product', function ($q) {
                $q->where('company_id', $this->companyId())
                    ->where('is_active', true);
            })


->when($request->filled('category_id'), function ($query) use ($request) {
    $query->whereHas('product', function ($productQuery) use ($request) {
        $productQuery->where('category_id', $request->category_id);
    });
})
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('sku', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%")
                        ->orWhereHas('product', function ($p) use ($search) {
                            $p->where('product_name', 'like', "%{$search}%")
                                ->orWhere('product_code', 'like', "%{$search}%");
                        });
                });
            })
            ->limit(30)
            ->get();

        $date = now()->toDateString();

        return response()->json($variants->map(function ($variant) use ($date) {
            $name = $variant->product->product_name;

            if ($variant->size || $variant->colour) {
                $name .= ' - '.implode(' / ', array_filter([
                    $variant->size?->size_name,
                    $variant->colour?->colour_name,
                ]));
            }

            return [
                'id' => $variant->id,
                'name' => $name,
                'sku' => $variant->sku,
                'barcode' => $variant->barcode,
                'price' => $this->wholesalePrice($variant, $date),
                'gst_rate' => (float) $variant->product->gst_rate,
                'stock' => (float) ($variant->branchStocks->first()?->quantity ?? 0),
            ];
        }));
    }

    public function checkout(
        Request $request,
        InvoiceNumberService $invoiceNumberService
    ) {
        $validated = $request->validate([
            'branch_id' => ['required', 'integer'],
            'customer_id' => ['required', 'integer'],
            'sale_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:sale_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'bill_discount_type' => ['required', 'in:fixed,percentage'],
            'bill_discount_value' => ['required', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_variant_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.discount_percentage' => ['nullable', 'numeric', 'between:0,100'],
            'payments' => ['nullable', 'array'],
            'payments.*.amount' => ['required', 'numeric', 'gt:0'],
            'payments.*.payment_method' => ['required', 'in:cash,card,upi,bank_transfer'],
            'payments.*.transaction_reference' => ['nullable', 'string', 'max:255'],
        ]);

        $companyId = $this->companyId();

        $branch = $this->branches()->findOrFail($validated['branch_id']);

        $customer = Customer::where('company_id', $companyId)
            ->where('customer_type', 'wholesale')
            ->where('is_active', true)
            ->findOrFail($validated['customer_id']);

        $payments = $validated['payments'] ?? [];
        $date = Carbon::parse($validated['sale_date']);
        $taxPolicy = $this->taxPolicy();

        $company = Company::findOrFail($companyId);
        $isInterState = strtoupper(trim((string) $customer->state))
            !== strtoupper(trim((string) $branch->state));

        $sale = DB::transaction(function () use (
            $validated,
            $branch,
            $customer,
            $payments,
            $date,
            $taxPolicy,
            $isInterState,
            $company,
            $companyId,
            $invoiceNumberService
        ) {
            $prepared = [];
            $subtotal = 0;
            $itemDiscountTotal = 0;
            $discountBaseTotal = 0;
            $taxableTotal = 0;
            $cgstTotal = 0;
            $sgstTotal = 0;
            $igstTotal = 0;

            foreach ($validated['items'] as $row) {
                $variant = ProductVariant::with(['product', 'size', 'colour'])
                    ->where('is_active', true)
                    ->whereHas('product', function ($q) use ($companyId) {
                        $q->where('company_id', $companyId)
                            ->where('is_active', true);
                    })
                    ->findOrFail($row['product_variant_id']);

                $quantity = (float) $row['quantity'];
                $price = $this->wholesalePrice($variant, $date->toDateString());

                if ($price <= 0) {
                    throw ValidationException::withMessages([
                        'items' => "No valid wholesale price is configured for SKU {$variant->sku}.",
                    ]);
                }

                $discountPercentage = (float) ($row['discount_percentage'] ?? 0);
                $gross = round($price * $quantity, 2);
                $itemDiscount = round($gross * $discountPercentage / 100, 2);
                $afterDiscount = round($gross - $itemDiscount, 2);

                $subtotal += $gross;
                $itemDiscountTotal += $itemDiscount;
                $discountBaseTotal += $afterDiscount;

                $prepared[] = [
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'unit_price' => $price,
                    'discount_percentage' => $discountPercentage,
                    'item_discount' => $itemDiscount,
                    'after_item_discount' => $afterDiscount,
                    'gst_rate' => (float) $variant->product->gst_rate,
                ];
            }

            $billDiscountValue = (float) $validated['bill_discount_value'];

            $billDiscount = $validated['bill_discount_type'] === 'percentage'
                ? round($discountBaseTotal * $billDiscountValue / 100, 2)
                : round($billDiscountValue, 2);

            if ($billDiscount > $discountBaseTotal) {
                throw ValidationException::withMessages([
                    'bill_discount_value' => 'Bill discount exceeds the remaining invoice amount.',
                ]);
            }

            $allocated = 0;
            $last = count($prepared) - 1;

            foreach ($prepared as $index => &$item) {
                if ($discountBaseTotal <= 0 || $billDiscount <= 0) {
                    $share = 0;
                } elseif ($index === $last) {
                    $share = round($billDiscount - $allocated, 2);
                } else {
                    $share = round(
                        $billDiscount * $item['after_item_discount'] / $discountBaseTotal,
                        2
                    );
                    $allocated += $share;
                }

                $amount = round($item['after_item_discount'] - $share, 2);
                $rate = $item['gst_rate'];

                if ($taxPolicy === 'inclusive') {
                    $taxable = $rate > 0
                        ? round($amount / (1 + $rate / 100), 2)
                        : $amount;
                    $gst = round($amount - $taxable, 2);
                    $lineTotal = $amount;
                } else {
                    $taxable = $amount;
                    $gst = round($taxable * $rate / 100, 2);
                    $lineTotal = round($taxable + $gst, 2);
                }

                $cgst = $isInterState ? 0 : round($gst / 2, 2);
                $sgst = $isInterState ? 0 : round($gst - $cgst, 2);
                $igst = $isInterState ? $gst : 0;

                $item['bill_discount'] = $share;
                $item['taxable_amount'] = $taxable;
                $item['cgst_amount'] = $cgst;
                $item['sgst_amount'] = $sgst;
                $item['igst_amount'] = $igst;
                $item['total_amount'] = $lineTotal;

                $taxableTotal += $taxable;
                $cgstTotal += $cgst;
                $sgstTotal += $sgst;
                $igstTotal += $igst;
            }
            unset($item);

            $totalDiscount = round($itemDiscountTotal + $billDiscount, 2);
            $grandTotal = round($taxableTotal + $cgstTotal + $sgstTotal + $igstTotal, 2);

            $paid = round(collect($payments)->sum('amount'), 2);

            if ($paid > $grandTotal) {
                throw ValidationException::withMessages([
                    'payments' => 'Payment cannot exceed the invoice total.',
                ]);
            }

            $balance = round($grandTotal - $paid, 2);

            // Check customer credit limit, including opening balance and existing dues.
            if ($balance > 0) {
                $existingDue = (float) Sale::where('company_id', $companyId)
                    ->where('customer_id', $customer->id)
                    ->whereIn('payment_status', ['partial', 'unpaid'])
                    ->sum('balance_amount');

                $creditUsed = (float) $customer->opening_balance
                    + $existingDue
                    + $balance;

                if ((float) $customer->credit_limit <= 0
                    || $creditUsed > (float) $customer->credit_limit) {
                    throw ValidationException::withMessages([
                        'customer_id' => 'This invoice exceeds the customer credit limit.',
                    ]);
                }
            }

            $financialYear = $date->month >= 4
                ? $date->format('Y').'-'.$date->copy()->addYear()->format('Y')
                : $date->copy()->subYear()->format('Y').'-'.$date->format('Y');

            $invoiceNumber = $invoiceNumberService->generate(
                $companyId,
                $branch->id,
                'wholesale_sale',
                $financialYear
            );

            $sale = Sale::create([
                'company_id' => $companyId,
                'branch_id' => $branch->id,
                'customer_id' => $customer->id,
                'invoice_number' => $invoiceNumber,
                'sale_type' => 'wholesale',
                'sale_date' => $date->toDateString(),
                'due_date' => $validated['due_date'] ?? null,
                'status' => 'completed',
                'payment_status' => $balance <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'unpaid'),
                'subtotal' => round($subtotal, 2),
                'discount_amount' => $totalDiscount,
                'taxable_amount' => round($taxableTotal, 2),
                'cgst_amount' => round($cgstTotal, 2),
                'sgst_amount' => round($sgstTotal, 2),
                'igst_amount' => round($igstTotal, 2),
                'other_charges' => 0,
                'round_off' => 0,
                'grand_total' => $grandTotal,
                'paid_amount' => $paid,
                'balance_amount' => $balance,
                'billing_address' => $customer->billing_address,
                'shipping_address' => $customer->shipping_address,
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
                'posted_by' => auth()->id(),
                'posted_at' => now(),
            ]);

            foreach ($prepared as $item) {
                $variant = $item['variant'];

                $stock = BranchStock::where('branch_id', $branch->id)
                    ->where('product_variant_id', $variant->id)
                    ->lockForUpdate()
                    ->first();

                if (!$stock || (float) $stock->quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for SKU {$variant->sku}.",
                    ]);
                }

                $stock->quantity = round(
                    (float) $stock->quantity - $item['quantity'],
                    3
                );
                $stock->save();

                $productName = $variant->product->product_name;

                if ($variant->size || $variant->colour) {
                    $productName .= ' - '.implode(' / ', array_filter([
                        $variant->size?->size_name,
                        $variant->colour?->colour_name,
                    ]));
                }

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $productName,
                    'sku' => $variant->sku,
                    'hsn_code' => $variant->product->hsnCode?->hsn_code,
                    'barcode' => $variant->barcode ?: ($variant->sku ?: 'VAR-'.$variant->id),
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'discount_percentage' => $item['discount_percentage'],
                    'discount_amount' => round($item['item_discount'] + $item['bill_discount'], 2),
                    'taxable_amount' => $item['taxable_amount'],
                    'gst_rate' => $item['gst_rate'],
                    'cgst_amount' => $item['cgst_amount'],
                    'sgst_amount' => $item['sgst_amount'],
                    'igst_amount' => $item['igst_amount'],
                    'total_amount' => $item['total_amount'],
                    'unit_cost' => $variant->purchase_price,
                ]);

                StockMovement::create([
                    'branch_id' => $branch->id,
                    'product_variant_id' => $variant->id,
                    'movement_type' => 'sale',
                    'reference_type' => Sale::class,
                    'reference_id' => $sale->id,
                    'quantity_in' => 0,
                    'quantity_out' => $item['quantity'],
                    'balance_after' => $stock->quantity,
                    'unit_cost' => $variant->purchase_price,
                    'remarks' => 'Wholesale sale '.$sale->invoice_number,
                    'created_by' => auth()->id(),
                ]);
            }

            foreach ($payments as $payment) {
                SalePayment::create([
                    'sale_id' => $sale->id,
                    'payment_number' => 'WP-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)),
                    'payment_date' => $date->toDateString(),
                    'amount' => $payment['amount'],
                    'payment_method' => $payment['payment_method'],
                    'transaction_reference' => $payment['transaction_reference'] ?? null,
                    'received_by' => auth()->id(),
                ]);
            }

            return $sale;
        });

        return redirect()
            ->route('wholesale-sales.invoice', $sale->id)
            ->with('success', 'Wholesale invoice created successfully.');
    }

    public function invoice(Sale $sale)
    {
        abort_unless(
            $sale->company_id === $this->companyId()
            && $sale->sale_type === 'wholesale'
            && $this->branches()->whereKey($sale->branch_id)->exists(),
            404
        );

        $sale->load([
            'company',
            'branch',
            'customer',
            'items',
            'payments',
            'createdBy',
        ]);

        return view('wholesale-sales.invoice', compact('sale'));
    }
}
