<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    private function companyId(): int
    {
        $companyId = auth()->user()?->company_id;

        abort_unless($companyId, 403, 'Company access is required.');

        return (int) $companyId;
    }

    public function index()
    {
        $categories = Category::where('company_id', $this->companyId())
            ->with(['parent', 'children'])
            ->orderBy('category_name')
            ->paginate(15);

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = Category::where('company_id', $this->companyId())
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('category_name')
            ->get();

        return view('categories.create', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $companyId = $this->companyId();

        $data = $request->validate([
            'category_name' => ['required', 'string', 'max:255'],
            'category_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'category_code')
                    ->where('company_id', $companyId),
            ],
            'description' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        if (! empty($data['parent_id'])) {
            $parentExists = Category::where('company_id', $companyId)
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->whereKey($data['parent_id'])
                ->exists();

            if (! $parentExists) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'parent_id' => 'Please select a valid parent category.',
                    ]);
            }
        }

        Category::create([
            'company_id' => $companyId,
            'category_name' => trim($data['category_name']),
            'category_code' => strtoupper(trim($data['category_code'])),
            'description' => $data['description'] ?? null,
            'parent_id' => $data['parent_id'] ?? null,
            'is_active' => $data['is_active'],
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        $this->authorizeCategory($category);

        $category->load(['parent', 'children']);

        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        $this->authorizeCategory($category);

        $parentCategories = Category::where('company_id', $this->companyId())
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->where('id', '!=', $category->id)
            ->orderBy('category_name')
            ->get();

        return view('categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category)
    {
        $this->authorizeCategory($category);

        $companyId = $this->companyId();

        $data = $request->validate([
            'category_name' => ['required', 'string', 'max:255'],
            'category_code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'category_code')
                    ->where('company_id', $companyId)
                    ->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'integer'],
            'is_active' => ['required', 'boolean'],
        ]);

        if (! empty($data['parent_id'])) {
            $parentExists = Category::where('company_id', $companyId)
                ->whereNull('parent_id')
                ->where('is_active', true)
                ->whereKey($data['parent_id'])
                ->where('id', '!=', $category->id)
                ->exists();

            if (! $parentExists) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'parent_id' => 'Please select a valid parent category.',
                    ]);
            }
        }

        if ($category->children()->exists() && ! empty($data['parent_id'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'parent_id' => 'A parent category cannot be converted into a subcategory while it has subcategories.',
                ]);
        }

        $category->update([
            'category_name' => trim($data['category_name']),
            'category_code' => strtoupper(trim($data['category_code'])),
            'description' => $data['description'] ?? null,
            'parent_id' => $data['parent_id'] ?? null,
            'is_active' => $data['is_active'],
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $this->authorizeCategory($category);

        if ($category->children()->exists()) {
            return back()->with(
                'error',
                'This category has subcategories. Delete or move them first.'
            );
        }

        if ($category->products()->exists()) {
            return back()->with(
                'error',
                'This category is assigned to products and cannot be deleted.'
            );
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    private function authorizeCategory(Category $category): void
    {
        abort_unless(
            (int) $category->company_id === $this->companyId(),
            403,
            'You are not allowed to access this category.'
        );
    }
}
