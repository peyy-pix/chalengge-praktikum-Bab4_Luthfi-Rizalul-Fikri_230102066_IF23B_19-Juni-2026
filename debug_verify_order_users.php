<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$distinct = DB::table('orders')->distinct()->count('user_id');
$top = DB::table('orders')
    ->select('user_id', DB::raw('COUNT(*) as cnt'))
    ->groupBy('user_id')
    ->orderByDesc('cnt')
    ->limit(5)
    ->get();

echo "distinct_users=" . $distinct . PHP_EOL;
foreach ($top as $row) {
    echo sprintf('user=%s cnt=%s\n', $row->user_id, $row->cnt);
}
