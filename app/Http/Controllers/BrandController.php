<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BrandController extends Controller
{
    private function companyId(): int
    {
        $companyId = auth()->user()->company_id;

        abort_if(! $companyId, 403, 'Company not assigned.');

        return (int) $companyId;
    }

    public function index()
    {
        $brands = Brand::where('company_id', $this->companyId())
            ->withCount('products')
            ->latest()
            ->paginate(15);

        return view('brands.index', compact('brands'));
    }

    public function create()
    {
        return view('brands.create');
    }

    public function store(Request $request)
    {
        $companyId = $this->companyId();

        $validated = $request->validate([
            'brand_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands', 'brand_name')
                    ->where('company_id', $companyId),
            ],
            'brand_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('brands', 'brand_code')
                    ->where('company_id', $companyId),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'logo' => ['nullable', 'image', 'max:5120'],
        ]);

        unset($validated['logo']);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('brands', 'public');
        }

        $validated['company_id'] = $companyId;

        Brand::create($validated);

        return redirect()->route('brands.index')
            ->with('success', 'Brand created successfully.');
    }

    public function show(Brand $brand)
    {
        $this->authorizeBrand($brand);

        $brand->loadCount('products');

        return view('brands.show', compact('brand'));
    }

    public function edit(Brand $brand)
    {
        $this->authorizeBrand($brand);

        return view('brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $this->authorizeBrand($brand);

        $companyId = $this->companyId();

        $validated = $request->validate([
            'brand_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands', 'brand_name')
                    ->where('company_id', $companyId)
                    ->ignore($brand->id),
            ],
            'brand_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('brands', 'brand_code')
                    ->where('company_id', $companyId)
                    ->ignore($brand->id),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'logo' => ['nullable', 'image', 'max:5120'],
        ]);

        unset($validated['logo']);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('brands', 'public');
        }

        $brand->update($validated);

        return redirect()->route('brands.index')
            ->with('success', 'Brand updated successfully.');
    }

    public function destroy(Brand $brand)
    {
        $this->authorizeBrand($brand);

        if ($brand->products()->exists()) {
            return back()->with(
                'error',
                'This brand cannot be deleted because products are linked to it.'
            );
        }

        $brand->delete();

        return redirect()->route('brands.index')
            ->with('success', 'Brand deleted successfully.');
    }

    private function authorizeBrand(Brand $brand): void
    {
        abort_unless(
            $brand->company_id === $this->companyId(),
            403,
            'Unauthorized brand access.'
        );
    }
}
