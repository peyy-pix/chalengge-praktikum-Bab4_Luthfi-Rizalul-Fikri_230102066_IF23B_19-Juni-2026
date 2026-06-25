<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

$users = DB::table('users')->select('id','email','role')->limit(20)->get();
foreach ($users as $u) {
    echo sprintf('id=%s email=%s role=%s\n', $u->id, $u->email, $u->role ?? 'NULL');
}

echo 'count non-admin users=' . User::where('role', '!=', 'admin')->orWhereNull('role')->count() . PHP_EOL;
