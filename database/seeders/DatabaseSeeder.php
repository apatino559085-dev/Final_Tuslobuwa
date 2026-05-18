<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Users safely
        User::firstOrCreate(
            ['username' => 'owner'],
            ['name' => 'Owner', 'password' => Hash::make('password'), 'role' => 'owner', 'is_active' => true]
        );

        User::firstOrCreate(
            ['username' => 'cashier'],
            ['name' => 'Cashier', 'password' => Hash::make('password'), 'role' => 'cashier', 'is_active' => true]
        );

        // Seed some initial products if none exist
        if (Product::count() == 0) {
            Product::create([
                'name' => 'Classic Tuslob Buwa',
                'description' => 'A traditional Filipino street food experience featuring pork brain, liver, and spices.',
                'type' => 'pork',
                'price' => 150.00,
                'is_available' => true,
            ]);

            Product::create([
                'name' => 'Pork BBQ',
                'description' => 'Grilled pork skewers marinated in our special sweet and savory sauce.',
                'type' => 'pork',
                'price' => 15.00,
                'is_available' => true,
            ]);

            Product::create([
                'name' => 'Garlic Rice',
                'description' => 'Fragrant fried rice topped with toasted garlic bits.',
                'type' => 'rice',
                'price' => 20.00,
                'is_available' => true,
            ]);

            Product::create([
                'name' => 'Iced Tea',
                'description' => 'Refreshing house-blend iced tea.',
                'type' => 'beverage',
                'price' => 30.00,
                'is_available' => true,
            ]);
        }
    }
}