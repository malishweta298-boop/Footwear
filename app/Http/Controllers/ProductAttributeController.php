<?php

namespace App\Http\Controllers;

use App\Models\Colour;
use App\Models\Size;

class ProductAttributeController extends Controller
{
    public function index()
    {
        $companyId = (int) auth()->user()->company_id;

        abort_if(! $companyId, 403);

        $sizes = Size::where('company_id', $companyId)
            ->withCount('variants')
            ->orderBy('size_system')
            ->orderBy('sort_order')
            ->orderBy('size_name')
            ->paginate(10, ['*'], 'sizes_page');

        $colours = Colour::where('company_id', $companyId)
            ->withCount('variants')
            ->orderBy('colour_name')
            ->paginate(10, ['*'], 'colours_page');

        return view('product-attributes.index', compact('sizes', 'colours'));
    }
}
