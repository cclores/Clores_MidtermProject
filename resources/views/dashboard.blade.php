<x-layouts.app :title="__('Restaurant Dashboard')">
    @php
        $mealTypes = ['Breakfast', 'Lunch', 'Dinner', 'All-day', 'Dessert', 'Beverage'];
        $spiceLevels = ['Mild', 'Medium', 'Hot', 'Extra Hot'];
    @endphp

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
            <!-- KPI Card 1: Total Menu Items -->
            <div class="kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="kpi-label">Total Menu Items</p>
                        <p class="kpi-value">{{ number_format($stats['totalMenuItems']) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Across every menu section</p>
                    </div>
                    <svg class="kpi-icon h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>

            <!-- KPI Card 2: Active Categories -->
            <div class="kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="kpi-label">Active Categories</p>
                        <p class="kpi-value">{{ number_format($stats['activeCategories']) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Serving at least one dish</p>
                    </div>
                    <svg class="kpi-icon h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
            </div>

            <!-- KPI Card 3: Available Today -->
            <div class="kpi-card">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="kpi-label">Available Today</p>
                        <p class="kpi-value">{{ number_format($stats['availableItems']) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Kitchen-ready dishes</p>
                    </div>
                    <svg class="kpi-icon h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 card">
                <div class="mb-6 flex items-start justify-between">
                    <div>
                        <h2 class="section-title">Add Menu Item</h2>
                        <p class="section-subtitle">Publish a new dish with pricing, availability, and category.</p>
                    </div>
                    <span class="inline-block rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 px-4 py-1.5 text-xs font-semibold text-white shadow-md">🍽️ Kitchen Form</span>
                </div>

                @if ($errors->getBag('createMenuItem')->isNotEmpty())
                    <div class="alert alert-error mb-4">
                        <p class="font-semibold">Please correct the fields below.</p>
                        <ul class="list-disc pl-5 mt-2">
                            @foreach ($errors->getBag('createMenuItem')->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('menu-items.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <!-- Basic Information Section -->
                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200 uppercase tracking-wide">Basic Information</h3>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="form-group">
                                <label class="form-label">Dish Code</label>
                                <input
                                    type="text"
                                    name="item_code"
                                    value="{{ old('item_code') }}"
                                    class="form-input"
                                    required
                                />
                                @error('item_code', 'createMenuItem')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Dish Name</label>
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name') }}"
                                    class="form-input"
                                    required
                                />
                                @error('name', 'createMenuItem')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Photo</label>
                            <input
                                type="file"
                                name="photo"
                                accept="image/jpeg,image/jpg,image/png"
                                class="form-input"
                            />
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">JPG/PNG only, max 2MB</p>
                            @error('photo', 'createMenuItem')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Categorization Section -->
                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200 uppercase tracking-wide">Categorization</h3>
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="form-group">
                                <label class="form-label">Category</label>
                                <select
                                    name="category_id"
                                    class="form-select"
                                >
                                    <option value="">Uncategorized</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id', 'createMenuItem')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Meal Type</label>
                                <select
                                    name="meal_type"
                                    class="form-select"
                                    required
                                >
                                    <option value="">Select meal type</option>
                                    @foreach ($mealTypes as $type)
                                        <option value="{{ $type }}" @selected(old('meal_type') === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                                @error('meal_type', 'createMenuItem')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Pricing & Preparation -->
                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200 uppercase tracking-wide">Pricing & Preparation</h3>
                        <div class="grid gap-4 md:grid-cols-3">
                            <div class="form-group">
                                <label class="form-label">Price (₱)</label>
                                <input
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    name="price"
                                    value="{{ old('price') }}"
                                    class="form-input"
                                    placeholder="450.00"
                                    required
                                />
                                @error('price', 'createMenuItem')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Serving Size</label>
                                <input
                                    type="text"
                                    name="serving_size"
                                    value="{{ old('serving_size') }}"
                                    class="form-input"
                                    placeholder="e.g., 1 serving"
                                />
                                @error('serving_size', 'createMenuItem')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Prep Time (mins)</label>
                                <input
                                    type="number"
                                    min="0"
                                    name="prep_time_minutes"
                                    value="{{ old('prep_time_minutes') }}"
                                    class="form-input"
                                    placeholder="15"
                                />
                                @error('prep_time_minutes', 'createMenuItem')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Nutrition & Attributes -->
                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200 uppercase tracking-wide">Nutrition & Attributes</h3>
                        <div class="grid gap-4 md:grid-cols-3">
                            <div class="form-group">
                                <label class="form-label">Calories</label>
                                <input
                                    type="number"
                                    min="0"
                                    name="calories"
                                    value="{{ old('calories') }}"
                                    class="form-input"
                                    placeholder="520"
                                />
                                @error('calories', 'createMenuItem')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Spice Level</label>
                                <select
                                    name="spice_level"
                                    class="form-select"
                                >
                                    <option value="">No heat</option>
                                    @foreach ($spiceLevels as $level)
                                        <option value="{{ $level }}" @selected(old('spice_level') === $level)>{{ $level }}</option>
                                    @endforeach
                                </select>
                                @error('spice_level', 'createMenuItem')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group flex items-center gap-3">
                                <input
                                    type="checkbox"
                                    id="is_available"
                                    name="is_available"
                                    value="1"
                                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                    @checked(old('is_available', true))
                                />
                                <label for="is_available" class="form-label mt-0!">Available today</label>
                            </div>
                        </div>
                    </div>

                    <!-- Description & Allergens -->
                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200 uppercase tracking-wide">Details</h3>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea
                                name="description"
                                rows="3"
                                class="form-input"
                                placeholder="Highlight key ingredients and plating notes."
                            >{{ old('description') }}</textarea>
                            @error('description', 'createMenuItem')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Allergens</label>
                            <textarea
                                name="allergens"
                                rows="2"
                                class="form-input"
                                placeholder="Contains gluten, dairy, shellfish..."
                            >{{ old('allergens') }}</textarea>
                            @error('allergens', 'createMenuItem')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <button
                            type="submit"
                            class="btn-primary"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save Dish
                        </button>
                    </div>
                </form>
            </div>

            <div class="card bg-gradient-to-br from-purple-50 to-pink-50 dark:from-gray-800 dark:to-gray-800 border-purple-200 dark:border-gray-700">
                <h2 class="section-title bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">⭐ Featured Specials</h2>
                <p class="section-subtitle">Latest dishes added to the menu.</p>

                <ul class="mt-5 space-y-3">
                    @forelse ($recentItems as $item)
                        <li class="rounded-lg border-2 border-purple-200 bg-white p-4 text-sm hover:shadow-lg hover:border-purple-300 transition-all duration-200 dark:border-gray-700 dark:bg-gray-800/50">
                            <p class="font-bold text-gray-900 dark:text-white">{{ $item->name }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">{{ $item->meal_type }} · {{ $item->category->name ?? 'Uncategorized' }}</p>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-sm font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">₱{{ number_format($item->price, 2) }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $item->created_at?->diffForHumans() }}</span>
                            </div>
                        </li>
                    @empty
                        <li class="rounded-lg border border-dashed border-gray-300 p-4 text-sm text-gray-500 dark:border-gray-600">
                            No dishes have been added yet.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-6">
                <div>
                    <h2 class="section-title">Menu Inventory</h2>
                    <p class="section-subtitle">Track every dish with pricing, availability, and prep details.</p>
                </div>
                <span class="inline-block rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 px-4 py-1.5 text-xs font-bold text-white shadow-md">{{ $menuItems->total() }} dishes</span>
            </div>

            <!-- Search and Filter Section -->
            <div class="mb-6 p-5 bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 dark:from-gray-800 dark:via-gray-800 dark:to-gray-800 rounded-xl border-2 border-indigo-200 dark:border-gray-700 shadow-lg">
                <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col gap-4 md:flex-row md:items-end">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search by name, code, or description..."
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Filter by Category</label>
                        <select
                            name="category_id"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        >
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($selectedCategory == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button
                            type="submit"
                            class="btn-primary whitespace-nowrap bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            Search
                        </button>
                        @if($search || $selectedCategory)
                            <a
                                href="{{ route('dashboard') }}"
                                class="px-4 py-2 rounded-lg border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                            >
                                Clear
                            </a>
                        @endif
                        <a
                            href="{{ route('menu-items.export-pdf', ['search' => $search, 'category_id' => $selectedCategory]) }}"
                            class="px-4 py-2 rounded-lg bg-gradient-to-r from-red-600 to-pink-600 text-white text-sm font-semibold hover:from-red-700 hover:to-pink-700 flex items-center gap-2 shadow-md transition-all duration-200 hover:shadow-lg hover:-translate-y-0.5"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Export PDF
                        </a>
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr>
                            <th class="table-header">Photo</th>
                            <th class="table-header">Dish</th>
                            <th class="table-header">Category</th>
                            <th class="table-header">Meal</th>
                            <th class="table-header">Price</th>
                            <th class="table-header">Availability</th>
                            <th class="table-header">Prep</th>
                            <th class="table-header">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menuItems as $menuItem)
                            @php
                                $bag = "updateMenuItem{$menuItem->id}";
                                $bagHasErrors = $errors->getBag($bag)->isNotEmpty();
                            @endphp
                            <tr class="align-top hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                <td class="table-cell">
                                    @if($menuItem->photo)
                                        <img 
                                            src="{{ asset('storage/' . $menuItem->photo) }}" 
                                            alt="{{ $menuItem->name }}"
                                            class="h-12 w-12 rounded-full object-cover"
                                        />
                                    @else
                                        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-sm shadow-md">
                                            {{ $menuItem->initials() }}
                                        </div>
                                    @endif
                                </td>
                                <td class="table-cell">
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $menuItem->name }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $menuItem->item_code }} · {{ $menuItem->serving_size ?? 'Portion TBD' }}</div>
                                </td>
                                <td class="table-cell">
                                    {{ $menuItem->category->name ?? 'Uncategorized' }}
                                </td>
                                <td class="table-cell">
                                    {{ $menuItem->meal_type }}
                                </td>
                                <td class="table-cell">
                                    <span class="font-bold text-lg bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">₱{{ number_format($menuItem->price, 2) }}</span>
                                </td>
                                <td class="table-cell">
                                    @if ($menuItem->is_available)
                                        <span class="badge badge-success">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500 inline-block"></span>
                                            Available
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            <span class="h-2 w-2 rounded-full bg-red-500 inline-block"></span>
                                            86'd
                                        </span>
                                    @endif
                                </td>
                                <td class="table-cell">
                                    <span class="text-xs text-gray-600 dark:text-gray-300">{{ $menuItem->prep_time_minutes ? $menuItem->prep_time_minutes . ' min' : '—' }}</span>
                                </td>
                                <td class="table-cell">
                                    <div class="flex flex-wrap gap-2">
                                        <flux:modal.trigger name="edit-menu-item-{{ $menuItem->id }}">
                                            <flux:button
                                                size="sm"
                                                variant="filled"
                                                x-data=""
                                                x-on:click.prevent="$dispatch('open-modal', 'edit-menu-item-{{ $menuItem->id }}')"
                                            >
                                                Edit
                                            </flux:button>
                                        </flux:modal.trigger>

                                        <form
                                            method="POST"
                                            action="{{ route('menu-items.destroy', $menuItem) }}"
                                            onsubmit="return confirm('Delete {{ $menuItem->name }}?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <flux:button size="sm" variant="danger" type="submit">
                                                Delete
                                            </flux:button>
                                        </form>
                                    </div>

                                    <flux:modal
                                        name="edit-menu-item-{{ $menuItem->id }}"
                                        :show="$errors->getBag($bag)->isNotEmpty()"
                                        class="max-w-3xl"
                                    >
                                        <form method="POST" action="{{ route('menu-items.update', $menuItem) }}" enctype="multipart/form-data" class="space-y-4">
                                            @csrf
                                            @method('PUT')

                                            <div class="flex items-start justify-between gap-4">
                                                <div>
                                                    <flux:heading size="lg">Edit {{ $menuItem->name }}</flux:heading>
                                                    <flux:subheading>Update pricing, availability, or description.</flux:subheading>
                                                </div>
                                                <flux:modal.close>
                                                    <flux:button variant="ghost">Close</flux:button>
                                                </flux:modal.close>
                                            </div>

                                            <div class="grid gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Dish Code</label>
                                                    <input
                                                        type="text"
                                                        name="item_code"
                                                        value="{{ $bagHasErrors ? old('item_code') : $menuItem->item_code }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        required
                                                    />
                                                    @error('item_code', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Dish Name</label>
                                                    <input
                                                        type="text"
                                                        name="name"
                                                        value="{{ $bagHasErrors ? old('name') : $menuItem->name }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        required
                                                    />
                                                    @error('name', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Photo</label>
                                                @if($menuItem->photo)
                                                    <div class="mb-2">
                                                        <img 
                                                            src="{{ asset('storage/' . $menuItem->photo) }}" 
                                                            alt="{{ $menuItem->name }}"
                                                            class="h-16 w-16 rounded-full object-cover"
                                                        />
                                                    </div>
                                                @endif
                                                <input
                                                    type="file"
                                                    name="photo"
                                                    accept="image/jpeg,image/jpg,image/png"
                                                    class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                />
                                                <p class="mt-1 text-xs text-zinc-500">JPG/PNG only, max 2MB. Leave empty to keep current photo.</p>
                                                @error('photo', $bag)
                                                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div class="grid gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Category</label>
                                                    @php
                                                        $categoryValue = $bagHasErrors ? old('category_id') : $menuItem->category_id;
                                                    @endphp
                                                    <select
                                                        name="category_id"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    >
                                                        <option value="">Uncategorized</option>
                                                        @foreach ($categories as $category)
                                                            <option value="{{ $category->id }}" @selected($categoryValue == $category->id)>{{ $category->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('category_id', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Meal Type</label>
                                                    @php
                                                        $mealValue = $bagHasErrors ? old('meal_type') : $menuItem->meal_type;
                                                    @endphp
                                                    <select
                                                        name="meal_type"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        required
                                                    >
                                                        @foreach ($mealTypes as $type)
                                                            <option value="{{ $type }}" @selected($mealValue === $type)>{{ $type }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('meal_type', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="grid gap-4 md:grid-cols-3">
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Price (₱)</label>
                                                    <input
                                                        type="number"
                                                        min="0"
                                                        step="0.01"
                                                        name="price"
                                                        value="{{ $bagHasErrors ? old('price') : $menuItem->price }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        required
                                                    />
                                                    @error('price', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Serving Size</label>
                                                    <input
                                                        type="text"
                                                        name="serving_size"
                                                        value="{{ $bagHasErrors ? old('serving_size') : $menuItem->serving_size }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    @error('serving_size', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Prep Time (mins)</label>
                                                    <input
                                                        type="number"
                                                        min="0"
                                                        name="prep_time_minutes"
                                                        value="{{ $bagHasErrors ? old('prep_time_minutes') : $menuItem->prep_time_minutes }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    @error('prep_time_minutes', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="grid gap-4 md:grid-cols-3">
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Calories</label>
                                                    <input
                                                        type="number"
                                                        min="0"
                                                        name="calories"
                                                        value="{{ $bagHasErrors ? old('calories') : $menuItem->calories }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    @error('calories', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Spice Level</label>
                                                    @php
                                                        $spiceValue = $bagHasErrors ? old('spice_level') : $menuItem->spice_level;
                                                    @endphp
                                                    <select
                                                        name="spice_level"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    >
                                                        <option value="">No heat</option>
                                                        @foreach ($spiceLevels as $level)
                                                            <option value="{{ $level }}" @selected($spiceValue === $level)>{{ $level }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('spice_level', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div class="flex items-center gap-3 rounded-xl border border-zinc-200 px-3 py-3 dark:border-zinc-700">
                                                    <input
                                                        type="checkbox"
                                                        name="is_available"
                                                        value="1"
                                                        class="h-4 w-4 rounded border-zinc-300 text-indigo-600 focus:ring-indigo-500"
                                                        @checked($bagHasErrors ? old('is_available') : $menuItem->is_available)
                                                    />
                                                    <span class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Available today</span>
                                                </div>
                                            </div>

                                            <div class="grid gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Description</label>
                                                    <textarea
                                                        name="description"
                                                        rows="3"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    >{{ $bagHasErrors ? old('description') : $menuItem->description }}</textarea>
                                                    @error('description', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Allergens</label>
                                                    <textarea
                                                        name="allergens"
                                                        rows="3"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    >{{ $bagHasErrors ? old('allergens') : $menuItem->allergens }}</textarea>
                                                    @error('allergens', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-end gap-2">
                                                <flux:modal.close>
                                                    <flux:button variant="ghost">Cancel</flux:button>
                                                </flux:modal.close>
                                                <flux:button variant="primary" type="submit">
                                                    Update Dish
                                                </flux:button>
                                            </div>
                                        </form>
                                    </flux:modal>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">No menu items yet. Use the form above to add the first dish.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($menuItems->hasPages())
                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    {{ $menuItems->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
