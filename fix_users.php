<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$users = [
    ['username' => 'owner', 'name' => 'Owner', 'role' => 'owner'],
    ['username' => 'manager', 'name' => 'Manager', 'role' => 'manager'],
    ['username' => 'cashier', 'name' => 'Cashier', 'role' => 'cashier'],
    ['username' => 'staff', 'name' => 'Kitchen Staff', 'role' => 'staff'],
];

echo "Updating users...\n";
foreach ($users as $u) {
    $user = User::updateOrCreate(
        ['username' => $u['username']],
        [
            'name' => $u['name'],
            'password' => Hash::make('password'),
            'role' => $u['role'],
            'is_active' => 1
        ]
    );
    echo "User: {$user->username} | Role: {$user->role} | ID: {$user->user_id} | Password Reset: OK\n";
}
