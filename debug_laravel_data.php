<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Order;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

function printLine($label, $value) {
    echo $label . ': ' . (is_null($value) ? 'NULL' : $value) . PHP_EOL;
}

printLine('users', User::count());
printLine('orders', Order::count());
printLine('distinct users with orders', Order::distinct('user_id')->count('user_id'));
printLine('orders last 30 days', Order::whereBetween('created_at', [now()->subDays(30)->startOfDay(), now()->endOfDay()])->count());
printLine('orders last 90 days', Order::whereBetween('created_at', [now()->subDays(90)->startOfDay(), now()->endOfDay()])->count());
printLine('orders last 365 days', Order::whereBetween('created_at', [now()->subDays(365)->startOfDay(), now()->endOfDay()])->count());
printLine('reviews', Review::count());
printLine('review distinct products', Review::distinct('product_id')->count('product_id'));
printLine('review avg', Review::avg('rating'));
printLine('review last 30 days', Review::whereBetween('created_at', [now()->subDays(30)->startOfDay(), now()->endOfDay()])->count());

$top = Review::selectRaw('product_id, AVG(rating) AS avg_rating, COUNT(*) AS cnt')
    ->groupBy('product_id')
    ->orderByDesc('avg_rating')
    ->orderByDesc('cnt')
    ->limit(10)
    ->get();

echo 'top 10 review products:' . PHP_EOL;
foreach ($top as $p) {
    echo sprintf('product=%s avg=%.2f cnt=%d' . PHP_EOL, $p->product_id, $p->avg_rating, $p->cnt);
}

$active = Order::selectRaw('user_id, COUNT(*) as total_orders, SUM(total) as total_spent, MAX(created_at) as last_order_at')
    ->groupBy('user_id')
    ->orderByDesc('total_orders')
    ->limit(10)
    ->get();

echo 'top 10 active users:' . PHP_EOL;
foreach ($active as $u) {
    echo sprintf('user=%s orders=%d spent=%s last=%s' . PHP_EOL, $u->user_id, $u->total_orders, $u->total_spent, $u->last_order_at);
}
