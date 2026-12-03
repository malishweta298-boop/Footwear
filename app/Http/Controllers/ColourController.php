<?php

namespace App\Http\Controllers;

use App\Models\Colour;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ColourController extends Controller
{
    private function companyId(): int
    {
        return (int) auth()->user()->company_id;
    }

    private function colourQuery()
    {
        return Colour::where('company_id', $this->companyId());
    }

    public function index()
    {
        $colours = $this->colourQuery()
            ->withCount('variants')
            ->orderBy('colour_name')
            ->paginate(15);

        return view('colours.index', compact('colours'));
    }

    public function create()
    {
        return view('colours.create');
    }

    public function store(Request $request)
    {
        $companyId = $this->companyId();

        $data = $request->validate([
            'colour_name' => ['required', 'string', 'max:100'],
            'colour_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('colours', 'colour_code')
                    ->where('company_id', $companyId),
            ],
            'hex_code' => [
                'nullable',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        Colour::create([
            ...$data,
            'company_id' => $companyId,
        ]);

        return redirect()
            ->route('colours.index')
            ->with('success', 'Colour created successfully.');
    }

    public function edit(Colour $colour)
    {
        $colour = $this->colourQuery()->findOrFail($colour->id);

        return view('colours.edit', compact('colour'));
    }

    public function update(Request $request, Colour $colour)
    {
        $colour = $this->colourQuery()->findOrFail($colour->id);

        $companyId = $this->companyId();

        $data = $request->validate([
            'colour_name' => ['required', 'string', 'max:100'],
            'colour_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('colours', 'colour_code')
                    ->where('company_id', $companyId)
                    ->ignore($colour->id),
            ],
            'hex_code' => [
                'nullable',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        $colour->update($data);

        return redirect()
            ->route('colours.index')
            ->with('success', 'Colour updated successfully.');
    }

    public function destroy(Colour $colour)
    {
        $colour = $this->colourQuery()->findOrFail($colour->id);

        if ($colour->variants()->exists()) {
            return redirect()
                ->route('colours.index')
                ->with('error', 'This colour is assigned to product variants and cannot be deleted.');
        }

        $colour->delete();

        return redirect()
            ->route('colours.index')
            ->with('success', 'Colour deleted successfully.');
    }
}
