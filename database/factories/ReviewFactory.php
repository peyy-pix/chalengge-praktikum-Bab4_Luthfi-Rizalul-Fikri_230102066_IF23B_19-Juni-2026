<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        $rating = $this->faker->randomElement(
            array_merge(
                array_fill(0, 40, 5),
                array_fill(0, 30, 4),
                array_fill(0, 20, 3),
                array_fill(0, 10, $this->faker->numberBetween(1, 2))
            )
        );

        return [
            'user_id'    => User::inRandomOrder()->value('id'),
            'product_id' => Product::inRandomOrder()->value('id'),
            'rating'     => $rating,
            'comment'    => $this->faker->optional(0.85)->sentence(rand(8, 18)),
            'created_at' => $this->faker->dateTimeBetween('-12 months', 'now'),
        ];
    }
}
