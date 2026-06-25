<?php

namespace Database\Factories;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        $types = ['percent', 'fixed'];
        $type  = $this->faker->randomElement($types);

        return [
            'code'           => strtoupper($this->faker->unique()->bothify('COUPON-####')),
            'discount_type'  => $type,
            'discount_value' => $type === 'percent'
                ? $this->faker->numberBetween(5, 30)
                : $this->faker->numberBetween(10000, 250000),
            'min_order'      => $this->faker->randomElement([0, 50000, 100000, 150000, 250000]),
            'expires_at'     => $this->faker->dateTimeBetween('-1 month', '+3 months'),
            'usage_limit'    => $this->faker->numberBetween(10, 500),
            'used_count'     => 0,
        ];
    }
}
