<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DebugCategorySeeder extends Seeder
{
    public function run(): void
    {
        $name = 'Debug Category';
        $slug = Str::slug($name);
        DB::table('categories')->updateOrInsert(
            ['slug' => $slug],
            [
                'name' => $name,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $this->command->info('DebugCategorySeeder completed.');
    }
}
