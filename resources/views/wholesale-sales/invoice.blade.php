@extends('layouts.admin')

@section('title', 'Wholesale Invoice')

@section('content')

@php
    $money = fn ($value) => ((float) $value < 0 ? '-' : '') . '₹' . number_format(abs((float) $value), 2);
    $qty   = fn ($value) => rtrim(rtrim(number_format((float) $value, 3, '.', ''), '0'), '.');

    /* ---------- Company / branch ---------- */
    $company     = $sale->company;
    $companyName = $company->name ?? $company->company_name ?? config('app.name');
    $branchName  = $sale->branch->branch_name ?? $sale->branch->name ?? '';

    $addressLine = $sale->branch->address ?? $company->address ?? '';
    $cityLine = trim(
        ($sale->branch->city ?? $company->city ?? '') . ' ' .
        ($sale->branch->state ?? $company->state ?? '') . ' ' .
        ($sale->branch->pincode ?? $company->pincode ?? '')
    );

    /* ---------- Customer ---------- */
    $customer = $sale->customer;
    $customerCity = trim(($customer->city ?? '') . ' ' . ($customer->state ?? '') . ' ' . ($customer->pincode ?? ''));

    /* ---------- Totals ---------- */
    $totalQty      = (float) $sale->items->sum('quantity');
    $itemsDiscount = (float) $sale->items->sum('discount_amount');
    $itemsTotal    = (float) $sale->items->sum('total_amount');

    $paymentStatus = $sale->payment_status
        ?? ((float) $sale->balance_amount <= 0 ? 'paid' : ((float) $sale->paid_amount > 0 ? 'partial' : 'unpaid'));

    $payClass = match ($paymentStatus) {
        'paid'    => 'is-active',
        'partial' => 'is-warn',
        default   => 'is-inactive',
    };

    /* ---------- Rate-wise GST summary (only if item rows carry the amounts) ---------- */
    $firstAttrs = $sale->items->first()?->getAttributes() ?? [];
    $hasTaxCols = array_key_exists('taxable_amount', $firstAttrs);

    $rateRows = $hasTaxCols
        ? $sale->items->groupBy(fn ($i) => number_format((float) $i->gst_rate, 2))->map(fn ($g, $rate) => [
            'rate'    => $rate,
            'taxable' => (float) $g->sum('taxable_amount'),
            'cgst'    => (float) $g->sum('cgst_amount'),
            'sgst'    => (float) $g->sum('sgst_amount'),
            'igst'    => (float) $g->sum('igst_amount'),
        ])->values()
        : collect();

    /* ---------- Bank details (shown only if the company has them) ---------- */
    $bankName = $company->bank_name ?? null;
    $bankAcc  = $company->bank_account_number ?? $company->account_number ?? null;
    $bankIfsc = $company->bank_ifsc ?? $company->ifsc_code ?? null;
    $hasBank  = $bankName || $bankAcc || $bankIfsc;

    /* ---------- Amount in words (Indian numbering) ---------- */
    $amountInWords = function ($number) {
        $number = round((float) $number, 2);
        $rupees = (int) floor($number);
        $paise  = (int) round(($number - $rupees) * 100);

        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
                 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        $below100  = fn ($n) => $n < 20 ? $ones[$n] : trim($tens[intdiv($n, 10)] . ' ' . $ones[$n % 10]);
        $below1000 = fn ($n) => trim(
            ($n >= 100 ? $ones[intdiv($n, 100)] . ' Hundred ' : '') . ($n % 100 ? $below100($n % 100) : '')
        );

        $convert = function ($n) use ($below1000) {
            if ($n === 0) return 'Zero';
            $parts = [];
            $crore = intdiv($n, 10000000); $n %= 10000000;
            $lakh  = intdiv($n, 100000);   $n %= 100000;
            $thou  = intdiv($n, 1000);     $n %= 1000;
            if ($crore) $parts[] = $below1000($crore) . ' Crore';
            if ($lakh)  $parts[] = $below1000($lakh) . ' Lakh';
            if ($thou)  $parts[] = $below1000($thou) . ' Thousand';
            if ($n)     $parts[] = $below1000($n);
            return implode(' ', $parts);
        };

        $words = 'Rupees ' . $convert($rupees);
        if ($paise > 0) $words .= ' and ' . $below100($paise) . ' Paise';

        return $words . ' Only';
    };

    $backRoute = \Illuminate\Support\Facades\Route::has('wholesale-sales.index')
        ? route('wholesale-sales.index')
        : null;

    $invDate = \Carbon\Carbon::parse($sale->sale_date)->format('d-m-Y');
    $dueDate = $sale->due_date ? \Carbon\Carbon::parse($sale->due_date)->format('d-m-Y') : null;
