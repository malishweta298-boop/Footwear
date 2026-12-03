
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            size: A4 portrait;
            margin: 24px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #26364a;
            margin: 0;
            line-height: 1.5;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        .top-bar {
            background: #12294A;
            color: #ffffff;
            padding: 20px 22px;
        }

        .top-bar td {
            vertical-align: middle;
        }

        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #ffffff;
            margin: 0 0 5px;
        }

        .company-info {
            color: #dce8f4;
            font-size: 8px;
            line-height: 1.7;
        }

        .invoice-label {
            color: #a9c8e9;
            font-size: 9px;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .invoice-number {
            font-size: 15px;
            color: #ffffff;
            font-weight: bold;
            margin: 5px 0;
        }

        .invoice-date {
            color: #dce8f4;
            font-size: 9px;
        }

        .accent-line {
            height: 4px;
            background: #3F73AD;
        }

        .invoice-meta {
            margin: 18px 0;
        }

        .invoice-meta td {
            width: 50%;
            vertical-align: top;
            padding: 13px;
            border: 1px solid #dce5ef;
            background: #f7f9fc;
        }

        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #24507F;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .customer-name {
            font-size: 11px;
            font-weight: bold;
            color: #12294A;
            margin-bottom: 4px;
        }

        .muted {
            color: #718096;
        }

        .items-title {
            font-size: 11px;
            color: #12294A;
            font-weight: bold;
            margin: 18px 0 8px;
        }

        .items th {
            background: #17375C;
            color: #ffffff;
            padding: 10px 6px;
            font-size: 8px;
            text-align: left;
            border: 1px solid #17375C;
        }

        .items td {
            padding: 9px 6px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .items tbody tr:nth-child(even) {
            background: #f5f8fc;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .product-name {
            font-weight: bold;
            color: #12294A;
        }

        .product-sku {
            font-size: 7px;
            color: #718096;
        }

        .summary-wrapper {
            margin-top: 18px;
        }

        .summary-wrapper td {
            vertical-align: top;
        }

        .tax-note {
            width: 48%;
            padding: 12px;
            background: #f5f8fc;
            border: 1px solid #dce5ef;
        }

        .totals {
            width: 48%;
            margin-left: auto;
        }

        .totals td {
            padding: 6px 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .total-label {
            color: #53657c;
        }

        .grand-total td {
            background: #12294A;
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
            padding: 11px 9px;
            border: none;
        }

        .payment-title {
            font-size: 11px;
            font-weight: bold;
            color: #12294A;
            margin: 22px 0 8px;
        }

        .payments th {
            background: #eaf0f7;
            color: #17375C;
            padding: 8px;
            text-align: left;
            border: 1px solid #dce5ef;
        }

        .payments td {
            padding: 8px;
            border: 1px solid #dce5ef;
        }

        .payment-summary {
            margin-top: 12px;
            padding: 11px 13px;
            background: #f5f8fc;
            border: 1px solid #dce5ef;
        }

        .payment-summary td {
            padding: 3px 0;
        }

        .footer {
            margin-top: 30px;
            padding-top: 14px;
            border-top: 2px solid #dce5ef;
        }

        .footer td {
            vertical-align: bottom;
        }

        .thank-you {
            color: #12294A;
            font-size: 11px;
            font-weight: bold;
        }

        .signature {
            text-align: right;
            color: #53657c;
        }

        .signature-line {
            border-top: 1px solid #718096;
            width: 160px;
            margin-left: auto;
            margin-top: 35px;
            padding-top: 5px;
        }

        .page-note {
            color: #8492a6;
            font-size: 7px;
            text-align: center;
            margin-top: 18px;
        }

        .avoid-break {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>

@php
    $money = fn($value) => '₹' . number_format((float) $value, 2);

    $companyName = $sale->company->name ?? config('app.name');
    $branchName = $sale->branch->branch_name ?? '';

    $address = $sale->branch->address ?? $sale->company->address ?? '';
    $city = $sale->branch->city ?? $sale->company->city ?? '';
    $state = $sale->branch->state ?? $sale->company->state ?? '';
    $pincode = $sale->branch->pincode ?? $sale->company->pincode ?? '';

    $totalPayments = (float) $sale->payments->sum('amount');
@endphp

<!-- HEADER -->
<table class="top-bar">
    <tr>
        <td width="62%">
            <div class="company-name">{{ $companyName }}</div>

            @if($branchName)
                <strong>{{ $branchName }}</strong><br>
            @endif

            <div class="company-info">
                {{ $address }}<br>

                {{ $city }}
                {{ $state }}
                {{ $pincode }}<br>

                @if($sale->company?->phone)
                    Phone: {{ $sale->company->phone }}<br>
                @endif

                @if($sale->company?->gst_number)
                    GSTIN: {{ $sale->company->gst_number }}
                @endif
            </div>
        </td>

        <td width="38%" class="text-right">
            <div class="invoice-label">TAX INVOICE</div>

            <div class="invoice-number">
                {{ $sale->invoice_number }}
            </div>

            <div class="invoice-date">
                Date:
                {{ $sale->sale_date?->format('d-m-Y') ?? '-' }}
                <br>

                Status: {{ ucfirst($sale->status) }}
            </div>
        </td>
    </tr>
</table>

<div class="accent-line"></div>

<!-- CUSTOMER AND PAYMENT INFORMATION -->
<table class="invoice-meta">
    <tr>
        <td>
            <div class="section-title">Bill To</div>

            <div class="customer-name">
                {{ $sale->customer->customer_name ?? 'Walk-in Customer' }}
            </div>

            @if($sale->customer?->phone)
                Phone: {{ $sale->customer->phone }}<br>
            @endif

            @if($sale->customer?->billing_address)
                {{ $sale->customer->billing_address }}<br>
            @endif

            @if($sale->customer?->gst_number)
                GSTIN: {{ $sale->customer->gst_number }}
            @endif
        </td>

        <td>
            <div class="section-title">Payment Overview</div>

            Payment Status:
            <strong>{{ ucfirst($sale->payment_status) }}</strong><br>

            Paid Amount:
            <strong>{{ $money($sale->paid_amount) }}</strong><br>

            Balance Amount:
            <strong>{{ $money($sale->balance_amount) }}</strong>
        </td>
    </tr>
</table>

<!-- PRODUCT TABLE -->
<div class="items-title">Invoice Items</div>

<table class="items">
    <thead>
        <tr>
            <th width="4%">#</th>
            <th width="25%">Product / SKU</th>
            <th width="14%">Size / Colour</th>
            <th width="8%" class="text-right">Qty</th>
            <th width="12%" class="text-right">Rate</th>
            <th width="12%" class="text-right">Discount</th>
            <th width="9%" class="text-right">GST</th>
            <th width="16%" class="text-right">Amount</th>
        </tr>
    </thead>

    <tbody>
        @foreach($sale->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>
                    <div class="product-name">
                        {{ $item->product_name }}
                    </div>

                    <div class="product-sku">
                        SKU: {{ $item->sku ?? '-' }}
                    </div>
                </td>

                <td>
                    {{ $item->productVariant?->size?->size_name ?? '-' }}
                    /
                    {{ $item->productVariant?->colour?->colour_name ?? '-' }}
                </td>

                <td class="text-right">
                    {{ $item->quantity }}
                </td>

                <td class="text-right">
                    {{ $money($item->unit_price) }}
                </td>

                <td class="text-right">
                    {{ $money($item->discount_amount) }}
                </td>

                <td class="text-right">
                    {{ number_format((float) $item->gst_rate, 2) }}%
                </td>

                <td class="text-right">
                    <strong>{{ $money($item->total_amount) }}</strong>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<!-- TOTALS -->
<table class="summary-wrapper">
    <tr>
        <td width="52%">
            notepad .\resources\views\retail-pos\pdf\a4.blade.php

        <td width="48%">
            <table class="totals">
                <tr>
                    <td class="total-label">Subtotal</td>
                    <td class="text-right">{{ $money($sale->subtotal) }}</td>
                </tr>

                <tr>
                    <td class="total-label">Discount</td>
                    <td class="text-right">{{ $money($sale->discount_amount) }}</td>
                </tr>

                <tr>
                    <td class="total-label">Other Charges</td>
                    <td class="text-right">{{ $money($sale->other_charges) }}</td>
                </tr>

                <tr>
                    <td class="total-label">Round Off</td>
                    <td class="text-right">{{ $money($sale->round_off) }}</td>
                </tr>

                <tr class="grand-total">
                    <td>GRAND TOTAL</td>
                    <td class="text-right">
                        {{ $money($sale->grand_total) }}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<!-- PAYMENT DETAILS -->
<div class="payment-title">Payment Details</div>

<table class="payments">
    <thead>
        <tr>
            <th>Payment Date</th>
            <th>Payment Method</th>
            <th>Reference</th>
            <th class="text-right">Amount</th>
        </tr>
    </thead>

    <tbody>
        @forelse($sale->payments as $payment)
            <tr>
                <td>
                    {{ $payment->payment_date?->format('d-m-Y') ?? '-' }}
                </td>

                <td>
                    {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                </td>

                <td>
                    {{ $payment->transaction_reference ?? '-' }}
                </td>

                <td class="text-right">
                    {{ $money($payment->amount) }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">
                    No payment recorded.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- FOOTER -->
<div class="footer avoid-break">
    <table>
        <tr>
            <td width="55%">
                <div class="thank-you">
                    Thank you for shopping with us!
                </div>

                <span class="muted">
                    For size exchange or returns, please contact the branch.
                </span>
            </td>

            <td width="45%">
                <div class="signature">
                    <div class="signature-line">
                        Authorized Signature
                    </div>
                </div>
            </td>
        </tr>
    </table>
</div>

<div class="page-note">
    This is a computer-generated invoice.
</div>

</body>
</html>
