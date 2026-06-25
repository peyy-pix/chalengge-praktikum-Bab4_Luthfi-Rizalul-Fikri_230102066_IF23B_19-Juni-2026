<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "Sample using inRandomOrder()->value('id'):\n";
for ($i = 0; $i < 10; $i++) {
    echo User::inRandomOrder()->value('id') . PHP_EOL;
}

echo "\nSample using pluck('id')->random():\n";
$ids = User::pluck('id')->toArray();
for ($i = 0; $i < 10; $i++) {
    echo $ids[array_rand($ids)] . PHP_EOL;
}
