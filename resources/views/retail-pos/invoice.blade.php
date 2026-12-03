
@extends('layouts.admin')

@section('title', 'Retail Invoice')

@section('content')

@php
    $money = fn ($value) => '₹' . number_format((float) $value, 2);

    /* ---------- Customer phone (WhatsApp) ---------- */
    $customerDigits = preg_replace('/\D+/', '', $sale->customer?->phone ?? '');

    $customerPhone = strlen($customerDigits) === 10
        ? '91' . $customerDigits
        : $customerDigits;

    /* ---------- Company / branch ---------- */
    $companyName = $sale->company->name ?? config('app.name');
    $branchName = $sale->branch->branch_name ?? '';

    $addressLine = $sale->branch->address ?? $sale->company->address ?? '';

    $cityLine = trim(
        ($sale->branch->city ?? $sale->company->city ?? '') . ' ' .
        ($sale->branch->state ?? $sale->company->state ?? '') . ' ' .
        ($sale->branch->pincode ?? $sale->company->pincode ?? '')
    );

    /* ---------- Totals ---------- */
    $totalQty = (float) $sale->items->sum('quantity');
    $itemsTotal = (float) $sale->items->sum('total_amount');
    $itemsDiscount = (float) $sale->items->sum('discount_amount');

    /* ---------- Amount in words (Indian numbering) ---------- */
    $amountInWords = function ($number) {
        $number = round((float) $number, 2);
        $rupees = (int) floor($number);
        $paise = (int) round(($number - $rupees) * 100);

        $ones = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven',
            'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen',
            'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen',
            'Nineteen'
        ];

        $tens = [
            '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty',
            'Sixty', 'Seventy', 'Eighty', 'Ninety'
        ];

        $below100 = fn ($n) => $n < 20
            ? $ones[$n]
            : trim($tens[intdiv($n, 10)] . ' ' . $ones[$n % 10]);

        $below1000 = fn ($n) => trim(
            ($n >= 100 ? $ones[intdiv($n, 100)] . ' Hundred ' : '') .
            ($n % 100 ? $below100($n % 100) : '')
        );

        $convert = function ($n) use ($below1000) {
            if ($n === 0) {
                return 'Zero';
            }

            $parts = [];

            $crore = intdiv($n, 10000000);
            $n %= 10000000;

            $lakh = intdiv($n, 100000);
            $n %= 100000;

            $thou = intdiv($n, 1000);
            $n %= 1000;

            if ($crore) $parts[] = $below1000($crore) . ' Crore';
            if ($lakh) $parts[] = $below1000($lakh) . ' Lakh';
            if ($thou) $parts[] = $below1000($thou) . ' Thousand';
            if ($n) $parts[] = $below1000($n);

            return implode(' ', $parts);
        };

        $words = 'Rupees ' . $convert($rupees);

        if ($paise > 0) {
            $words .= ' and ' . $below100($paise) . ' Paise';
        }

        return $words . ' Only';
    };

    /* ---------- WhatsApp: A4 PDF link sharing ---------- */
    $whatsappUrl = null;

    if ($customerPhone) {
        $whatsappInvoiceUrl = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'retail-pos.invoice.a4.share',
            now()->addDays(7),
            ['sale' => $sale->id]
        );

        $customerName = $sale->customer?->customer_name ?? 'Customer';

        $whatsappMessage =
            "Hello {$customerName},\n\n" .
            "Thank you for shopping with {$companyName}!\n\n" .
            "Your invoice details are:\n\n" .
            "*Invoice No:* {$sale->invoice_number}\n" .
            "*Date:* " . ($sale->sale_date?->format('d-m-Y') ?? '-') . "\n" .
            "*Total Amount:* " . $money($sale->grand_total) . "\n" .
            "*Paid Amount:* " . $money($sale->paid_amount) . "\n" .
            "*Balance Due:* " . $money($sale->balance_amount) . "\n\n" .
            "*View / Download Invoice:*\n" .
            $whatsappInvoiceUrl . "\n\n" .
            "Thank you for choosing {$companyName}!";

        $whatsappUrl = 'https://wa.me/' . $customerPhone .
            '?text=' . rawurlencode($whatsappMessage);
    }
@endphp

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* =========================================================
   SCREEN: TOOLBAR
