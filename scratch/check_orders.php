<?php
require __DIR__ . '/tuslo-pos/vendor/autoload.php';
$app = require_once __DIR__ . '/tuslo-pos/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;

$latest = Order::latest()->first();
if ($latest) {
    echo "Latest Order ID: " . $latest->order_id . "\n";
    echo "Date: " . $latest->order_date . "\n";
    echo "Amount: " . $latest->total_amount . "\n";
    echo "Status: " . $latest->status . "\n";
} else {
    echo "No orders found.\n";
}
