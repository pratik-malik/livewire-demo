<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Make sure the manager role exists
        $managerRole = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'sanctum']);

        // Create 10 manager users
        $managers = User::factory(10)->create()->each(function ($user) use ($managerRole) {
            $user->assignRole($managerRole);
        });

        // Create 50 products
        Product::factory()
            ->count(50)
            ->create([
                'user_id' => fn() => $managers->random()->id,
            ]);
    }
}
