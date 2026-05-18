<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = \App\Models\Product::all();
$output = "";
foreach ($products as $product) {
    $output .= "ID: {$product->product_id}, Name: {$product->name}, Image: {$product->image}\n";
}
file_put_contents('public/debug_products.txt', $output);
echo "Done";
