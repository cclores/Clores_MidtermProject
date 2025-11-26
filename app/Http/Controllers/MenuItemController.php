<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuItemController extends Controller
{
    public function index(): View
    {
        $menuItems = MenuItem::with('category')
            ->latest()
            ->paginate(8);

        $categories = Category::orderBy('name')->get();

        $stats = [
            'totalMenuItems' => MenuItem::count(),
            'activeCategories' => Category::count(),
            'availableItems' => MenuItem::where('is_available', true)->count(),
        ];

        $recentItems = MenuItem::orderByDesc('created_at')
            ->limit(3)
            ->get();

        return view('dashboard', [
            'menuItems' => $menuItems,
            'categories' => $categories,
            'stats' => $stats,
            'recentItems' => $recentItems,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, null, 'createMenuItem');

        MenuItem::create($data);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Menu item added successfully.');
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $data = $this->validatedData($request, $menuItem->id, "updateMenuItem{$menuItem->id}");

        $menuItem->update($data);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Menu item removed.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedData(
        Request $request,
        ?int $menuItemId = null,
        ?string $errorBag = null
    ): array {
        $rules = [
            'category_id' => ['nullable', 'exists:categories,id'],
            'item_code' => [
                'required',
                'max:50',
                Rule::unique('menu_items', 'item_code')->ignore($menuItemId),
            ],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'meal_type' => ['required', 'string', 'max:80'],
            'is_available' => ['nullable', 'boolean'],
            'prep_time_minutes' => ['nullable', 'integer', 'min:0', 'max:600'],
            'calories' => ['nullable', 'integer', 'min:0'],
            'spice_level' => ['nullable', 'string', 'max:50'],
            'serving_size' => ['nullable', 'string', 'max:80'],
            'allergens' => ['nullable', 'string'],
        ];

        $data = $errorBag
            ? $request->validateWithBag($errorBag, $rules)
            : $request->validate($rules);

        $data['is_available'] = $request->boolean('is_available');

        return $data;
    }
}