@endphp

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* =========================================================
   SCREEN: TOOLBAR ONLY
========================================================= */
.zap-ui {
    --navy:#12294A; --navy-2:#17375C; --royal:#24507F; --blue:#3F73AD; --sky:#8DB2DA;
    --sky-md:#B9D0EA; --sky-lt:#DCE8F4; --mist:#EEF4FB; --muted:#5F7592;
    --ok:#2E8B63; --ok-soft:#E1F3EA; --bad:#C0524F; --bad-soft:#FBE6E5;
    --f-head:'Outfit',system-ui,sans-serif; --f-body:'DM Sans',system-ui,sans-serif;
    color:var(--navy-2); font-family:var(--f-body);
}
.zap-ui a { text-decoration:none; }

.zap-ui .zap-toolbar-card {
    display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px;
    padding:16px 22px; margin-bottom:1.3rem; border-radius:24px; background:#fff;
    box-shadow:0 1px 0 rgba(18,41,74,.06), 0 14px 34px -24px rgba(18,41,74,.55);
}
.zap-ui .zap-toolbar-left { display:flex; align-items:center; gap:14px; flex-wrap:wrap; }
.zap-ui .zap-back {
    display:inline-flex; align-items:center; gap:8px; padding:8px 16px; border-radius:999px;
    background:var(--sky-lt); color:var(--royal); font-size:12.5px; font-weight:700;
    transition:background .2s ease, color .2s ease, transform .2s ease;
}
.zap-ui .zap-back:hover { background:var(--royal); color:#fff; transform:translateX(-2px); }
.zap-ui .zap-inv-title { margin:0; font-family:var(--f-head); font-size:1.25rem; font-weight:700; color:var(--navy); }
.zap-ui .zap-inv-sub { margin:2px 0 0; font-size:12.5px; color:var(--muted); }

.zap-ui .zap-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 12px; border-radius:999px; font-size:11.5px; font-weight:700; }
.zap-ui .zap-badge::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
.zap-ui .zap-badge.is-active { background:var(--ok-soft); color:var(--ok); }
.zap-ui .zap-badge.is-inactive { background:var(--bad-soft); color:var(--bad); }
.zap-ui .zap-badge.is-warn { background:#FFF1D6; color:#9A6A12; }

.zap-ui .zap-btn {
    display:inline-flex; align-items:center; gap:8px; padding:10px 20px; border:0; border-radius:999px;
    font:700 13px var(--f-body); cursor:pointer; background:linear-gradient(145deg,var(--blue),var(--royal)); color:#fff;
    box-shadow:0 12px 22px -14px rgba(36,80,127,.9); transition:transform .2s ease;
}
.zap-ui .zap-btn:hover { transform:translateY(-2px); }
.zap-ui .zap-btn:focus-visible { outline:2px solid var(--royal); outline-offset:3px; }

.zap-ui .inv-stage { overflow-x:auto; padding:6px 4px 24px; text-align:center; }

/* =========================================================
   INVOICE PAPER (GRID TABLES ONLY)
========================================================= */
.inv-paper {
    display:inline-block; text-align:left; background:#fff; color:#111;
    box-shadow:0 18px 44px -26px rgba(18,41,74,.55); width:210mm; padding:10mm;
}

.inv { font-family:Arial,Helvetica,sans-serif; font-size:10.5px; line-height:1.45; color:#111; }
.inv * { box-sizing:border-box; }

.inv table.g { width:100%; border-collapse:collapse; table-layout:fixed; }
.inv table.g + table.g { margin-top:-1px; }
.inv table.g th, .inv table.g td { border:1px solid #9FB3C8; padding:5px 8px; vertical-align:top; text-align:left; word-wrap:break-word; }

.inv .r { text-align:right !important; }
.inv .c { text-align:center !important; }
.inv .nw { white-space:nowrap; }
.inv .p0 { padding:0 !important; }
.inv .muted { color:#5B6E85; }
.inv .k { background:#EEF4FB; color:#12294A; font-weight:700; }

.inv .lbl { display:block; margin-bottom:2px; font-size:8.5px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; color:#24507F; }

/* title strip */
.inv .strip td { background:#12294A; color:#fff; border-color:#12294A; padding:7px 10px; font-size:9px; letter-spacing:.08em; text-transform:uppercase; }
.inv .strip td.mid { text-align:center; font-size:15px; font-weight:800; letter-spacing:.22em; }
.inv .strip td.end { text-align:right; font-weight:700; }

/* letterhead */
.inv .co-name { margin:0 0 3px; font-size:19px; font-weight:800; color:#12294A; letter-spacing:-.01em; }
.inv .co-logo { max-width:120px; max-height:58px; object-fit:contain; display:block; margin-bottom:5px; }

.inv .inner { width:100%; border-collapse:collapse; }
.inv .inner td { border:0; border-top:1px solid #9FB3C8; padding:5px 8px; }
.inv .inner tr:first-child td { border-top:0; }
.inv .inner td.k { width:40%; border-right:1px solid #9FB3C8; }

/* section header row */
.inv th.sec { background:#EEF4FB; color:#12294A; font-size:9px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }

/* items */
.inv .items thead th { background:#12294A; color:#fff; border-color:#12294A; font-size:8.5px; letter-spacing:.05em; text-transform:uppercase; vertical-align:middle; }
.inv .items tbody td { font-size:10px; }
.inv .items tbody tr:nth-child(even) td { background:#F7FAFD; }
.inv .items tfoot td { background:#DCE8F4; color:#12294A; font-weight:800; }
.inv .sku { display:block; font-size:8.5px; color:#5B6E85; }

/* summary */
.inv .sum td { border:0; border-top:1px solid #9FB3C8; padding:5px 8px; }
.inv .sum tr:first-child td { border-top:0; }
.inv .sum td:last-child { text-align:right; font-weight:700; white-space:nowrap; }
.inv .sum tr.grand td { background:#12294A; color:#fff; font-size:12px; font-weight:800; }
.inv .sum tr.due td { background:#FBE6E5; color:#C0524F; font-weight:800; }
.inv .sum tr.clear td { background:#E1F3EA; color:#2E8B63; font-weight:800; }

.inv .words { font-size:10.5px; font-weight:700; color:#12294A; }
.inv .terms { margin:0; padding-left:14px; font-size:9px; color:#333; }
.inv .terms li { margin-bottom:1px; }

/* signature */
.inv .sign td { height:62px; vertical-align:bottom !important; font-size:10px; font-weight:700; color:#12294A; }

/* footer */
.inv .foot td { background:#EEF4FB; text-align:center; font-size:9px; color:#12294A; padding:6px; }
.inv .foot td strong { font-size:10.5px; }

@media (max-width:700px) { .zap-ui .zap-btn { width:100%; justify-content:center; } }
@media (prefers-reduced-motion:reduce) {
    .zap-ui .zap-btn, .zap-ui .zap-back { transition:none; }
    .zap-ui .zap-btn:hover, .zap-ui .zap-back:hover { transform:none; }
}

/* =========================================================
   PRINT
========================================================= */

@media print {
    html, body {
        margin: 0 !important;
        padding: 0 !important;
        background: #fff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    body * {
        visibility: hidden !important;
    }

    .no-print,
    .zap-toolbar-card,
    .main-header,
    .main-sidebar,
    .main-footer,
    .content-header {
        display: none !important;
    }

    html[data-print-format="a4"] #invoice-paper,
    html[data-print-format="a4"] #invoice-paper * {
        visibility: visible !important;
    }

    html[data-print-format="a4"] #invoice-paper {
        display: block !important;
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: none !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: #fff !important;
    }

    html[data-print-format="a4"] #thermal-paper {
        display: none !important;
    }

    html[data-print-format="thermal"] #thermal-paper,
    html[data-print-format="thermal"] #thermal-paper * {
        visibility: visible !important;
    }

    html[data-print-format="thermal"] #thermal-paper {
        display: block !important;
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 54mm !important;
        max-width: 54mm !important;
        margin: 0 !important;
        padding: 2mm !important;
        box-shadow: none !important;
        border: 0 !important;
        background: #fff !important;
    }

    html[data-print-format="thermal"] #invoice-paper {
        display: none !important;
    }

    .inv-stage {
        overflow: visible !important;
        padding: 0 !important;
    }

    .inv thead {
        display: table-header-group;
    }

    .inv tfoot {
        display: table-row-group;
    }

    .inv tr,
    .inv .keep {
        break-inside: avoid;
        page-break-inside: avoid;
    }
}



/* Thermal receipt - hidden in normal screen preview */
#thermal-paper {
    display: none;
    width: 54mm;
    margin: 0 auto;
    padding: 2mm;
    box-sizing: border-box;
    background: #fff;
    color: #111;
    font-family: Arial, sans-serif;
    font-size: 9px;
    line-height: 1.4;
}

#thermal-paper .thermal-header {
    text-align: center;
}

#thermal-paper .thermal-header img {
    display: block;
    max-width: 32mm;
    max-height: 16mm;
    object-fit: contain;
    margin: 0 auto 5px;
}

#thermal-paper h2 {
    font-size: 15px;
    margin: 3px 0;
    font-weight: 700;
}

#thermal-paper .thermal-branch {
    font-weight: 700;
}

#thermal-paper .thermal-title {
    display: block;
    margin-top: 7px;
    font-size: 11px;
}

#thermal-paper .thermal-line {
    border-top: 1px dashed #333;
    margin: 7px 0;
}

#thermal-paper .thermal-row {
    display: flex;
    justify-content: space-between;
    gap: 5px;
    margin: 3px 0;
}

#thermal-paper .thermal-row strong {
    text-align: right;
    overflow-wrap: anywhere;
}

#thermal-paper .thermal-items {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    font-size: 8px;
}

#thermal-paper .thermal-items th,
#thermal-paper .thermal-items td {
    padding: 3px 1px;
    border-bottom: 1px dotted #bbb;
    text-align: right;
    overflow-wrap: anywhere;
}

#thermal-paper .thermal-items th:first-child,
#thermal-paper .thermal-items td:first-child {
    width: 38%;
    text-align: left;
}

#thermal-paper .thermal-items th:nth-child(2),
#thermal-paper .thermal-items td:nth-child(2) {
    width: 12%;
}

#thermal-paper .thermal-items th:nth-child(3),
#thermal-paper .thermal-items td:nth-child(3) {
    width: 22%;
}

#thermal-paper .thermal-items th:nth-child(4),
#thermal-paper .thermal-items td:nth-child(4) {
    width: 28%;
}

#thermal-paper .thermal-grand {
    font-size: 11px;
    font-weight: 700;
    border-top: 1px solid #111;
    padding-top: 5px;
}

#thermal-paper .thermal-footer {
    text-align: center;
    margin-top: 10px;
    padding-bottom: 5px;
}

