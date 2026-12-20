<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo cashier/admin user
        User::updateOrCreate(
            ['email' => 'admin@restaurant.test'],
            [
                'name' => 'Admin Cashier',
                'password' => Hash::make('password'),
            ]
        );

        // Sample menu items
        $this->call(MenuItemSeeder::class);
    }
}