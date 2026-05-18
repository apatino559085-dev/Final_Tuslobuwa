<?php
use App\Models\User;
use App\Models\Rider;
use Illuminate\Support\Facades\Hash;

$u1 = User::firstOrCreate(['username' => 'jerome'], [
    'name' => 'Jerome (Lalamove)',
    'email' => 'jerome@tuslo.com',
    'password' => Hash::make('password'),
    'role' => 'rider'
]);

$u2 = User::firstOrCreate(['username' => 'kevin'], [
    'name' => 'Kevin (Grab)',
    'email' => 'kevin@tuslo.com',
    'password' => Hash::make('password'),
    'role' => 'rider'
]);

$r1 = Rider::where('name', 'like', 'Jerome%')->first();
if ($r1) {
    $r1->update(['user_id' => $u1->id]);
}

$r2 = Rider::where('name', 'like', 'Kevin%')->first();
if ($r2) {
    $r2->update(['user_id' => $u2->id]);
}

echo "Riders created and linked.";
