<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    private function companyId(): int
    {
        return (int) auth()->user()->company_id;
    }

    private function unitQuery()
    {
        return Unit::where('company_id', $this->companyId());
    }

    public function index()
    {
        $units = $this->unitQuery()
            ->withCount('products')
            ->orderBy('unit_name')
            ->paginate(15);

        return view('units.index', compact('units'));
    }

    public function create()
    {
        return view('units.create');
    }

    public function store(Request $request)
    {
        $companyId = $this->companyId();

        $data = $request->validate([
            'unit_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('units', 'unit_name')
                    ->where('company_id', $companyId),
            ],
            'unit_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('units', 'unit_code')
                    ->where('company_id', $companyId),
            ],
            'symbol' => ['required', 'string', 'max:20'],
            'is_active' => ['required', 'boolean'],
        ]);

        Unit::create([
            ...$data,
            'company_id' => $companyId,
        ]);

        return redirect()
            ->route('units.index')
            ->with('success', 'Unit created successfully.');
    }

    public function edit(Unit $unit)
    {
        $unit = $this->unitQuery()->findOrFail($unit->id);

        return view('units.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $unit = $this->unitQuery()->findOrFail($unit->id);

        $companyId = $this->companyId();

        $data = $request->validate([
            'unit_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('units', 'unit_name')
                    ->where('company_id', $companyId)
                    ->ignore($unit->id),
            ],
            'unit_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('units', 'unit_code')
                    ->where('company_id', $companyId)
                    ->ignore($unit->id),
            ],
            'symbol' => ['required', 'string', 'max:20'],
            'is_active' => ['required', 'boolean'],
        ]);

        $unit->update($data);

        return redirect()
            ->route('units.index')
            ->with('success', 'Unit updated successfully.');
    }

    public function destroy(Unit $unit)
    {
        $unit = $this->unitQuery()->findOrFail($unit->id);

        if ($unit->products()->exists()) {
            return redirect()
                ->route('units.index')
                ->with('error', 'This unit is assigned to products and cannot be deleted.');
        }

        $unit->delete();

        return redirect()
            ->route('units.index')
            ->with('success', 'Unit deleted successfully.');
    }
}
