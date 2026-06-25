<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;

for ($i = 0; $i < 10; $i++) {
    $order = Order::factory()->make();
    echo $order->user_id . PHP_EOL;
}
