<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\Product;

$products = Product::all();
foreach ($products as $product) {
    echo "ID: {$product->product_id} | Name: {$product->name} | Image: {$product->image}\n";
}
