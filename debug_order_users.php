<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;
use Illuminate\Support\Facades\DB;

$ids = DB::table('orders')->distinct()->pluck('user_id')->toArray();
echo 'distinct order user ids: ' . count($ids) . PHP_EOL;
echo implode(',', array_slice($ids, 0, 20)) . PHP_EOL;

$counts = DB::table('orders')
    ->select('user_id', DB::raw('COUNT(*) as cnt'))
    ->groupBy('user_id')
    ->orderByDesc('cnt')
    ->limit(20)
    ->get();

foreach ($counts as $row) {
    echo sprintf('user=%s count=%s\n', $row->user_id, $row->cnt);
}