========================================================= */
.zap-ui {
    --navy:#12294A;
    --navy-2:#17375C;
    --royal:#24507F;
    --blue:#3F73AD;
    --sky:#8DB2DA;
    --sky-md:#B9D0EA;
    --sky-lt:#DCE8F4;
    --mist:#EEF4FB;
    --muted:#5F7592;
    --line:rgba(141,178,218,.35);
    --ok:#2E8B63;
    --ok-soft:#E1F3EA;
    --bad:#C0524F;
    --bad-soft:#FBE6E5;
    --f-head:'Outfit',system-ui,sans-serif;
    --f-body:'DM Sans',system-ui,sans-serif;

    color:var(--navy-2);
    font-family:var(--f-body);
}

.zap-ui a {
    text-decoration:none;
}

.zap-ui .zap-toolbar-card {
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:14px;
    padding:16px 22px;
    margin-bottom:1.3rem;
    border-radius:24px;
    background:#fff;
    box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
}

.zap-ui .zap-toolbar-left {
    display:flex;
    align-items:center;
    gap:14px;
    flex-wrap:wrap;
}

.zap-ui .zap-back {
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:8px 16px;
    border-radius:999px;
    background:var(--sky-lt);
    color:var(--royal);
    font-size:12.5px;
    font-weight:700;
    transition:background .2s ease, color .2s ease, transform .2s ease;
}

.zap-ui .zap-back:hover {
    background:var(--royal);
    color:#fff;
    transform:translateX(-2px);
}

.zap-ui .zap-inv-title {
    margin:0;
    font-family:var(--f-head);
    font-size:1.25rem;
    font-weight:700;
    color:var(--navy);
    letter-spacing:-.01em;
}

.zap-ui .zap-inv-sub {
    margin:2px 0 0;
    font-size:12.5px;
    color:var(--muted);
}

.zap-ui .zap-badge {
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:4px 12px;
    border-radius:999px;
    font-size:11.5px;
    font-weight:700;
    white-space:nowrap;
}

.zap-ui .zap-badge.has-dot::before {
    content:"";
    width:6px;
    height:6px;
    border-radius:50%;
    background:currentColor;
}

.zap-ui .zap-badge.is-active {
    background:var(--ok-soft);
    color:var(--ok);
}

.zap-ui .zap-badge.is-inactive {
    background:var(--bad-soft);
    color:var(--bad);
}

.zap-ui .zap-badge.is-warn {
    background:#FFF1D6;
    color:#9A6A12;
}

.zap-ui .zap-badge.is-muted {
    background:var(--mist);
    color:var(--muted);
}

.zap-ui .invoice-actions {
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    align-items:center;
}

.zap-ui .zap-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    padding:10px 20px;
    border:0;
    border-radius:999px;
    font:700 13px var(--f-body);
    cursor:pointer;
    white-space:nowrap;
    transition:transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
}

.zap-ui .zap-btn:hover {
    transform:translateY(-2px);
}

.zap-ui .zap-btn:focus-visible {
    outline:2px solid var(--royal);
    outline-offset:3px;
}

.zap-ui .zap-btn.is-primary {
    background:linear-gradient(145deg,var(--blue),var(--royal));
    color:#fff;
    box-shadow:0 12px 22px -14px rgba(36,80,127,.9);
}

.zap-ui .zap-btn.is-primary:hover {
    color:#fff;
}

.zap-ui .zap-btn.is-soft {
    background:var(--sky-lt);
    color:var(--royal);
}

.zap-ui .zap-btn.is-soft:hover {
    background:var(--royal);
    color:#fff;
}

.zap-ui .zap-btn.is-whatsapp {
    background:#25D366;
    color:#fff;
    box-shadow:0 12px 22px -14px rgba(37,211,102,.9);
}

.zap-ui .zap-btn.is-whatsapp:hover {
    color:#fff;
}

.zap-ui .inv-stage {
    overflow-x:auto;
    padding:6px 4px 24px;
    text-align:center;
}

/* =========================================================
   INVOICE PAPER
========================================================= */
.inv-paper {
    display:inline-block;
    text-align:left;
    background:#fff;
    color:#111;
    box-shadow:0 18px 44px -26px rgba(18,41,74,.55);
    width:210mm;
    padding:10mm;
}

