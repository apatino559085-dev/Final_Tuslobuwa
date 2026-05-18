<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=tuslo-buwa", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connecting to database 'tuslo-buwa'...\n";

    // 1. Drop the old broken view if it exists
    $pdo->exec("DROP VIEW IF EXISTS available_menu");
    echo "Old broken view 'available_menu' dropped.\n";

    // 2. Re-create the view pointing to the correct 'products' table and columns
    $pdo->exec("
        CREATE VIEW available_menu AS
        SELECT product_id, name, description, type, price, image, is_available, created_at, updated_at
        FROM products
        WHERE is_available = 1
    ");
    echo "View 'available_menu' successfully re-created and linked to the new 'products' table!\n";
    
    echo "\nAll views successfully fixed and updated!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
