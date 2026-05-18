<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\MenuItem;
use App\Models\Ingredient;

$porkBbq = MenuItem::where('item_name', 'like', '%Pork BBQ%')->first();
if ($porkBbq) {
    echo "Menu Item: " . $porkBbq->item_name . "\n";
    echo "Stock: " . $porkBbq->stock . "\n";
    echo "Ingredient ID: " . ($porkBbq->ingredient_id ?? 'None') . "\n";
    if ($porkBbq->ingredient_id) {
        $ing = Ingredient::find($porkBbq->ingredient_id);
        if ($ing) {
            echo "Ingredient: " . $ing->ingredient_name . "\n";
            echo "Ingredient Stock: " . $ing->current_stock . "\n";
        } else {
            echo "Ingredient not found!\n";
        }
    }
} else {
    echo "Pork BBQ not found.\n";
}
