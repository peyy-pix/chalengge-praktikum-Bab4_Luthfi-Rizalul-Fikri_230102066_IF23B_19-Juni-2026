<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\DB;

$customers = DB::table('users')
    ->where('role', '!=', 'admin')
    ->orWhereNull('role')
    ->pluck('id')
    ->toArray();

if (count($customers) === 0) {
    echo "No customer users found\n";
    exit(0);
}

$orders = DB::table('orders')->get(['id', 'user_id']);
foreach ($orders as $order) {
    if ($order->user_id === 1) {
        DB::table('orders')->where('id', $order->id)->update([
            'user_id' => $customers[array_rand($customers)],
        ]);
    }
}

echo "Updated orders that belonged to admin to random customers.\n";
