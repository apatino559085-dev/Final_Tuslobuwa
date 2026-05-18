<?php
use Illuminate\Support\Facades\DB;

DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'manager', 'cashier', 'customer', 'rider') NOT NULL DEFAULT 'customer'");

echo "Role column updated to include rider.";
