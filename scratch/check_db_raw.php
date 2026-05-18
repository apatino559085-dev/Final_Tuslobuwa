<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=tuslo-buwa", "root", "");
    $stmt = $pdo->query("DESCRIBE menu_items");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Columns in menu_items:\n";
    foreach ($columns as $col) {
        echo "- " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
