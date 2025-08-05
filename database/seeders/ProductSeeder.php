<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Make sure the manager role exists
        $roles = ['admin', 'manager'];

        $users = User::factory(10)->create()->each(function ($user) use ($roles) {
            $user->assignRole(Arr::random($roles));
        });

        Product::factory()
            ->count(60)
            ->create([
                'user_id' => fn() => $users->random()->id,
            ])
            ->each(function ($product) use ($users) {
                \App\Models\ProductImage::factory()->count(3)->create([
                    'product_id' => $product->id,
                ]);

                \App\Models\ProductComment::factory()->count(2)->create([
                    'product_id' => $product->id,
                    'user_id' => $users->random()->id,
                ]);

                \App\Models\ProductRating::factory()->count(2)->create([
                    'product_id' => $product->id,
                    'user_id' => $users->random()->id,
                ]);
            });
    }
}
