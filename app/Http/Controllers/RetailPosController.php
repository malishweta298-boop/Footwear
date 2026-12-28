<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Support\Facades\URL;
use App\Models\BranchStock;
use App\Models\Category;
use App\Models\Company;
use App\Models\Customer;
use App\Models\ProductVariant;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\SalePayment;
use App\Models\StockMovement;
use App\Services\InvoiceNumberService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RetailPosController extends Controller
{
    private function companyId(): int
    {
        $companyId = auth()->user()->company_id;

        abort_unless($companyId, 403, 'Company access is required.');

        return (int) $companyId;
    }

    private function branchQuery()
    {
        $query = Branch::query()
            ->where('company_id', $this->companyId())
            ->where('is_active', true);

        if (auth()->user()->branch_id) {
            $query->where('id', auth()->user()->branch_id);
        }

        return $query;
    }

    private function authorizedBranch(int $branchId): Branch
    {
        $branch = $this->branchQuery()
            ->whereKey($branchId)
            ->first();

        abort_unless($branch, 403, 'You do not have access to this branch.');

        return $branch;
    }

    private function taxPricingPolicy(): string
    {
        $policy = DB::table('company_settings')
            ->where('company_id', $this->companyId())
            ->where('setting_group', 'pos')
            ->where('setting_key', 'tax_pricing_policy')
            ->value('setting_value');

        return $policy === 'inclusive' ? 'inclusive' : 'exclusive';
    }

    public function index()
    {
        $companyId = $this->companyId();

        $branches = $this->branchQuery()
            ->orderBy('branch_name')
            ->get();

        $customers = Customer::query()
            ->where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('customer_name')
            ->get();

        $categories = Category::query()
            ->where('company_id', $companyId)
            ->where('is_active', true)
            ->orderBy('category_name')
            ->get();

        return view('retail-pos.index', [
            'branches' => $branches,
            'customers' => $customers,
            'categories' => $categories,
            'selectedBranchId' => auth()->user()->branch_id
                ?? $branches->first()?->id,
            'taxPricingPolicy' => $this->taxPricingPolicy(),
        ]);
    }

    public function productLookup(Request $request)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer'],
            'branch_id' => ['required', 'integer'],
        ]);

        $search = trim($validated['q'] ?? '');
        $categoryId = $validated['category_id'] ?? null;

        $branch = $this->authorizedBranch((int) $validated['branch_id']);

        $variants = ProductVariant::query()
            ->with([
                'product',
                'size',
                'colour',
                'branchStocks' => function ($query) use ($branch) {
                    $query->where('branch_id', $branch->id);
                },
            ])
            ->where('is_active', true)
            ->whereHas('product', function ($query) use ($categoryId) {
                $query->where('company_id', $this->companyId())
                    ->where('is_active', true);

                if ($categoryId) {
                    $query->where('category_id', $categoryId);
                }
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('product', function ($productQuery) use ($search) {
                        $productQuery
                            ->where('product_name', 'like', "%{$search}%")
                            ->orWhere('product_code', 'like', "%{$search}%");
                    })
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('barcode', $search);
                });
            })
            ->orderBy('id')
            ->limit(100)
            ->get();

        $results = $variants->map(function ($variant) {
            $stock = $variant->branchStocks->first();

            return [
                'id' => $variant->id,
                'product_name' => $variant->product->product_name,
                'product_code' => $variant->product->product_code,
                'image' => $variant->product->image,
                'sku' => $variant->sku,
                'barcode' => $variant->barcode,
                'size' => $variant->size?->size_name,
                'colour' => $variant->colour?->colour_name,
                'selling_price' => (float) $variant->selling_price,
                'mrp' => (float) $variant->mrp,
                'gst_rate' => (float) $variant->product->gst_rate,
                'available_stock' => (float) ($stock?->quantity ?? 0),
            ];
        });

        return response()->json($results);
    }

    /**
     * Complete a retail sale with item-wise and bill-wise discounts.
     */
    public function checkout(
        Request $request,
        InvoiceNumberService $invoiceNumberService
    ) {
        $validated = $request->validate([
            'branch_id' => ['required', 'integer'],
            'customer_id' => ['nullable', 'integer'],
            'sale_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],

            'bill_discount_type' => [
                'required',
                'in:percentage,fixed',
            ],
            'bill_discount_value' => [
                'required',
                'numeric',
                'min:0',
            ],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_variant_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.discount_percentage' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
            ],

            'payments' => ['nullable', 'array'],
            'payments.*.amount' => ['required', 'numeric', 'gt:0'],
            'payments.*.payment_method' => [
                'required',
                'in:cash,card,upi,bank_transfer',
            ],
            'payments.*.transaction_reference' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $companyId = $this->companyId();

        $branch = $this->authorizedBranch(
            (int) $validated['branch_id']
        );

        $customer = null;

        if (! empty($validated['customer_id'])) {
            $customer = Customer::query()
                ->where('company_id', $companyId)
                ->where('is_active', true)
                ->findOrFail($validated['customer_id']);
        }

        $company = Company::query()->findOrFail($companyId);

        $destinationState = $customer?->state ?: $company->state;

        $isInterState = strtoupper(trim((string) $branch->state))
            !== strtoupper(trim((string) $destinationState));

        $payments = $validated['payments'] ?? [];
        $taxPricingPolicy = $this->taxPricingPolicy();

        return DB::transaction(function () use (
            $validated,
            $companyId,
            $branch,
            $customer,
            $isInterState,
            $payments,
            $invoiceNumberService,
            $taxPricingPolicy
        ) {
            $subtotal = 0;
            $itemDiscountTotal = 0;
            $taxableTotal = 0;
            $cgstTotal = 0;
            $sgstTotal = 0;
            $igstTotal = 0;

            $preparedItems = [];
            $discountBases = [];
            $discountBaseTotal = 0;

            /*
             * First pass:
             * Calculate each item's subtotal and item-wise discount.
             */
            foreach ($validated['items'] as $item) {
                $variant = ProductVariant::query()
                    ->with(['product', 'size', 'colour'])
                    ->where('is_active', true)
                    ->whereHas('product', function ($query) use ($companyId) {
                        $query->where('company_id', $companyId)
                            ->where('is_active', true);
                    })
                    ->lockForUpdate()
                    ->findOrFail($item['product_variant_id']);

                $quantity = (float) $item['quantity'];
                $unitPrice = (float) $variant->selling_price;

                $discountPercentage = (float) (
                    $item['discount_percentage'] ?? 0
                );

                $lineSubtotal = round($quantity * $unitPrice, 2);

                $lineDiscount = round(
                    $lineSubtotal * $discountPercentage / 100,
                    2
                );

                $afterItemDiscount = round(
                    $lineSubtotal - $lineDiscount,
                    2
                );

                $subtotal += $lineSubtotal;
                $itemDiscountTotal += $lineDiscount;

                $discountBaseTotal += $afterItemDiscount;

                $preparedItems[] = [
                    'variant' => $variant,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount_percentage' => $discountPercentage,
                    'item_discount' => $lineDiscount,
                    'after_item_discount' => $afterItemDiscount,
                    'gst_rate' => (float) $variant->product->gst_rate,
                ];
            }

            $subtotal = round($subtotal, 2);
            $itemDiscountTotal = round($itemDiscountTotal, 2);
            $discountBaseTotal = round($discountBaseTotal, 2);

            /*
             * Calculate bill-wise discount.
             * Fixed discount is an amount in rupees.
             * Percentage discount is a percentage of the amount
             * remaining after item-wise discounts.
             */
            $billDiscountType = $validated['bill_discount_type'];
            $billDiscountValue = (float) $validated['bill_discount_value'];

            if ($billDiscountType === 'percentage' && $billDiscountValue > 100) {
                throw ValidationException::withMessages([
                    'bill_discount_value' => 'Bill discount percentage cannot exceed 100%.',
                ]);
            }

            if ($billDiscountType === 'percentage') {
                $billDiscountAmount = round(
                    $discountBaseTotal * $billDiscountValue / 100,
                    2
                );
            } else {
                $billDiscountAmount = round($billDiscountValue, 2);
            }

            if ($billDiscountAmount > $discountBaseTotal) {
                throw ValidationException::withMessages([
                    'bill_discount_value' => 'Bill discount cannot exceed the amount remaining after item discounts.',
                ]);
            }

            /*
             * Second pass:
             * Distribute bill discount proportionally across items.
             * This ensures GST is calculated on the discounted amount.
             */
            $allocatedBillDiscount = 0;
            $lastItemIndex = count($preparedItems) - 1;

            foreach ($preparedItems as $index => &$item) {
                if ($discountBaseTotal <= 0 || $billDiscountAmount <= 0) {
                    $billDiscountForItem = 0;
                } elseif ($index === $lastItemIndex) {
                    // Assign rounding remainder to the final item.
                    $billDiscountForItem = round(
                        $billDiscountAmount - $allocatedBillDiscount,
                        2
                    );
                } else {
                    $billDiscountForItem = round(
                        $billDiscountAmount
                        * $item['after_item_discount']
                        / $discountBaseTotal,
                        2
                    );

                    $allocatedBillDiscount += $billDiscountForItem;
                }

                $discountedAmount = round(
                    $item['after_item_discount'] - $billDiscountForItem,
                    2
                );

                $gstRate = $item['gst_rate'];

                if ($taxPricingPolicy === 'inclusive') {
                    $lineTotal = $discountedAmount;

                    $taxable = $gstRate > 0
                        ? round(
                            $discountedAmount / (1 + ($gstRate / 100)),
                            2
                        )
                        : $discountedAmount;

                    $gstAmount = round($lineTotal - $taxable, 2);
                } else {
                    $taxable = $discountedAmount;

                    $gstAmount = round(
                        $taxable * $gstRate / 100,
                        2
                    );

                    $lineTotal = round($taxable + $gstAmount, 2);
                }

                $cgst = $isInterState ? 0 : round($gstAmount / 2, 2);
                $sgst = $isInterState ? 0 : round($gstAmount - $cgst, 2);
                $igst = $isInterState ? $gstAmount : 0;

                $item['bill_discount'] = $billDiscountForItem;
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

            $totalDiscount = round(
                $itemDiscountTotal + $billDiscountAmount,
                2
            );

            $taxableTotal = round($taxableTotal, 2);
            $cgstTotal = round($cgstTotal, 2);
            $sgstTotal = round($sgstTotal, 2);
            $igstTotal = round($igstTotal, 2);

            $grandTotal = round(
                $taxableTotal + $cgstTotal + $sgstTotal + $igstTotal,
                2
            );

            $paidAmount = round(
                collect($payments)->sum(
                    fn ($payment) => (float) $payment['amount']
                ),
                2
            );

            if ($paidAmount > $grandTotal) {
                throw ValidationException::withMessages([
                    'payments' => 'Payment amount cannot exceed the invoice total.',
                ]);
            }

            $balanceAmount = round($grandTotal - $paidAmount, 2);

            if ($balanceAmount > 0 && ! $customer) {
                throw ValidationException::withMessages([
                    'customer_id' => 'Select a customer when the invoice has an unpaid balance.',
                ]);
            }

            if ($paidAmount <= 0) {
                throw ValidationException::withMessages([
                    'payments' => 'Enter at least one payment amount.',
                ]);
            }

            $saleDate = Carbon::parse($validated['sale_date']);

            $financialYear = $saleDate->month >= 4
                ? $saleDate->format('Y').'-'
                    .$saleDate->copy()->addYear()->format('Y')
                : $saleDate->copy()->subYear()->format('Y')
                    .'-'.$saleDate->format('Y');

            $invoiceNumber = $invoiceNumberService->generate(
                $companyId,
                $branch->id,
                'retail',
                $financialYear
            );

            $sale = Sale::create([
                'company_id' => $companyId,
                'branch_id' => $branch->id,
                'customer_id' => $customer?->id,
                'invoice_number' => $invoiceNumber,
                'sale_type' => 'retail',
                'sale_date' => $saleDate->toDateString(),
                'status' => 'completed',

                'payment_status' => $balanceAmount <= 0
                    ? 'paid'
                    : ($paidAmount > 0 ? 'partial' : 'unpaid'),

                'subtotal' => $subtotal,
                'discount_amount' => $totalDiscount,
                'taxable_amount' => $taxableTotal,
                'cgst_amount' => $cgstTotal,
                'sgst_amount' => $sgstTotal,
                'igst_amount' => $igstTotal,

                'other_charges' => 0,
                'round_off' => 0,

                'grand_total' => $grandTotal,
                'paid_amount' => $paidAmount,
                'balance_amount' => $balanceAmount,

                'billing_address' => $customer?->billing_address,
                'shipping_address' => $customer?->shipping_address,
                'notes' => $validated['notes'] ?? null,

                'created_by' => auth()->id(),
                'posted_by' => auth()->id(),
                'posted_at' => now(),
            ]);

            /*
             * Save sale items and deduct branch stock.
             */
            foreach ($preparedItems as $item) {
                $variant = $item['variant'];

                $stock = BranchStock::query()
                    ->where('branch_id', $branch->id)
                    ->where('product_variant_id', $variant->id)
                    ->lockForUpdate()
                    ->first();

                if (
                    ! $stock
                    || (float) $stock->quantity < $item['quantity']
                ) {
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
                    'barcode' => $variant->barcode,
                        'hsn_code' => $variant->product->hsnCode?->hsn_code,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],

                    // Includes the proportional bill discount allocation.
                    'discount_percentage' => $item['discount_percentage'],
                    'discount_amount' => round(
                        $item['item_discount'] + $item['bill_discount'],
                        2
                    ),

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
                    'remarks' => 'Retail sale '.$sale->invoice_number,
                    'created_by' => auth()->id(),
                ]);
            }

            /*
             * Save cash, UPI, card or split payment records.
             */
            foreach ($payments as $payment) {
                SalePayment::create([
                    'sale_id' => $sale->id,
                    'payment_number' => 'RP-'
                        .now()->format('YmdHis')
                        .'-'.Str::upper(Str::random(4)),
                    'payment_date' => $saleDate->toDateString(),
                    'amount' => $payment['amount'],
                    'payment_method' => $payment['payment_method'],
                    'transaction_reference' => $payment['transaction_reference'] ?? null,
                    'remarks' => null,
                    'received_by' => auth()->id(),
                ]);
            }

            return redirect()
                ->route('retail-pos.invoice', $sale->id)
                ->with(
                    'success',
                    'Retail sale completed successfully. Invoice: '
                    .$sale->invoice_number
                );
        });
    }

    public function invoice(Sale $sale)
    {
        $query = Sale::query()
            ->where('company_id', $this->companyId())
            ->where('id', $sale->id)
            ->where('sale_type', 'retail');

        if (auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        $sale = $query->with([
            'company',
            'branch',
            'customer',
            'items.productVariant.product',
            'items.productVariant.size',
            'items.productVariant.colour',
            'payments',
            'createdBy',
        ])->firstOrFail();

        return view('retail-pos.invoice', compact('sale'));
    }

    public function downloadA4Invoice(Sale $sale)
    {
        $query = Sale::query()
            ->where('company_id', $this->companyId())
            ->where('id', $sale->id)
            ->where('sale_type', 'retail');

        if (auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        $sale = $query->with([
            'company',
            'branch',
            'customer',
            'items.productVariant.product',
            'items.productVariant.size',
            'items.productVariant.colour',
            'payments',
            'createdBy',
        ])->firstOrFail();

        $pdf = Pdf::loadView('retail-pos.pdf.a4', compact('sale'))
            ->setPaper('a4', 'portrait');

        return $pdf->download(
            'invoice-'.Str::slug($sale->invoice_number).'-A4.pdf'
        );
    }

    /**
 * Public, temporary signed A4 invoice link for WhatsApp sharing.
 */
public function shareA4Invoice(int $sale)
{
    $sale = Sale::query()
        ->where('sale_type', 'retail')
        ->with([
            'company',
            'branch',
            'customer',
            'items.productVariant.product',
            'items.productVariant.size',
            'items.productVariant.colour',
            'payments',
            'createdBy',
        ])
        ->findOrFail($sale);

    $pdf = Pdf::loadView('retail-pos.pdf.a4', compact('sale'))
        ->setPaper('a4', 'portrait');

    return $pdf->stream(
        'invoice-'.Str::slug($sale->invoice_number).'-A4.pdf'
    );
}

    public function downloadReceiptInvoice(Sale $sale)
    {
        $query = Sale::query()
            ->where('company_id', $this->companyId())
            ->where('id', $sale->id)
            ->where('sale_type', 'retail');

        if (auth()->user()->branch_id) {
            $query->where('branch_id', auth()->user()->branch_id);
        }

        $sale = $query->with([
            'company',
            'branch',
            'customer',
            'items.productVariant.product',
            'items.productVariant.size',
            'items.productVariant.colour',
            'payments',
            'createdBy',
        ])->firstOrFail();

        $itemCount = $sale->items->count();
        $paymentCount = max(1, $sale->payments->count());

        $heightMm = 130 + ($itemCount * 28) + ($paymentCount * 12);

        $widthPt = 58 * 72 / 25.4;
        $heightPt = $heightMm * 72 / 25.4;

        $pdf = Pdf::loadView('retail-pos.pdf.receipt', compact('sale'))
            ->setPaper([0, 0, $widthPt, $heightPt]);

        return $pdf->download(
            'receipt-'.Str::slug($sale->invoice_number).'-58mm.pdf'
        );
    }
}
