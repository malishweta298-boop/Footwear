<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorSVG;

class BarcodeController extends Controller
{
    private function companyId(): int
    {
        return (int) auth()->user()->company_id;
    }

    private function variantQuery()
    {
        return ProductVariant::query()
            ->whereHas('product', function ($query) {
                $query->where('company_id', $this->companyId());
            })
            ->whereNotNull('barcode')
            ->where('barcode', '!=', '');
    }

    public function index(Request $request)
    {
        $search = $request->input('search');

        $variants = $this->variantQuery()
            ->with(['product', 'size', 'colour'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('barcode', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhereHas('product', function ($productQuery) use ($search) {
                            $productQuery->where('product_name', 'like', "%{$search}%")
                                ->orWhere('product_code', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('barcodes.index', compact('variants', 'search'));
    }

    public function print(Request $request)
    {
        $data = $request->validate([
            'quantities' => ['required', 'array', 'min:1'],
            'quantities.*' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $variantIds = array_keys($data['quantities']);

        $variants = $this->variantQuery()
            ->with(['product', 'size', 'colour'])
            ->whereIn('id', $variantIds)
            ->get()
            ->keyBy('id');

        if ($variants->count() !== count(array_unique($variantIds))) {
            abort(403, 'One or more selected variants are invalid.');
        }

        $generator = new BarcodeGeneratorSVG;

        $labels = [];

        foreach ($data['quantities'] as $variantId => $quantity) {
            $variant = $variants->get($variantId);

            if (! $variant) {
                abort(403);
            }

            $barcode = $generator->getBarcode(
                (string) $variant->barcode,
                $generator::TYPE_CODE_128,
                2,
                55
            );

            for ($i = 0; $i < (int) $quantity; $i++) {
                $labels[] = [
                    'variant' => $variant,
                    'barcode' => $barcode,
                ];
            }
        }

        return view('barcodes.print', compact('labels'));
    }
}
