<?php
// database/seeders/UserSeeder.php
 namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userCount = User::count();

        if ($userCount >= 30) {
            $this->command->info("Sudah ada {$userCount} user, tidak ada user baru yang dibuat.");
            return;
        }

        $verifiedCount = User::whereNotNull('email_verified_at')->count();
        $remaining = 30 - $userCount;

        $createVerified = max(0, min(20 - $verifiedCount, $remaining));
        $createUnverified = $remaining - $createVerified;

        if ($createVerified > 0) {
            User::factory()->count($createVerified)->create();
        }

        if ($createUnverified > 0) {
            User::factory()->count($createUnverified)->unverified()->create();
        }

        $totalUsers = $userCount + $remaining;
        $this->command->info("✅ {$remaining} user berhasil dibuat. Total sekarang {$totalUsers} user.");
    }
}

