<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('menuItems')
            ->orderBy('name')
            ->paginate(6);

        $stats = [
            'unassignedItems' => MenuItem::whereNull('category_id')->count(),
            'recentlyUpdated' => Category::where('updated_at', '>=', now()->subDays(30))->count(),
        ];

        return view('categories.index', [
            'categories' => $categories,
            'stats' => $stats,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, null, 'createCategory');

        Category::create($data);

        return redirect()
            ->route('categories.index')
            ->with('status', 'Category added successfully.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validatedData($request, $category->id, "updateCategory{$category->id}");

        $category->update($data);

        return redirect()
            ->route('categories.index')
            ->with('status', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete(); // Soft delete

        return redirect()
            ->route('categories.index')
            ->with('status', 'Category moved to trash.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedData(
        Request $request,
        ?int $categoryId = null,
        ?string $errorBag = null
    ): array {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('categories', 'name')->ignore($categoryId),
            ],
            'kitchen_station' => ['nullable', 'string', 'max:150'],
            'serving_period' => ['nullable', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
        ];

        return $errorBag
            ? $request->validateWithBag($errorBag, $rules)
            : $request->validate($rules);
    }
}
