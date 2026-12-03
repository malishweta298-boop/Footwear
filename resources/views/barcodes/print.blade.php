<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ZAPCODEX - Barcode Printing</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #102542;
            background: #f1f3f5;
        }

        .toolbar {
            display: flex;
            justify-content: center;
            gap: 12px;
            padding: 15px;
        }

        .toolbar button {
            border: 0;
            padding: 11px 24px;
            border-radius: 6px;
            color: white;
            background: #1E3A5F;
            font-weight: bold;
            cursor: pointer;
        }

        .toolbar .close {
            background: #777;
        }

        .print-area {
            width: 194mm;
            margin: 0 auto;
            background: white;
        }

        .label-grid {
            display: grid;
            grid-template-columns: repeat(3, 62mm);
            grid-auto-rows: 29mm;
            gap: 2mm;
            justify-content: center;
        }

        .barcode-label {
            width: 62mm;
            height: 29mm;
            border: 1px solid #ccc;
            border-radius: 2mm;
            padding: 2mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            text-align: center;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .product-name {
            font-size: 9px;
            font-weight: bold;
            width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .variant-details {
            font-size: 8px;
            margin: 1mm 0;
        }

        .barcode-image {
            width: 100%;
            height: 12mm;
        }

        .barcode-image svg {
            display: block;
            width: 100%;
            height: 12mm;
        }

        .barcode-number {
            font-family: monospace;
            font-size: 8px;
            letter-spacing: 1px;
        }

        @media print {
            body {
                background: white;
            }

            .toolbar {
                display: none;
            }

            .print-area {
                width: auto;
                margin: 0;
            }
        }
    </style>
</head>

<body>

<div class="toolbar">
    <button onclick="window.print()">Print All Barcodes</button>
    <button class="close" onclick="window.close()">Close</button>
</div>

<div class="print-area">
    <div class="label-grid">

        @foreach($labels as $label)
            @php
                $variant = $label['variant'];
            @endphp

            <div class="barcode-label">

                <div class="product-name">
                    {{ $variant->product->product_name }}
                </div>

                <div class="variant-details">
                    SKU: {{ $variant->sku }}
                    | Size: {{ $variant->size->size_name ?? '—' }}
                    | Colour: {{ $variant->colour->colour_name ?? '—' }}
                </div>

                <div class="barcode-image">
                    {!! $label['barcode'] !!}
                </div>

                <div class="barcode-number">
                    {{ $variant->barcode }}
                </div>

            </div>
        @endforeach

    </div>
</div>

</body>
</html>