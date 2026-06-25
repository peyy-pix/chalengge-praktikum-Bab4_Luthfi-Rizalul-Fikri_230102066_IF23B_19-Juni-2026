<?php
// database/seeders/DatabaseSeeder.php- Seeder utama


namespace Database\Seeders;
use Illuminate\Database\Seeder;
 
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: seeder yang punya FK harus dipanggil setelah parent-nya
        $this->call([
            AdminUserSeeder::class,   // 1. User dulu
            UserSeeder::class,        // 2. User
            CategorySeeder::class,    // 3. Kategori
            ProductSeeder::class,     // 4. Produk (butuh kategori)
            OrderSeeder::class,       // 5. Order
            CouponSeeder::class,      // 6. Kupon
            ReviewSeeder::class,      // 7. Review
        ]);
    }
}

