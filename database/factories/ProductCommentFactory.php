<?php

namespace Database\Factories;

use App\Models\ProductComment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductComment>
 */
class ProductCommentFactory extends Factory
{
    protected $model = ProductComment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        return [
            'user_id'    => \App\Models\User::factory(),
            'comment'    => $this->faker->realTextBetween(15, 150),
        ];
    }
}
