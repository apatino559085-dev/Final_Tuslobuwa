<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$bbq = \App\Models\MenuItem::where('item_name', 'like', '%BBQ%')->first();
if ($bbq) {
    echo "BBQ Name: " . $bbq->item_name . "\n";
    echo "BBQ Stock (MenuItem): " . $bbq->stock . "\n";
    echo "BBQ Ingredient ID: " . ($bbq->ingredient_id ?? 'None') . "\n";
    if ($bbq->ingredient_id) {
        echo "Ingredient Stock: " . ($bbq->ingredient->current_stock ?? 'N/A') . "\n";
    }
} else {
    echo "BBQ not found.\n";
}
