<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Correct paths from the root
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$tables = [
    'order_items',
    'orders',
    'stock_ins',
    'ingredients',
    'suppliers',
    'expenses',
    'bookings',
    'menu_items',
];

Schema::disableForeignKeyConstraints();

foreach ($tables as $table) {
    if (Schema::hasTable($table)) {
        try {
            DB::table($table)->truncate();
            echo "Truncated table: $table\n";
        } catch (\Exception $e) {
            echo "Error truncating $table: " . $e->getMessage() . "\n";
        }
    }
}

Schema::enableForeignKeyConstraints();

echo "\nData cleared successfully. User accounts were preserved.\n";
