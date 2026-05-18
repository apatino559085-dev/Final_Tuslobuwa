<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\Order;

$orders = Order::with(['items.product', 'user'])->get();

$filename = 'denormalized_sales_report.csv';
$f = fopen($filename, 'w');

// Header
fputcsv($f, [
    'Order ID', 
    'Date', 
    'Table', 
    'Product', 
    'Category', 
    'Qty', 
    'Unit Price', 
    'Line Subtotal', 
    'Order Total', 
    'Payment Method', 
    'Cashier'
]);

foreach ($orders as $order) {
    foreach ($order->items as $item) {
        fputcsv($f, [
            $order->order_id,
            $order->order_date,
            $order->table_number,
            $item->product->name ?? 'Unknown',
            $item->product->type ?? 'Unknown',
            $item->quantity,
            $item->product->price ?? 0,
            $item->subtotal,
            $order->total_amount,
            strtoupper($order->payment_method),
            $order->user->name ?? 'System'
        ]);
    }
}

fclose($f);
echo "CSV generated successfully: " . realpath($filename);
