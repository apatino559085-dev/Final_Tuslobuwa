<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = \App\Models\Product::all();
foreach ($products as $product) {
    echo "ID: {$product->product_id}, Name: {$product->name}, Image: {$product->image}\n";
}
