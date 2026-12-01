<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create categories
        Category::factory(5)->create();

        // Create products
        Product::factory(20)->create();

        // Create customers
        Customer::factory(10)->create();

        // Create test users
        User::factory()->create([
            'username' => 'testuser',
        ]);

        User::factory()->create([
            'username' => 'sira',
            'password' => bcrypt('123'),
        ]);
    }
}
