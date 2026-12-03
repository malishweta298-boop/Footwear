<?php

namespace App\Http\Controllers;

use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SizeController extends Controller
{
    private function companyId(): int
    {
        return (int) auth()->user()->company_id;
    }

    private function sizeQuery()
    {
        return Size::where('company_id', $this->companyId());
    }

    public function index()
    {
        $sizes = $this->sizeQuery()
            ->withCount('variants')
            ->orderBy('size_system')
            ->orderBy('sort_order')
            ->orderBy('size_name')
            ->paginate(15);

        return view('sizes.index', compact('sizes'));
    }

    public function create()
    {
        return view('sizes.create');
    }

    public function store(Request $request)
    {
        $companyId = $this->companyId();

        $data = $request->validate([
            'size_name' => ['required', 'string', 'max:100'],
            'size_code' => [
                'required', 'string', 'max:30',
                Rule::unique('sizes', 'size_code')
                    ->where('company_id', $companyId),
            ],
            'size_system' => ['required', 'string', 'max:30'],
            'sort_order' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        Size::create([
            ...$data,
            'company_id' => $companyId,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('sizes.index')
            ->with('success', 'Size created successfully.');
    }

    public function edit(Size $size)
    {
        $size = $this->sizeQuery()->findOrFail($size->id);

        return view('sizes.edit', compact('size'));
    }

    public function update(Request $request, Size $size)
    {
        $size = $this->sizeQuery()->findOrFail($size->id);

        $companyId = $this->companyId();

        $data = $request->validate([
            'size_name' => ['required', 'string', 'max:100'],
            'size_code' => [
                'required', 'string', 'max:30',
                Rule::unique('sizes', 'size_code')
                    ->where('company_id', $companyId)
                    ->ignore($size->id),
            ],
            'size_system' => ['required', 'string', 'max:30'],
            'sort_order' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['required', 'boolean'],
        ]);

        $size->update($data);

        return redirect()
            ->route('sizes.index')
            ->with('success', 'Size updated successfully.');
    }

    public function destroy(Size $size)
    {
        $size = $this->sizeQuery()->findOrFail($size->id);

        if ($size->variants()->exists()) {
            return redirect()
                ->route('sizes.index')
                ->with('error', 'This size is assigned to product variants and cannot be deleted.');
        }

        $size->delete();

        return redirect()
            ->route('sizes.index')
            ->with('success', 'Size deleted successfully.');
    }
}
