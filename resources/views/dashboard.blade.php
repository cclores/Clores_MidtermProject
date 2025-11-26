<x-layouts.app :title="__('Restaurant Dashboard')">
    @php
        $mealTypes = ['Breakfast', 'Lunch', 'Dinner', 'All-day', 'Dessert', 'Beverage'];
        $spiceLevels = ['Mild', 'Medium', 'Hot', 'Extra Hot'];
    @endphp

    <div class="space-y-8">
        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-100">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-zinc-500">Total Menu Items</p>
                <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">
                    {{ number_format($stats['totalMenuItems']) }}
                </p>
                <p class="text-xs text-zinc-500">Across every menu section</p>
            </div>
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-zinc-500">Active Categories</p>
                <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">
                    {{ number_format($stats['activeCategories']) }}
                </p>
                <p class="text-xs text-zinc-500">Serving at least one dish</p>
            </div>
            <div class="rounded-2xl border border-indigo-200 bg-indigo-50 p-6 shadow-sm dark:border-indigo-800 dark:bg-indigo-900/40">
                <p class="text-sm font-medium text-indigo-700 dark:text-indigo-200">Available Today</p>
                <p class="mt-3 text-3xl font-semibold text-indigo-900 dark:text-white">
                    {{ number_format($stats['availableItems']) }}
                </p>
                <p class="text-xs text-indigo-700/80 dark:text-indigo-100/70">Kitchen-ready dishes</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Add Menu Item</h2>
                        <p class="text-sm text-zinc-500">Publish a new dish with pricing, availability, and category.</p>
                    </div>
                    <span class="text-xs font-semibold uppercase text-emerald-600">Kitchen Form</span>
                </div>

                @if ($errors->getBag('createMenuItem')->isNotEmpty())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700 dark:border-rose-800 dark:bg-rose-900/40 dark:text-rose-100">
                        <p class="font-semibold">Please correct the fields below.</p>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->getBag('createMenuItem')->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('menu-items.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Dish Code</label>
                            <input
                                type="text"
                                name="item_code"
                                value="{{ old('item_code') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder=""
                                required
                            />
                            @error('item_code', 'createMenuItem')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Dish Name</label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder=""
                                required
                            />
                            @error('name', 'createMenuItem')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Category</label>
                            <select
                                name="category_id"
                                class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            >
                                <option value="">Uncategorized</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id', 'createMenuItem')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Meal Type</label>
                            <select
                                name="meal_type"
                                class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                required
                            >
                                <option value="">Select meal type</option>
                                @foreach ($mealTypes as $type)
                                    <option value="{{ $type }}" @selected(old('meal_type') === $type)>{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('meal_type', 'createMenuItem')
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
                                value="{{ old('price') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="450.00"
                                required
                            />
                            @error('price', 'createMenuItem')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Serving Size</label>
                            <input
                                type="text"
                                name="serving_size"
                                value="{{ old('serving_size') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder=""
                            />
                            @error('serving_size', 'createMenuItem')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Prep Time (mins)</label>
                            <input
                                type="number"
                                min="0"
                                name="prep_time_minutes"
                                value="{{ old('prep_time_minutes') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="15"
                            />
                            @error('prep_time_minutes', 'createMenuItem')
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
                                value="{{ old('calories') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="520"
                            />
                            @error('calories', 'createMenuItem')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Spice Level</label>
                            <select
                                name="spice_level"
                                class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            >
                                <option value="">No heat</option>
                                @foreach ($spiceLevels as $level)
                                    <option value="{{ $level }}" @selected(old('spice_level') === $level)>{{ $level }}</option>
                                @endforeach
                            </select>
                            @error('spice_level', 'createMenuItem')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-zinc-200 px-3 py-3 dark:border-zinc-700">
                            <div class="flex items-center gap-2">
                                <input
                                    type="checkbox"
                                    name="is_available"
                                    value="1"
                                    class="h-4 w-4 rounded border-zinc-300 text-indigo-600 focus:ring-indigo-500"
                                    @checked(old('is_available', true))
                                />
                                <span class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Available today</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Description</label>
                        <textarea
                            name="description"
                            rows="3"
                            class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            placeholder="Highlight key ingredients and plating notes."
                        >{{ old('description') }}</textarea>
                        @error('description', 'createMenuItem')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Allergens</label>
                        <textarea
                            name="allergens"
                            rows="2"
                            class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            placeholder="Contains gluten, dairy, shellfish..."
                        >{{ old('allergens') }}</textarea>
                        @error('allergens', 'createMenuItem')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end">
                        <button
                            type="submit"
                            class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                            Save Dish
                        </button>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Featured Specials</h2>
                <p class="text-sm text-zinc-500">Latest dishes added to the menu.</p>

                <ul class="mt-5 space-y-4">
                    @forelse ($recentItems as $item)
                        <li class="rounded-xl border border-zinc-200 p-3 text-sm dark:border-zinc-700">
                            <p class="font-semibold text-zinc-900 dark:text-white">{{ $item->name }}</p>
                            <p class="text-xs text-zinc-500">{{ $item->meal_type }} · {{ $item->category->name ?? 'Uncategorized' }}</p>
                            <p class="text-xs text-zinc-500">₱{{ number_format($item->price, 2) }} · Added {{ $item->created_at?->diffForHumans() }}</p>
                        </li>
                    @empty
                        <li class="rounded-xl border border-dashed border-zinc-300 p-4 text-sm text-zinc-500 dark:border-zinc-700">
                            No dishes have been added yet.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Menu Inventory</h2>
                    <p class="text-sm text-zinc-500">Track every dish with pricing, availability, and prep details.</p>
                </div>
                <span class="text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ $menuItems->total() }} dishes</span>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-700">
                    <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-800 dark:text-zinc-300">
                        <tr>
                            <th class="px-4 py-3 text-left">Dish</th>
                            <th class="px-4 py-3 text-left">Category</th>
                            <th class="px-4 py-3 text-left">Meal</th>
                            <th class="px-4 py-3 text-left">Price</th>
                            <th class="px-4 py-3 text-left">Availability</th>
                            <th class="px-4 py-3 text-left">Prep</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse ($menuItems as $menuItem)
                            @php
                                $bag = "updateMenuItem{$menuItem->id}";
                                $bagHasErrors = $errors->getBag($bag)->isNotEmpty();
                            @endphp
                            <tr class="align-top">
                                <td class="px-4 py-4">
                                    <div class="font-semibold text-zinc-900 dark:text-white">{{ $menuItem->name }}</div>
                                    <div class="text-xs text-zinc-500">{{ $menuItem->item_code }} · {{ $menuItem->serving_size ?? 'Portion TBD' }}</div>
                                </td>
                                <td class="px-4 py-4 text-zinc-700 dark:text-zinc-100">
                                    {{ $menuItem->category->name ?? 'Uncategorized' }}
                                </td>
                                <td class="px-4 py-4 text-zinc-700 dark:text-zinc-100">
                                    {{ $menuItem->meal_type }}
                                </td>
                                <td class="px-4 py-4 text-zinc-700 dark:text-zinc-100">
                                    ₱{{ number_format($menuItem->price, 2) }}
                                </td>
                                <td class="px-4 py-4 text-zinc-700 dark:text-zinc-100">
                                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium {{ $menuItem->is_available ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-100' : 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-100' }}">
                                        <span class="h-2 w-2 rounded-full {{ $menuItem->is_available ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                        {{ $menuItem->is_available ? 'Available' : '86\'d' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-zinc-700 dark:text-zinc-100">
                                    {{ $menuItem->prep_time_minutes ? $menuItem->prep_time_minutes . ' mins' : '—' }}
                                </td>
                                <td class="px-4 py-4">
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
                                        <form method="POST" action="{{ route('menu-items.update', $menuItem) }}" class="space-y-4">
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
                                <td colspan="7" class="px-4 py-6 text-center text-sm text-zinc-500 dark:text-zinc-300">
                                    No menu items yet. Use the form above to add the first dish.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $menuItems->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
