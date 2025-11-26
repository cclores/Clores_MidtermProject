<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = collect([
            [
                'name' => 'Appetizers',
                'kitchen_station' => 'Cold Kitchen',
                'serving_period' => 'All-day',
                'icon' => '🥗',
                'description' => 'Shareable starters and salads.',
            ],
            [
                'name' => 'Wood-Fired Grill',
                'kitchen_station' => 'Grill Line',
                'serving_period' => 'Lunch & Dinner',
                'icon' => '🔥',
                'description' => 'Signature meats and seafood from the grill.',
            ],
            [
                'name' => 'Plant-Based',
                'kitchen_station' => 'Veggie Line',
                'serving_period' => 'All-day',
                'icon' => '🌿',
                'description' => 'Vegan-forward mains and bowls.',
            ],
            [
                'name' => 'Pasta & Bowls',
                'kitchen_station' => 'Sauce Station',
                'serving_period' => 'Dinner',
                'icon' => '🍝',
                'description' => 'Comforting noodles and rice bowls.',
            ],
            [
                'name' => 'Desserts',
                'kitchen_station' => 'Pastry Counter',
                'serving_period' => 'Dinner & Late-night',
                'icon' => '🍰',
                'description' => 'Sweet endings baked in-house.',
            ],
        ])
            ->map(fn (array $data) => Category::create($data))
            ->values();

        $menuItems = [
            [
                'item_code' => 'APP-101',
                'name' => 'Crispy Lumpia Trio',
                'description' => 'Hand-rolled vegetable lumpia with calamansi honey dip.',
                'price' => 220,
                'meal_type' => 'All-day',
                'is_available' => true,
                'prep_time_minutes' => 8,
                'calories' => 380,
                'spice_level' => 'Mild',
                'serving_size' => '3 pcs',
                'allergens' => 'gluten, soy',
                'category_id' => $categories[0]->id,
            ],
            [
                'item_code' => 'GRL-210',
                'name' => 'Cedar Plank Salmon',
                'description' => 'Atlantic salmon glazed with muscovado butter and grilled lemons.',
                'price' => 645,
                'meal_type' => 'Dinner',
                'is_available' => true,
                'prep_time_minutes' => 18,
                'calories' => 610,
                'spice_level' => 'Medium',
                'serving_size' => '220g fillet',
                'allergens' => 'fish, dairy',
                'category_id' => $categories[1]->id,
            ],
            [
                'item_code' => 'PLT-305',
                'name' => 'Smoky Adlai Bowl',
                'description' => 'Charred mushrooms, pickled shallots, and coconut crema over adlai grains.',
                'price' => 420,
                'meal_type' => 'Lunch',
                'is_available' => true,
                'prep_time_minutes' => 12,
                'calories' => 540,
                'spice_level' => 'Mild',
                'serving_size' => '450g bowl',
                'allergens' => 'tree nuts',
                'category_id' => $categories[2]->id,
            ],
            [
                'item_code' => 'PST-118',
                'name' => 'Truffle Cream Bucatini',
                'description' => 'House-made pasta tossed in truffle cream, roasted garlic, and pecorino.',
                'price' => 560,
                'meal_type' => 'Dinner',
                'is_available' => true,
                'prep_time_minutes' => 14,
                'calories' => 720,
                'spice_level' => 'Mild',
                'serving_size' => '280g plate',
                'allergens' => 'gluten, dairy',
                'category_id' => $categories[3]->id,
            ],
            [
                'item_code' => 'DES-090',
                'name' => 'Tablea Molten Cake',
                'description' => 'Warm Batangas tablea cake with pandan creme anglaise.',
                'price' => 285,
                'meal_type' => 'Dessert',
                'is_available' => true,
                'prep_time_minutes' => 9,
                'calories' => 430,
                'spice_level' => null,
                'serving_size' => 'Single ramekin',
                'allergens' => 'eggs, dairy',
                'category_id' => $categories[4]->id,
            ],
            [
                'item_code' => 'GRL-215',
                'name' => 'Calamansi Glazed Chicken',
                'description' => 'Split spring chicken lacquered with calamansi soy jus.',
                'price' => 520,
                'meal_type' => 'Dinner',
                'is_available' => false,
                'prep_time_minutes' => 20,
                'calories' => 680,
                'spice_level' => 'Hot',
                'serving_size' => 'Half chicken',
                'allergens' => 'soy',
                'category_id' => $categories[1]->id,
            ],
        ];

        foreach ($menuItems as $menuItem) {
            MenuItem::create($menuItem);
        }
    }
}