/* ---------- A4 invoice ---------- */
.inv {
    font-family:Arial,Helvetica,sans-serif;
    font-size:11px;
    line-height:1.45;
    color:#111;
}

.inv table.g {
    width:100%;
    border-collapse:collapse;
}

.inv table.g th,
.inv table.g td {
    border:1px solid #9FB3C8;
    padding:6px 9px;
    vertical-align:top;
    text-align:left;
}

.inv .p0 {
    padding:0 !important;
}

.inv .right {
    text-align:right !important;
}

.inv .center {
    text-align:center !important;
}

.inv .nowrap {
    white-space:nowrap;
}

.inv .muted {
    color:#5B6E85;
}

.inv .lbl {
    font-size:9.5px;
    font-weight:700;
    letter-spacing:.08em;
    text-transform:uppercase;
    color:#24507F;
}

/* Header */
.inv-top {
    margin-bottom:0;
}

.inv-company-name {
    margin:0 0 3px;
    font-size:19px;
    font-weight:800;
    letter-spacing:-.01em;
    color:#12294A;
}

.inv-logo {
    max-width:130px;
    max-height:62px;
    object-fit:contain;
    margin-bottom:6px;
    display:block;
}

.inv-title {
    background:#12294A;
    color:#fff;
    padding:10px 12px;
    text-align:center;
    font-size:14px;
    font-weight:800;
    letter-spacing:.14em;
}

.inv .inner {
    width:100%;
    border-collapse:collapse;
}

.inv .inner td {
    border:0;
    border-top:1px solid #9FB3C8;
    padding:6px 9px;
}

.inv .inner tr:first-child td {
    border-top:0;
}

.inv .inner td.k {
    width:42%;
    background:#EEF4FB;
    font-weight:700;
    color:#12294A;
    border-right:1px solid #9FB3C8;
}

/* Section headers */
.inv th.sec {
    background:#EEF4FB;
    color:#12294A;
    font-size:10px;
    font-weight:800;
    letter-spacing:.1em;
    text-transform:uppercase;
}

/* Items */
.inv-items {
    margin-top:10px;
}

.inv-items thead th {
    background:#12294A;
    color:#fff;
    border-color:#12294A;
    font-size:10px;
    letter-spacing:.05em;
    text-transform:uppercase;
    white-space:nowrap;
}

.inv-items tbody td {
    font-size:10.5px;
}

.inv-items tbody tr:nth-child(even) td {
    background:#F7FAFD;
}

.inv-items tfoot td {
    background:#EEF4FB;
    font-weight:800;
    color:#12294A;
}

.inv-sku {
    display:block;
    margin-top:1px;
    font-size:9.5px;
    color:#5B6E85;
}

/* Totals */
.inv-bottom {
    margin-top:10px;
}

.inv-words {
    font-size:11px;
    font-weight:700;
    color:#12294A;
}

.inv .sumtbl {
    width:100%;
    border-collapse:collapse;
}

.inv .sumtbl td {
    border:0;
    border-top:1px solid #9FB3C8;
    padding:6px 9px;
}

.inv .sumtbl tr:first-child td {
    border-top:0;
}

.inv .sumtbl td:last-child {
    text-align:right;
    font-weight:700;
    white-space:nowrap;
}

.inv .sumtbl tr.grand td {
    background:#12294A;
    color:#fff;
    font-size:13px;
    font-weight:800;
    border-top:0;
}

.inv .sumtbl tr.due td {
    background:#FBE6E5;
    color:#C0524F;
    font-weight:800;
}

.inv .sumtbl tr.clear td {
    background:#E1F3EA;
    color:#2E8B63;
    font-weight:800;
}

.inv .paytbl th {
    background:#EEF4FB;
    font-size:9.5px;
    letter-spacing:.06em;
    text-transform:uppercase;
    color:#12294A;
}

/* Signatures and footer */
.inv-sign {
    margin-top:10px;
}

.inv-sign td {
    height:70px;
    vertical-align:bottom !important;
    font-size:10.5px;
    color:#12294A;
    font-weight:700;
}

.inv-thanks {
    margin-top:10px;
    padding:8px;
    text-align:center;
    border:1px solid #9FB3C8;
    background:#EEF4FB;
    color:#12294A;
}

.inv-thanks strong {
    display:block;
    font-size:12px;
}

