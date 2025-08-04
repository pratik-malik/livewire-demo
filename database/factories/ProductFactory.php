<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'     => \App\Models\User::factory(),
            'title'       => fake()->lastName(),
            'price'       => $this->faker->randomFloat(2, 10, 1000),
            'stock'       => $this->faker->numberBetween(0, 100),
            'status'      => $this->faker->randomElement(['1', '0']),
            'category_id' => \App\Models\Category::inRandomOrder()->value('id'),
            'description' => $this->faker->realTextBetween(80, 350),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (\App\Models\Product $product) {
            \App\Models\ProductImage::factory()->count(3)->create([
                'product_id' => $product->id,
            ]);

            \App\Models\ProductComment::factory()->count(2)->create([
                'product_id' => $product->id,
                'user_id' => \App\Models\User::factory(),
            ]);

            \App\Models\ProductRating::factory()->count(2)->create([
                'product_id' => $product->id,
                'user_id' => \App\Models\User::factory(),
            ]);
        });
    }
}
