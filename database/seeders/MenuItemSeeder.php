<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Veg Burger', 'category' => 'Fast Food', 'price' => 100.00, 'is_available' => true],
            ['name' => 'Cold Coffee', 'category' => 'Beverages', 'price' => 80.00, 'is_available' => true],
            ['name' => 'Paneer Tikka', 'category' => 'Starters', 'price' => 180.00, 'is_available' => true],
            ['name' => 'Masala Dosa', 'category' => 'South Indian', 'price' => 120.00, 'is_available' => true],
            ['name' => 'Veg Biryani', 'category' => 'Main Course', 'price' => 160.00, 'is_available' => true],
            ['name' => 'Gulab Jamun', 'category' => 'Desserts', 'price' => 60.00, 'is_available' => true],
        ];

        foreach ($items as $item) {
            MenuItem::create($item);
        }
    }
}