</style>

<div class="container-fluid zap-ui">

    {{-- TOOLBAR (screen only) --}}
    <div class="zap-toolbar-card no-print">
        <div class="zap-toolbar-left">
            @if($backRoute)
                <a href="{{ $backRoute }}" class="zap-back"><i class="fas fa-arrow-left"></i> Back</a>
            @endif

            <div>
                <h3 class="zap-inv-title">{{ $sale->invoice_number }}</h3>
                <p class="zap-inv-sub">
                    {{ $customer->customer_name ?? 'Customer' }}
                    · {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                </p>
            </div>

            <span class="zap-badge {{ $payClass }}">{{ ucfirst($paymentStatus) }}</span>
        </div>

       <div class="d-flex flex-wrap" style="gap:10px;">
    <button type="button" class="zap-btn" onclick="printInvoice('a4')">
        <i class="fas fa-file-pdf"></i> Print A4
    </button>

    <button type="button" class="zap-btn" onclick="printInvoice('thermal')">
        <i class="fas fa-receipt"></i> Print 58mm
    </button>
</div>
    </div>

    <div class="inv-stage">
        <div class="inv-paper" id="invoice-paper">
            <div class="inv">

                {{-- 1. TITLE STRIP --}}
                <table class="g strip">
                    <colgroup><col style="width:30%"><col style="width:40%"><col style="width:30%"></colgroup>
                    <tr>
                        <td>GSTIN: {{ $company->gst_number ?? 'Not Provided' }}</td>
                        <td class="mid">TAX INVOICE</td>
                        <td class="end">Original for Recipient</td>
                    </tr>
                </table>

                {{-- 2. LETTERHEAD + INVOICE DETAILS --}}
                <table class="g">
                    <colgroup><col style="width:56%"><col style="width:44%"></colgroup>
                    <tr>
                        <td>
                            @if($company && $company->logo)
                                <img src="{{ asset('storage/' . $company->logo) }}" alt="Company Logo" class="co-logo">
                            @endif

                            <h1 class="co-name">{{ $companyName }}</h1>
                            @if($branchName)<div><strong>{{ $branchName }}</strong></div>@endif
                            @if($addressLine)<div>{{ $addressLine }}</div>@endif
                            @if($cityLine)<div>{{ $cityLine }}</div>@endif
                            @if($company?->phone)<div>Phone: {{ $company->phone }}</div>@endif
                            @if($company?->email)<div>Email: {{ $company->email }}</div>@endif
                        </td>

                        <td class="p0">
                            <table class="inner">
                                <tr><td class="k">Invoice No.</td><td><strong>{{ $sale->invoice_number }}</strong></td></tr>
                                <tr><td class="k">Invoice Date</td><td>{{ $invDate }}</td></tr>
                                @if($dueDate)
                                    <tr><td class="k">Due Date</td><td>{{ $dueDate }}</td></tr>
                                @endif
                                @if($branchName)
                                    <tr><td class="k">Branch</td><td>{{ $branchName }}</td></tr>
                                @endif
                                <tr><td class="k">Payment Status</td><td><strong>{{ strtoupper($paymentStatus) }}</strong></td></tr>
                            </table>
                        </td>
                    </tr>
                </table>

                {{-- 3. BILL TO + SHIP / PAYMENT --}}
                <table class="g">
                    <colgroup><col style="width:56%"><col style="width:44%"></colgroup>
                    <thead>
                        <tr><th class="sec">Bill To / Ship To</th><th class="sec">Account Summary</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong style="font-size:11.5px;">{{ $customer->customer_name ?? 'Customer' }}</strong>
                                @if(!empty($customer->billing_address))<div>{{ $customer->billing_address }}</div>@endif
                                @if($customerCity)<div>{{ $customerCity }}</div>@endif
                                <div>Phone: {{ $customer->phone ?? '—' }}</div>
                                <div><strong>GSTIN:</strong> {{ $customer->gst_number ?? '—' }}</div>
                            </td>

                            <td class="p0">
                                <table class="inner">
                                    <tr><td class="k">Invoice Total</td><td class="r">{{ $money($sale->grand_total) }}</td></tr>
                                    <tr><td class="k">Amount Paid</td><td class="r">{{ $money($sale->paid_amount) }}</td></tr>
                                    <tr><td class="k">Balance Due</td><td class="r"><strong>{{ $money($sale->balance_amount) }}</strong></td></tr>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>

                {{-- 4. ITEMS --}}
                <table class="g items" style="margin-top:8px;">
                    <colgroup>
                        <col style="width:5%"><col style="width:31%"><col style="width:10%"><col style="width:12%">
                        <col style="width:12%"><col style="width:8%"><col style="width:12%"><col style="width:10%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="c">Sr.</th>
                            <th>Description of Goods</th>
                            <th class="r">Qty</th>
                            <th class="r">Rate</th>
                            <th class="r">Discount</th>
                            <th class="r">GST %</th>
                            <th class="r">Amount</th>
                            <th class="c">SKU</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($sale->items as $index => $item)
                            <tr>
                                <td class="c">{{ $index + 1 }}</td>
                                <td><strong>{{ $item->product_name }}</strong></td>
                                <td class="r nw">{{ $qty($item->quantity) }}</td>
                                <td class="r nw">{{ $money($item->unit_price) }}</td>
                                <td class="r nw">{{ $money($item->discount_amount) }}</td>
                                <td class="r nw">{{ number_format((float) $item->gst_rate, 2) }}%</td>
                                <td class="r nw"><strong>{{ $money($item->total_amount) }}</strong></td>
                                <td class="c" style="font-size:8.5px;">{{ $item->sku ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="2" class="r">TOTAL</td>
                            <td class="r">{{ $qty($totalQty) }}</td>
                            <td></td>
                            <td class="r nw">{{ $money($itemsDiscount) }}</td>
                            <td></td>
                            <td class="r nw">{{ $money($itemsTotal) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                {{-- 5. RATE-WISE GST SUMMARY (only when item amounts exist) --}}
                @if($rateRows->isNotEmpty())
                    <table class="g items keep" style="margin-top:8px;">
                        <colgroup>
                            <col style="width:16%"><col style="width:24%"><col style="width:15%">
                            <col style="width:15%"><col style="width:15%"><col style="width:15%">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="c">GST Rate</th>
                                <th class="r">Taxable Value</th>
                                <th class="r">CGST</th>
                                <th class="r">SGST</th>
                                <th class="r">IGST</th>
                                <th class="r">Total Tax</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rateRows as $row)
                                <tr>
                                    <td class="c"><strong>{{ $row['rate'] }}%</strong></td>
                                    <td class="r nw">{{ $money($row['taxable']) }}</td>
                                    <td class="r nw">{{ $money($row['cgst']) }}</td>
                                    <td class="r nw">{{ $money($row['sgst']) }}</td>
                                    <td class="r nw">{{ $money($row['igst']) }}</td>
                                    <td class="r nw"><strong>{{ $money($row['cgst'] + $row['sgst'] + $row['igst']) }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td class="c">TOTAL</td>
                                <td class="r nw">{{ $money($rateRows->sum('taxable')) }}</td>
                                <td class="r nw">{{ $money($rateRows->sum('cgst')) }}</td>
                                <td class="r nw">{{ $money($rateRows->sum('sgst')) }}</td>
                                <td class="r nw">{{ $money($rateRows->sum('igst')) }}</td>
                                <td class="r nw">{{ $money($rateRows->sum('cgst') + $rateRows->sum('sgst') + $rateRows->sum('igst')) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                @endif

                {{-- 6. WORDS + PAYMENTS | SUMMARY --}}
                <table class="g keep" style="margin-top:8px;">
                    <colgroup><col style="width:58%"><col style="width:42%"></colgroup>
                    <tr>
                        <td>
                            <span class="lbl">Amount in Words</span>
                            <div class="words">{{ $amountInWords($sale->grand_total) }}</div>

                            <span class="lbl" style="margin-top:9px;">Payment Details</span>
                            <table class="g items" style="margin-top:3px;">
                                <colgroup><col style="width:22%"><col style="width:28%"><col style="width:25%"><col style="width:25%"></colgroup>
                                <thead>
                                    <tr><th>Date</th><th>Payment No.</th><th>Method</th><th class="r">Amount</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($sale->payments as $payment)
                                        <tr>
                                            <td class="nw">{{ \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') }}</td>
                                            <td>{{ $payment->payment_number ?? '—' }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                            <td class="r nw">{{ $money($payment->amount) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="c muted">No payment recorded.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </td>

                        <td class="p0">
                            <table class="inner sum">
                                <tr><td>Subtotal</td><td>{{ $money($sale->subtotal) }}</td></tr>
                                <tr><td>Discount</td><td>- {{ $money($sale->discount_amount) }}</td></tr>
                                <tr><td>Taxable Amount</td><td>{{ $money($sale->taxable_amount) }}</td></tr>
                                <tr><td>CGST</td><td>{{ $money($sale->cgst_amount) }}</td></tr>
                                <tr><td>SGST</td><td>{{ $money($sale->sgst_amount) }}</td></tr>
                                <tr><td>IGST</td><td>{{ $money($sale->igst_amount) }}</td></tr>
                                @if((float) ($sale->other_charges ?? 0) > 0)
                                    <tr><td>Other Charges</td><td>{{ $money($sale->other_charges) }}</td></tr>
                                @endif
                                @if((float) ($sale->round_off ?? 0) != 0)
                                    <tr><td>Round Off</td><td>{{ $money($sale->round_off) }}</td></tr>
                                @endif
                                <tr class="grand"><td>GRAND TOTAL</td><td>{{ $money($sale->grand_total) }}</td></tr>
                                <tr><td>Paid</td><td>{{ $money($sale->paid_amount) }}</td></tr>
                                <tr class="{{ (float) $sale->balance_amount > 0 ? 'due' : 'clear' }}">
                                    <td>Balance Due</td><td>{{ $money($sale->balance_amount) }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                {{-- 7. BANK DETAILS | TERMS (+ NOTES) --}}
                <table class="g keep" style="margin-top:8px;">
                    <colgroup><col style="width:42%"><col style="width:58%"></colgroup>
                    <thead>
                        <tr>
                            <th class="sec">{{ $hasBank ? 'Bank Details' : 'Notes' }}</th>
                            <th class="sec">Terms &amp; Conditions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                @if($hasBank)
                                    @if($bankName)<div><strong>Bank:</strong> {{ $bankName }}</div>@endif
                                    @if($bankAcc)<div><strong>A/c No.:</strong> {{ $bankAcc }}</div>@endif
                                    @if($bankIfsc)<div><strong>IFSC:</strong> {{ $bankIfsc }}</div>@endif
                                    @if($sale->notes)<div style="margin-top:5px;"><strong>Notes:</strong> {{ $sale->notes }}</div>@endif
                                @else
                                    {{ $sale->notes ?: '—' }}
                                @endif
                            </td>
                            <td>
                                <ol class="terms">
                                    <li>Goods once sold will not be taken back or exchanged.</li>
                                    <li>Payment is due by {{ $dueDate ?? 'the agreed date' }}; late payments may attract interest.</li>
                                    <li>Please verify the goods at the time of delivery.</li>
                                    <li>All disputes are subject to local jurisdiction only.</li>
                                </ol>
                            </td>
                        </tr>
                    </tbody>
                </table>

                {{-- 8. SIGNATURES --}}
                <table class="g sign keep" style="margin-top:8px;">
                    <colgroup><col style="width:34%"><col style="width:33%"><col style="width:33%"></colgroup>
                    <tr>
                        <td>Prepared By</td>
                        <td>Customer Signature</td>
                        <td class="r">
                            For {{ $companyName }}<br>
                            <span class="muted" style="font-weight:400;">Authorised Signatory</span>
                        </td>
                    </tr>
                </table>

                {{-- 9. FOOTER --}}
                <table class="g foot keep">
                    <tr>
                        <td>
                            <strong>Thank you for your business.</strong><br>
                            This is a computer-generated invoice · {{ $sale->invoice_number }} · Printed {{ now()->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                </table>

            </div>

        </div>

        {{-- 58MM THERMAL RECEIPT --}}
        <div id="thermal-paper">
            <div class="thermal-header">
                @if($company && $company->logo)
                    <img src="{{ asset('storage/' . $company->logo) }}" alt="Company Logo">
                @endif

                <h2>{{ $companyName }}</h2>

                @if($branchName)
                    <div class="thermal-branch">{{ $branchName }}</div>
                @endif

                @if($addressLine)
                    <div>{{ $addressLine }}</div>
                @endif

                @if($cityLine)
                    <div>{{ $cityLine }}</div>
                @endif

                @if($company?->phone)
                    <div>Phone: {{ $company->phone }}</div>
                @endif

                <strong class="thermal-title">WHOLESALE INVOICE</strong>
            </div>

            <div class="thermal-line"></div>

            <div class="thermal-row">
                <span>Invoice No.</span>
                <strong>{{ $sale->invoice_number }}</strong>
            </div>
            <div class="thermal-row">
                <span>Date</span>
                <strong>{{ $invDate }}</strong>
            </div>
            <div class="thermal-row">
                <span>Customer</span>
                <strong>{{ $customer->customer_name ?? 'Customer' }}</strong>
            </div>

            <div class="thermal-line"></div>

            <table class="thermal-items">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Rate</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $qty($item->quantity) }}</td>
                            <td>{{ $money($item->unit_price) }}</td>
                            <td>{{ $money($item->total_amount) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="thermal-line"></div>

            <div class="thermal-total">
                <div class="thermal-row">
                    <span>Subtotal</span>
                    <span>{{ $money($sale->subtotal) }}</span>
                </div>
                <div class="thermal-row">
                    <span>Discount</span>
                    <span>{{ $money($sale->discount_amount) }}</span>
                </div>
                <div class="thermal-row thermal-grand">
                    <strong>GRAND TOTAL</strong>
                    <strong>{{ $money($sale->grand_total) }}</strong>
                </div>
                <div class="thermal-row">
                    <span>Paid</span>
                    <strong>{{ $money($sale->paid_amount) }}</strong>
                </div>
                <div class="thermal-row">
                    <span>Balance</span>
                    <strong>{{ $money($sale->balance_amount) }}</strong>
                </div>
            </div>

            <div class="thermal-line"></div>

            <div class="thermal-footer">
                <strong>Thank you for your business!</strong>
                <div>We appreciate your trust.</div>
                <div>{{ $companyName }}</div>
            </div>
        </div>
    </div>
</div>

<script>

function printInvoice(format) {
    const selectedFormat = format === 'thermal' ? 'thermal' : 'a4';

    document.documentElement.setAttribute(
        'data-print-format',
        selectedFormat
    );

    let pageStyle = document.getElementById('invoice-page-size');

    if (!pageStyle) {
        pageStyle = document.createElement('style');
        pageStyle.id = 'invoice-page-size';
        document.head.appendChild(pageStyle);
    }

    if (selectedFormat === 'thermal') {
        pageStyle.textContent =
            '@media print { @page { size: 58mm auto; margin: 2mm; } }';
    } else {
        pageStyle.textContent =
            '@media print { @page { size: A4 portrait; margin: 10mm 10mm 12mm; } }';
    }

    requestAnimationFrame(function () {
        requestAnimationFrame(function () {
            window.print();
        });
    });
}

window.addEventListener('afterprint', function () {
    document.documentElement.removeAttribute('data-print-format');
});

</script>

@endsection