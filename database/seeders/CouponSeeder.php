<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        Coupon::factory()
            ->count(15)
            ->create()
            ->each(fn (Coupon $coupon) => $coupon->update([
                'used_count' => rand(0, (int) $coupon->usage_limit),
            ]));

        $this->command->info('✅ 15 kupon berhasil dibuat.');
    }
}
