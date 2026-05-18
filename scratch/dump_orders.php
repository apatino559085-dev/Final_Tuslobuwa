<?php
require __DIR__ . '/tuslo-pos/vendor/autoload.php';
$app = require_once __DIR__ . '/tuslo-pos/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;

echo "All Orders:\n";
foreach (Order::all() as $order) {
    echo "ID: {$order->order_id} | Date: {$order->order_date} | Total: {$order->total_amount} | Status: {$order->status}\n";
}