/* Responsive */
@media (max-width:700px) {
    .zap-ui .invoice-actions {
        width:100%;
    }

    .zap-ui .invoice-actions .zap-btn {
        flex:1;
    }
}

@media (prefers-reduced-motion:reduce) {
    .zap-ui .zap-btn,
    .zap-ui .zap-back {
        transition:none;
    }

    .zap-ui .zap-btn:hover,
    .zap-ui .zap-back:hover {
        transform:none;
    }
}

/* =========================================================
   PRINT
========================================================= */
@media print {
    html,
    body {
        margin:0 !important;
        padding:0 !important;
        background:#fff !important;
    }

    body * {
        visibility:hidden !important;
    }

    #invoice-paper,
    #invoice-paper * {
        visibility:visible !important;
    }

    .no-print,
    .zap-toolbar-card,
    .main-header,
    .main-sidebar,
    .main-footer,
    .content-header {
        display:none !important;
    }

    .inv-stage {
        overflow:visible !important;
        padding:0 !important;
    }

    #invoice-paper {
        position:absolute !important;
        left:0 !important;
        top:0 !important;
        margin:0 !important;
        border:0 !important;
        border-radius:0 !important;
        box-shadow:none !important;
        background:#fff !important;
        -webkit-print-color-adjust:exact !important;
        print-color-adjust:exact !important;
    }

    #invoice-paper {
        width:100% !important;
        max-width:none !important;
        padding:0 !important;
    }

    .inv thead {
        display:table-header-group;
    }

    .inv tfoot {
        display:table-row-group;
    }

    .inv tr,
    .inv-sign,
    .inv-thanks {
        page-break-inside:avoid;
        break-inside:avoid;
    }
}
</style>

