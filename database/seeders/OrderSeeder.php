<?php
// database/seeders/OrderSeeder.php
namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customerCount = User::where('role', '!=', 'admin')
            ->orWhereNull('role')
            ->count();

        if ($customerCount === 0) {
            $this->command->info('Belum ada customer, men-seed UserSeeder dulu...');
            $this->call(UserSeeder::class);
            $customerCount = User::where('role', '!=', 'admin')
                ->orWhereNull('role')
                ->count();
        }

        if ($customerCount < 30) {
            $this->command->info("Hanya ada {$customerCount} customer, men-seed UserSeeder lagi agar cukup untuk order...");
            $this->call(UserSeeder::class);
        }

        if (Product::count() === 0) {
            $this->command->info('Produk kosong, men-seed ProductSeeder dulu...');
            $this->call(ProductSeeder::class);
        }

        if (Product::count() === 0) {
            $this->command->warn('Tidak ada produk! Jalankan ProductSeeder terlebih dahulu.');
            return;
        }

        $this->command->info('Membuat 1000 order beserta items...');

        // Buat dalam chunk agar memori terkontrol.
        foreach (range(1, 10) as $batch) {
            Order::factory()
                ->count(100)
                ->create();

            $this->command->info("Batch {$batch} selesai (100 order).");
        }

        $this->command->info('✅ 1000 order beserta order items berhasil dibuat.');
    }
}
