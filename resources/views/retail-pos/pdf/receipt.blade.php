
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 2mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #000;
            line-height: 1.25;
            margin: 0;
        }

        .center { text-align: center; }
        .right { text-align: right; }

        .company {
            font-size: 13px;
            font-weight: bold;
        }

        .heading {
            font-size: 9px;
            font-weight: bold;
        }

        .muted {
            font-size: 7px;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 2px 0;
            vertical-align: top;
        }

        .item {
            padding: 4px 0;
            border-bottom: 1px dashed #aaa;
            page-break-inside: avoid;
        }

        .item-name {
            font-weight: bold;
            font-size: 8px;
        }

        .total {
            font-size: 11px;
            font-weight: bold;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 5px 0;
        }

        .footer {
            margin-top: 8px;
            text-align: center;
        }
    </style>
</head>
<body>

@php
    $money = fn($value) => '&#8377;' . number_format((float) $value, 2);
    $companyName = $sale->company->name ?? config('app.name');
    $branchName = $sale->branch->branch_name ?? '';
@endphp

<div class="center">
    <div class="company">{{ $companyName }}</div>

    @if($branchName)
        <strong>{{ $branchName }}</strong><br>
    @endif

    @if($sale->company?->phone)
        Phone: {{ $sale->company->phone }}<br>
    @endif

    <div class="divider"></div>

    <div class="heading">RETAIL INVOICE</div>
    <strong>{{ $sale->invoice_number }}</strong><br>
    Date: {{ $sale->sale_date?->format('d-m-Y') }}
</div>

<div class="divider"></div>

<strong>CUSTOMER:</strong>
{{ $sale->customer->customer_name ?? 'Walk-in Customer' }}

@if($sale->customer?->phone)
    <br>Phone: {{ $sale->customer->phone }}
@endif

<div class="divider"></div>

<strong>ITEMS</strong>

@foreach($sale->items as $index => $item)
    <div class="item">
        <div class="item-name">
            {{ $index + 1 }}. {{ $item->product_name }}
        </div>

        <div class="muted">
            Size: {{ $item->productVariant?->size?->size_name ?? '-' }}
            | Colour: {{ $item->productVariant?->colour?->colour_name ?? '-' }}
        </div>

        <table>
            <tr>
                <td>
                    {{ $item->quantity }} x
                    {!! $money($item->unit_price) !!}
                </td>
                <td class="right">
                    <strong>{!! $money($item->total_amount) !!}</strong>
                </td>
            </tr>
        </table>

        @if((float) $item->discount_amount > 0)
            <div class="muted">
                Item Discount: {!! $money($item->discount_amount) !!}
            </div>
        @endif
    </div>
@endforeach

<div class="divider"></div>

<table>
    <tr>
        <td>Subtotal</td>
        <td class="right">{!! $money($sale->subtotal) !!}</td>
    </tr>

    @if((float) $sale->discount_amount > 0)
        <tr>
            <td>Discount</td>
            <td class="right">- {!! $money($sale->discount_amount) !!}</td>
        </tr>
    @endif

    @if((float) $sale->other_charges > 0)
        <tr>
            <td>Other Charges</td>
            <td class="right">{!! $money($sale->other_charges) !!}</td>
        </tr>
    @endif

    @if((float) $sale->round_off != 0)
        <tr>
            <td>Round Off</td>
            <td class="right">{!! $money($sale->round_off) !!}</td>
        </tr>
    @endif
</table>

<div class="total">
    <table>
        <tr>
            <td>GRAND TOTAL</td>
            <td class="right">{!! $money($sale->grand_total) !!}</td>
        </tr>
    </table>
</div>

<div class="divider"></div>

<strong>PAYMENT</strong>

@forelse($sale->payments as $payment)
    <table>
        <tr>
            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
            <td class="right">{!! $money($payment->amount) !!}</td>
        </tr>
    </table>
@empty
    <div>No payment recorded.</div>
@endforelse

<div class="divider"></div>

<table>
    <tr>
        <td>Total Paid</td>
        <td class="right">{!! $money($sale->paid_amount) !!}</td>
    </tr>
    <tr>
        <td>Balance</td>
        <td class="right">{!! $money($sale->balance_amount) !!}</td>
    </tr>
</table>

<div class="footer">
    <strong>THANK YOU FOR SHOPPING!</strong><br>
    <span class="muted">Please visit us again.</span>
</div>

</body>
</html>
