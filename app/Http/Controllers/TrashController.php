<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrashController extends Controller
{
    public function index(): View
    {
        $menuItems = MenuItem::onlyTrashed()
            ->with('category')
            ->latest('deleted_at')
            ->paginate(10);

        $categories = Category::onlyTrashed()
            ->latest('deleted_at')
            ->paginate(10);

        return view('trash.index', [
            'menuItems' => $menuItems,
            'categories' => $categories,
        ]);
    }

    public function restoreMenuItem($id): RedirectResponse
    {
        $menuItem = MenuItem::onlyTrashed()->findOrFail($id);
        $menuItem->restore();

        return redirect()
            ->route('trash.index')
            ->with('status', 'Menu item restored successfully.');
    }

    public function forceDeleteMenuItem($id): RedirectResponse
    {
        $menuItem = MenuItem::onlyTrashed()->findOrFail($id);
        
        // Delete photo if exists
        if ($menuItem->photo && Storage::disk('public')->exists($menuItem->photo)) {
            Storage::disk('public')->delete($menuItem->photo);
        }

        $menuItem->forceDelete();

        return redirect()
            ->route('trash.index')
            ->with('status', 'Menu item permanently deleted.');
    }

    public function restoreCategory($id): RedirectResponse
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()
            ->route('trash.index')
            ->with('status', 'Category restored successfully.');
    }

    public function forceDeleteCategory($id): RedirectResponse
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->forceDelete();

        return redirect()
            ->route('trash.index')
            ->with('status', 'Category permanently deleted.');
    }
}
