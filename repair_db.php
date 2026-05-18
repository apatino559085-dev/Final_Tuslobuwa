<?php

use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Attempting to repair 'users' table...\n";
    $result = DB::select('REPAIR TABLE users');
    print_r($result);
    
    echo "\nAttempting to optimize 'users' table...\n";
    $result = DB::select('OPTIMIZE TABLE users');
    print_r($result);
    
    echo "\nDone.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