<div class="container-fluid zap-ui">

    {{-- TOOLBAR --}}
    <div class="zap-toolbar-card no-print">

        <div class="zap-toolbar-left">

            <a href="{{ route('retail-pos.index') }}" class="zap-back">
                <i class="fas fa-arrow-left"></i> Back to POS
            </a>

            <div>
                <h3 class="zap-inv-title">{{ $sale->invoice_number }}</h3>

                <p class="zap-inv-sub">
                    {{ $sale->customer->customer_name ?? 'Walk-in Customer' }}
                    · {{ $sale->sale_date?->format('d M Y') }}
                </p>
            </div>

            @php
                $payClass = match ($sale->payment_status) {
                    'paid' => 'is-active',
                    'partial' => 'is-warn',
                    default => 'is-inactive',
                };
            @endphp

            <span class="zap-badge has-dot {{ $payClass }}">
                {{ ucfirst($sale->payment_status) }}
            </span>

        </div>

        <div class="invoice-actions">

            <button type="button" class="zap-btn is-primary" onclick="printInvoice()">
                <i class="fas fa-print"></i> Print A4
            </button>

            <a href="{{ route('retail-pos.invoice.a4.download', $sale) }}"
               class="zap-btn is-soft">
                <i class="fas fa-download"></i> A4 PDF
            </a>

            @if($whatsappUrl)
                <a class="zap-btn is-whatsapp"
                   href="{{ $whatsappUrl }}"
                   target="_blank"
                   rel="noopener noreferrer">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </a>
            @endif

        </div>
    </div>

    <div class="inv-stage">

        <div class="inv-paper" id="invoice-paper">

            {{-- A4 TAX INVOICE --}}
            <div class="inv">

                {{-- HEADER: COMPANY + INVOICE DETAILS --}}
                <table class="g inv-top">
                    <colgroup>
                        <col style="width:58%">
                        <col style="width:42%">
                    </colgroup>

                    <tr>
                        <td>

                            @if($sale->company?->logo)
                                <img src="{{ asset('storage/' . $sale->company->logo) }}"
                                     alt="Company Logo"
                                     class="inv-logo">
                            @endif

                            <h1 class="inv-company-name">{{ $companyName }}</h1>

                            @if($branchName)
                                <div><strong>{{ $branchName }}</strong></div>
                            @endif

                            @if($addressLine)
                                <div>{{ $addressLine }}</div>
                            @endif

                            @if($cityLine)
                                <div>{{ $cityLine }}</div>
                            @endif

                            @if($sale->company?->phone)
                                <div>Phone: {{ $sale->company->phone }}</div>
                            @endif

                            @if($sale->company?->gst_number)
                                <div><strong>GSTIN:</strong> {{ $sale->company->gst_number }}</div>
                            @endif

                        </td>

                        <td class="p0">

                            <div class="inv-title">RETAIL TAX INVOICE</div>

                            <table class="inner">

                                <tr>
                                    <td class="k">Invoice No.</td>
                                    <td><strong>{{ $sale->invoice_number }}</strong></td>
                                </tr>

                                <tr>
                                    <td class="k">Invoice Date</td>
                                    <td>{{ $sale->sale_date?->format('d-m-Y') }}</td>
                                </tr>

                                @if($branchName)
                                    <tr>
                                        <td class="k">Branch</td>
                                        <td>{{ $branchName }}</td>
                                    </tr>
                                @endif

                                <tr>
                                    <td class="k">Status</td>
                                    <td>{{ ucfirst($sale->status) }}</td>
                                </tr>

                                <tr>
                                    <td class="k">Payment Status</td>
                                    <td>{{ ucfirst($sale->payment_status) }}</td>
                                </tr>

                            </table>
                        </td>
                    </tr>
                </table>

                {{-- CUSTOMER + PAYMENT INFORMATION --}}
                <table class="g" style="margin-top:-1px;">

                    <colgroup>
                        <col style="width:58%">
                        <col style="width:42%">
                    </colgroup>

                    <thead>
                        <tr>
                            <th class="sec">Bill To</th>
                            <th class="sec">Payment Information</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>

                                <strong>{{ $sale->customer->customer_name ?? 'Walk-in Customer' }}</strong>

                                @if($sale->customer)

                                    @if($sale->customer->phone)
                                        <div>Phone: {{ $sale->customer->phone }}</div>
                                    @endif

                                    @if($sale->customer->billing_address)
                                        <div>{{ $sale->customer->billing_address }}</div>
                                    @endif

                                    @if($sale->customer->gst_number)
                                        <div><strong>GSTIN:</strong> {{ $sale->customer->gst_number }}</div>
                                    @endif

                                @endif

                            </td>

                            <td class="p0">

                                <table class="inner">
                                    <tr>
                                        <td class="k">Paid</td>
                                        <td class="right">{{ $money($sale->paid_amount) }}</td>
                                    </tr>

                                    <tr>
                                        <td class="k">Balance</td>
                                        <td class="right">
                                            <strong>{{ $money($sale->balance_amount) }}</strong>
                                        </td>
                                    </tr>
                                </table>

                            </td>
                        </tr>
                    </tbody>
                </table>

                {{-- ITEMS --}}
                <table class="g inv-items">

                    <colgroup>
                        <col style="width:4%">
                        <col style="width:27%">
                        <col style="width:9%">
                        <col style="width:11%">
                        <col style="width:7%">
                        <col style="width:11%">
                        <col style="width:10%">
                        <col style="width:8%">
                        <col style="width:13%">
                    </colgroup>

                    <thead>
                        <tr>
                            <th class="center">#</th>
                            <th>Product / SKU</th>
                            <th>Size</th>
                            <th>Colour</th>
                            <th class="right">Qty</th>
                            <th class="right">Rate</th>
                            <th class="right">Discount</th>
                            <th class="right">GST</th>
                            <th class="right">Amount</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($sale->items as $index => $item)
                            <tr>

                                <td class="center">{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $item->product_name }}</strong>
                                    <span class="inv-sku">{{ $item->sku }}</span>
                                </td>

                                <td>
                                    {{ $item->productVariant?->size?->size_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->productVariant?->colour?->colour_name ?? '-' }}
                                </td>

                                <td class="right">{{ $item->quantity }}</td>

                                <td class="right nowrap">
                                    {{ $money($item->unit_price) }}
                                </td>

                                <td class="right nowrap">
                                    {{ $money($item->discount_amount) }}
                                </td>

                                <td class="right nowrap">
                                    {{ number_format((float) $item->gst_rate, 2) }}%
                                </td>

                                <td class="right nowrap">
                                    <strong>{{ $money($item->total_amount) }}</strong>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="4" class="right">TOTAL</td>

                            <td class="right">
                                {{ rtrim(rtrim(number_format($totalQty, 3, '.', ''), '0'), '.') }}
                            </td>

                            <td></td>

                            <td class="right nowrap">
                                {{ $money($itemsDiscount) }}
                            </td>

                            <td></td>

                            <td class="right nowrap">
                                {{ $money($itemsTotal) }}
                            </td>
                        </tr>
                    </tfoot>

                </table>

                {{-- AMOUNT IN WORDS + PAYMENT DETAILS + SUMMARY --}}
                <table class="g inv-bottom">

                    <colgroup>
                        <col style="width:58%">
                        <col style="width:42%">
                    </colgroup>

                    <tr>
                        <td>

                            <div class="lbl">Amount in Words</div>

                            <div class="inv-words">
                                {{ $amountInWords($sale->grand_total) }}
                            </div>

                            <div class="lbl" style="margin-top:12px;">
                                Payment Details
                            </div>

                            <table class="g paytbl" style="margin-top:5px;">

                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Method</th>
                                        <th>Reference</th>
                                        <th class="right">Amount</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($sale->payments as $payment)
                                        <tr>

                                            <td class="nowrap">
                                                {{ $payment->payment_date?->format('d-m-Y') ?? '-' }}
                                            </td>

                                            <td>
                                                {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                            </td>

                                            <td>
                                                {{ $payment->transaction_reference ?? '-' }}
                                            </td>

                                            <td class="right nowrap">
                                                {{ $money($payment->amount) }}
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="center muted">
                                                No payment recorded.
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>

                        </td>

                        <td class="p0">

                            <table class="sumtbl">

                                <tr>
                                    <td>Subtotal</td>
                                    <td>{{ $money($sale->subtotal) }}</td>
                                </tr>

                                <tr>
                                    <td>Discount</td>
                                    <td>- {{ $money($sale->discount_amount) }}</td>
                                </tr>

                                <tr>
                                    <td>Taxable Amount</td>
                                    <td>{{ $money($sale->taxable_amount) }}</td>
                                </tr>

                                <tr>
                                    <td>CGST</td>
                                    <td>{{ $money($sale->cgst_amount) }}</td>
                                </tr>

                                <tr>
                                    <td>SGST</td>
                                    <td>{{ $money($sale->sgst_amount) }}</td>
                                </tr>

                                <tr>
                                    <td>IGST</td>
                                    <td>{{ $money($sale->igst_amount) }}</td>
                                </tr>

                                @if((float) $sale->other_charges > 0)
                                    <tr>
                                        <td>Other Charges</td>
                                        <td>{{ $money($sale->other_charges) }}</td>
                                    </tr>
                                @endif

                                @if((float) $sale->round_off != 0)
                                    <tr>
                                        <td>Round Off</td>
                                        <td>{{ $money($sale->round_off) }}</td>
                                    </tr>
                                @endif

                                <tr class="grand">
                                    <td>Grand Total</td>
                                    <td>{{ $money($sale->grand_total) }}</td>
                                </tr>

                                <tr>
                                    <td>Paid</td>
                                    <td>{{ $money($sale->paid_amount) }}</td>
                                </tr>

                                <tr class="{{ (float) $sale->balance_amount > 0 ? 'due' : 'clear' }}">
                                    <td>Balance</td>
                                    <td>{{ $money($sale->balance_amount) }}</td>
                                </tr>

                            </table>

                        </td>
                    </tr>
                </table>

                {{-- SIGNATURES --}}
                <table class="g inv-sign">

                    <colgroup>
                        <col style="width:50%">
                        <col style="width:50%">
                    </colgroup>

                    <tr>
                        <td>Customer Signature</td>

                        <td class="right">
                            For {{ $companyName }}<br>
                            <span class="muted" style="font-weight:400;">
                                Authorized Signatory
                            </span>
                        </td>
                    </tr>

                </table>

                {{-- FOOTER --}}
                <div class="inv-thanks">
                    <strong>Thank you for shopping with us!</strong>
                    For size exchange or returns, please contact the branch.
                </div>

            </div>

        </div>
    </div>
</div>

<script>
function printInvoice() {
    let pageStyle = document.getElementById('invoice-page-size');

    if (!pageStyle) {
        pageStyle = document.createElement('style');
        pageStyle.id = 'invoice-page-size';
        document.head.appendChild(pageStyle);
    }

    pageStyle.textContent = `
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }
        }
    `;

    requestAnimationFrame(function () {
        requestAnimationFrame(function () {
            window.print();
        });
    });
}
</script>

@endsection
