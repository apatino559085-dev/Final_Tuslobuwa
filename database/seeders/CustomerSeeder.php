<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['customer_name' => 'Juan Dela Cruz', 'contact_number' => '09170001111', 'email' => 'juan@example.com', 'points' => 150],
            ['customer_name' => 'Maria Clara', 'contact_number' => '09280002222', 'email' => 'maria@example.com', 'points' => 320],
            ['customer_name' => 'Jose Rizal', 'contact_number' => '09390003333', 'email' => 'jose@example.com', 'points' => 500],
            ['customer_name' => 'Andres Bonifacio', 'contact_number' => '09450004444', 'email' => 'andres@example.com', 'points' => 50],
        ];

        foreach ($customers as $c) {
            Customer::updateOrCreate(['email' => $c['email']], $c);
        }
    }
}
