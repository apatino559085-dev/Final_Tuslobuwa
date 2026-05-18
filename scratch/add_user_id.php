<?php
require __DIR__ . '/tuslo-pos/vendor/autoload.php';
$app = require_once __DIR__ . '/tuslo-pos/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

echo "Checking customers table...\n";
if (Schema::hasTable('customers')) {
    if (!Schema::hasColumn('customers', 'user_id')) {
        echo "Adding user_id column...\n";
        Schema::table('customers', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
        });
        echo "Done!\n";
    } else {
        echo "user_id already exists.\n";
    }
} else {
    echo "customers table not found.\n";
}
