<x-layouts.app :title="__('Menu Categories')">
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

        <div class="grid gap-6 md:grid-cols-3">
            <!-- KPI Card 1: Total Categories -->
            <div class="kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="kpi-label">Categories</p>
                        <p class="kpi-value">{{ number_format($categories->total()) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Menu sections available</p>
                    </div>
                    <svg class="kpi-icon h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                    </svg>
                </div>
            </div>

            <!-- KPI Card 2: Unassigned Dishes -->
            <div class="kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="kpi-label">Unassigned Dishes</p>
                        <p class="kpi-value">{{ number_format($stats['unassignedItems']) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Need a home category</p>
                    </div>
                    <svg class="kpi-icon h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v2m0-4v-2m0 0V9m0 4h2m-2 0h-2"/>
                    </svg>
                </div>
            </div>

            <!-- KPI Card 3: Recently Updated -->
            <div class="kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="kpi-label">Recently Updated</p>
                        <p class="kpi-value">{{ number_format($stats['recentlyUpdated']) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Refreshed in the last 30 days</p>
                    </div>
                    <svg class="kpi-icon h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="card">
                <h2 class="section-title">Add Category</h2>
                <p class="section-subtitle">Group dishes by course, cuisine, or kitchen station.</p>

                @if ($errors->getBag('createCategory')->isNotEmpty())
                    <div class="alert alert-error mt-4">
                        <p class="font-semibold">Please fix the highlighted fields.</p>
                        <ul class="list-disc pl-5 mt-2">
                            @foreach ($errors->getBag('createCategory')->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('categories.store') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Name</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-input"
                            required
                        />
                        @error('name', 'createCategory')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kitchen Station</label>
                        <input
                            type="text"
                            name="kitchen_station"
                            value="{{ old('kitchen_station') }}"
                            class="form-input"
                            placeholder="Grill, Pastry, Salad Bar"
                        />
                        @error('kitchen_station', 'createCategory')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Serving Period</label>
                        <input
                            type="text"
                            name="serving_period"
                            value="{{ old('serving_period') }}"
                            class="form-input"
                            placeholder="Breakfast, All-day, Seasonal"
                        />
                        @error('serving_period', 'createCategory')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Icon / Emoji</label>
                        <input
                            type="text"
                            name="icon"
                            value="{{ old('icon') }}"
                            class="form-input"
                            placeholder="🥗, 🍜, 🍰"
                        />
                        @error('icon', 'createCategory')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea
                            name="description"
                            rows="4"
                            class="form-input"
                            placeholder=""
                        >{{ old('description') }}</textarea>
                        @error('description', 'createCategory')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full btn-primary justify-center"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Create Category
                    </button>
                </form>
            </div>

            <div class="lg:col-span-2 card">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between mb-6">
                    <div>
                        <h2 class="section-title">Category Directory</h2>
                        <p class="section-subtitle">Keep dishes organized by flavor profile and service window.</p>
                    </div>
                    <span class="inline-block rounded-full bg-gradient-to-r from-purple-500 to-pink-500 px-4 py-1.5 text-xs font-bold text-white shadow-md">{{ $categories->total() }} total</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="table-header">Category</th>
                                <th class="table-header">Menu Items</th>
                                <th class="table-header">Serving Details</th>
                                <th class="table-header">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($categories as $category)
                                @php
                                    $bag = "updateCategory{$category->id}";
                                    $bagHasErrors = $errors->getBag($bag)->isNotEmpty();
                                @endphp
                                <tr class="align-top hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="table-cell">
                                        <div class="font-semibold text-gray-900 dark:text-white">
                                            {{ $category->icon ?? '🍽️' }} {{ $category->name }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $category->kitchen_station ?? 'Station TBD' }}</div>
                                    </td>
                                    <td class="table-cell">
                                        <span class="inline-block badge badge-info">{{ $category->menu_items_count }} {{ \Illuminate\Support\Str::plural('dish', $category->menu_items_count) }}</span>
                                    </td>
                                    <td class="table-cell">
                                        <div class="space-y-1">
                                            <span class="block text-xs font-medium text-gray-700 dark:text-gray-300">{{ $category->serving_period ?? 'All day' }}</span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ \Illuminate\Support\Str::limit($category->description ?? 'No description', 60) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <flux:modal.trigger name="edit-category-{{ $category->id }}">
                                                <flux:button
                                                    size="sm"
                                                    variant="filled"
                                                    x-data=""
                                                    x-on:click.prevent="$dispatch('open-modal', 'edit-category-{{ $category->id }}')"
                                                >
                                                    Edit
                                                </flux:button>
                                            </flux:modal.trigger>
                                            <form
                                                method="POST"
                                                action="{{ route('categories.destroy', $category) }}"
                                                onsubmit="return confirm('Delete {{ $category->name }}?');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <flux:button size="sm" variant="danger" type="submit">
                                                    Delete
                                                </flux:button>
                                            </form>
                                        </div>

                                        <flux:modal
                                            name="edit-category-{{ $category->id }}"
                                            :show="$errors->getBag($bag)->isNotEmpty()"
                                            class="max-w-2xl"
                                        >
                                            <form
                                                method="POST"
                                                action="{{ route('categories.update', $category) }}"
                                                class="space-y-4"
                                            >
                                                @csrf
                                                @method('PUT')

                                                <div class="flex items-start justify-between gap-4">
                                                    <div>
                                                        <flux:heading size="lg">Update {{ $category->name }}</flux:heading>
                                                        <flux:subheading>Dial in the details guests see on the menu.</flux:subheading>
                                                    </div>
                                                    <flux:modal.close>
                                                        <flux:button variant="ghost">Close</flux:button>
                                                    </flux:modal.close>
                                                </div>

                                                <div>
                                                    <label class="form-label">Name</label>
                                                    <input
                                                        type="text"
                                                        name="name"
                                                        value="{{ $bagHasErrors ? old('name') : $category->name }}"
                                                        class="form-input"
                                                        required
                                                    />
                                                    @error('name', $bag)
                                                        <p class="form-error">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                                <div class="grid gap-4 md:grid-cols-2">
                                                    <div class="form-group">
                                                        <label class="form-label">Kitchen Station</label>
                                                        <input
                                                            type="text"
                                                            name="kitchen_station"
                                                            value="{{ $bagHasErrors ? old('kitchen_station') : $category->kitchen_station }}"
                                                            class="form-input"
                                                        />
                                                        @error('kitchen_station', $bag)
                                                            <p class="form-error">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-label">Serving Period</label>
                                                        <input
                                                            type="text"
                                                            name="serving_period"
                                                            value="{{ $bagHasErrors ? old('serving_period') : $category->serving_period }}"
                                                            class="form-input"
                                                        />
                                                        @error('serving_period', $bag)
                                                            <p class="form-error">{{ $message }}</p>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label">Icon / Emoji</label>
                                                    <input
                                                        type="text"
                                                        name="icon"
                                                        value="{{ $bagHasErrors ? old('icon') : $category->icon }}"
                                                        class="form-input"
                                                    />
                                                    @error('icon', $bag)
                                                        <p class="form-error">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                                <div class="form-group">
                                                    <label class="form-label">Description</label>
                                                    <textarea
                                                        name="description"
                                                        rows="4"
                                                        class="form-input"
                                                    >{{ $bagHasErrors ? old('description') : $category->description }}</textarea>
                                                    @error('description', $bag)
                                                        <p class="form-error">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                                <div class="flex items-center justify-end gap-2">
                                                    <flux:modal.close>
                                                        <flux:button variant="ghost">Cancel</flux:button>
                                                    </flux:modal.close>
                                                    <flux:button variant="primary" type="submit">
                                                        Update Category
                                                    </flux:button>
                                                </div>
                                            </form>
                                        </flux:modal>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center">
                                        <p class="text-sm text-gray-500 dark:text-gray-400">No categories yet. Use the form on the left to create one.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($categories->hasPages())
                    <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
