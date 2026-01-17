<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuItemController extends Controller
{
    public function index(Request $request): View
    {
        $query = MenuItem::with('category');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }

        $menuItems = $query->latest()->paginate(8)->withQueryString();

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
            'search' => $request->get('search', ''),
            'selectedCategory' => $request->get('category_id', ''),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, null, 'createMenuItem');

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $path = $photo->storeAs('menu_items', $filename, 'public');
            $data['photo'] = $path;
        }

        MenuItem::create($data);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Menu item added successfully.');
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $data = $this->validatedData($request, $menuItem->id, "updateMenuItem{$menuItem->id}");

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($menuItem->photo && Storage::disk('public')->exists($menuItem->photo)) {
                Storage::disk('public')->delete($menuItem->photo);
            }

            $photo = $request->file('photo');
            $filename = time() . '_' . $photo->getClientOriginalName();
            $path = $photo->storeAs('menu_items', $filename, 'public');
            $data['photo'] = $path;
        }

        $menuItem->update($data);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete(); // Soft delete

        return redirect()
            ->route('dashboard')
            ->with('status', 'Menu item moved to trash.');
    }

    public function exportPdf(Request $request)
    {
        $query = MenuItem::with('category');

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->get('category_id'));
        }

        $menuItems = $query->latest()->get();

        $pdf = Pdf::loadView('pdf.menu-items', [
            'menuItems' => $menuItems,
            'search' => $request->get('search', ''),
            'category' => $request->filled('category_id') 
                ? Category::find($request->get('category_id')) 
                : null,
        ]);

        $filename = 'menu_items_' . now()->format('Y-m-d_His') . '.pdf';

        return $pdf->download($filename);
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
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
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
