<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Inspecting menu_items table...\n";

if (Schema::hasTable('menu_items')) {
    $columns = Schema::getColumnListing('menu_items');
    echo "Current columns: " . implode(', ', $columns) . "\n";
    
    if (in_array('updated_at', $columns)) {
        echo "Column 'updated_at' already exists. No action needed.\n";
    } else {
        echo "Column 'updated_at' missing. Adding it now...\n";
        Schema::table('menu_items', function (Blueprint $table) {
            $table->timestamp('updated_at')->nullable();
        });
        echo "Column 'updated_at' added successfully.\n";
    }
} else {
    echo "Table 'menu_items' does not exist. Please run migrations.\n";
}
