<x-layouts.app :title="__('Trash')">
    <div class="space-y-8">
        @if (session('status'))
            <div class="rounded-xl border-2 border-emerald-300 bg-gradient-to-r from-emerald-50 to-green-50 px-4 py-3 text-emerald-900 shadow-md dark:border-emerald-700 dark:from-emerald-900/30 dark:to-green-900/30 dark:text-emerald-100">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-semibold">{{ session('status') }}</span>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="mb-6">
                <h2 class="section-title bg-gradient-to-r from-red-600 to-orange-600 bg-clip-text text-transparent">🗑️ Trash Management</h2>
                <p class="section-subtitle">Restore or permanently delete soft-deleted records.</p>
            </div>

            <!-- Menu Items Trash -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Deleted Menu Items</h3>
                
                @if($menuItems->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr>
                                    <th class="table-header">Dish</th>
                                    <th class="table-header">Category</th>
                                    <th class="table-header">Deleted At</th>
                                    <th class="table-header">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($menuItems as $menuItem)
                                    <tr class="align-top hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                        <td class="table-cell">
                                            <div class="font-semibold text-gray-900 dark:text-white">{{ $menuItem->name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $menuItem->item_code }}</div>
                                        </td>
                                        <td class="table-cell">
                                            {{ $menuItem->category->name ?? 'Uncategorized' }}
                                        </td>
                                        <td class="table-cell">
                                            <span class="text-xs text-gray-600 dark:text-gray-300">{{ $menuItem->deleted_at->format('M d, Y h:i A') }}</span>
                                        </td>
                                        <td class="table-cell">
                                            <div class="flex flex-wrap gap-2">
                                                <form
                                                    method="POST"
                                                    action="{{ route('trash.menu-items.restore', $menuItem->id) }}"
                                                >
                                                    @csrf
                                                    <flux:button size="sm" variant="filled" type="submit">
                                                        Restore
                                                    </flux:button>
                                                </form>

                                                <form
                                                    method="POST"
                                                    action="{{ route('trash.menu-items.force-delete', $menuItem->id) }}"
                                                    onsubmit="return confirm('Permanently delete {{ $menuItem->name }}? This action cannot be undone.');"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <flux:button size="sm" variant="danger" type="submit">
                                                        Delete Permanently
                                                    </flux:button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($menuItems->hasPages())
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            {{ $menuItems->links() }}
                        </div>
                    @endif
                @else
                    <div class="rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-600">
                        <p class="text-sm text-gray-500 dark:text-gray-400">No deleted menu items found.</p>
                    </div>
                @endif
            </div>

            <!-- Categories Trash -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Deleted Categories</h3>
                
                @if($categories->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr>
                                    <th class="table-header">Category</th>
                                    <th class="table-header">Deleted At</th>
                                    <th class="table-header">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $category)
                                    <tr class="align-top hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                        <td class="table-cell">
                                            <div class="font-semibold text-gray-900 dark:text-white">
                                                {{ $category->icon ?? '🍽️' }} {{ $category->name }}
                                            </div>
                                        </td>
                                        <td class="table-cell">
                                            <span class="text-xs text-gray-600 dark:text-gray-300">{{ $category->deleted_at->format('M d, Y h:i A') }}</span>
                                        </td>
                                        <td class="table-cell">
                                            <div class="flex flex-wrap gap-2">
                                                <form
                                                    method="POST"
                                                    action="{{ route('trash.categories.restore', $category->id) }}"
                                                >
                                                    @csrf
                                                    <flux:button size="sm" variant="filled" type="submit">
                                                        Restore
                                                    </flux:button>
                                                </form>

                                                <form
                                                    method="POST"
                                                    action="{{ route('trash.categories.force-delete', $category->id) }}"
                                                    onsubmit="return confirm('Permanently delete {{ $category->name }}? This action cannot be undone.');"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <flux:button size="sm" variant="danger" type="submit">
                                                        Delete Permanently
                                                    </flux:button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($categories->hasPages())
                        <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            {{ $categories->links() }}
                        </div>
                    @endif
                @else
                    <div class="rounded-lg border border-dashed border-gray-300 p-8 text-center dark:border-gray-600">
                        <p class="text-sm text-gray-500 dark:text-gray-400">No deleted categories found.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
