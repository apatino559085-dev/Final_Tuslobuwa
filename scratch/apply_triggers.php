<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=tuslo-buwa", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connecting to database 'tuslo-buwa'...\n";

    // 1. Create order_status_logs table
    $pdo->exec("CREATE TABLE IF NOT EXISTS order_status_logs (
        log_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        order_id BIGINT UNSIGNED NOT NULL,
        old_status VARCHAR(255) NOT NULL,
        new_status VARCHAR(255) NOT NULL,
        changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Table 'order_status_logs' checked/created successfully.\n";

    // 2. Drop existing triggers if any
    $pdo->exec("DROP TRIGGER IF EXISTS Update_Order_Total_After_Insert");
    $pdo->exec("DROP TRIGGER IF EXISTS Log_Order_Status_Change");
    echo "Old triggers dropped.\n";

    // 3. Create Update_Order_Total_After_Insert trigger
    $pdo->exec("
        CREATE TRIGGER Update_Order_Total_After_Insert
        AFTER INSERT ON order_items
        FOR EACH ROW
        BEGIN
            UPDATE orders 
            SET total_amount = total_amount + NEW.subtotal
            WHERE order_id = NEW.order_id;
        END
    ");
    echo "Trigger 'Update_Order_Total_After_Insert' created successfully.\n";

    // 4. Create Log_Order_Status_Change trigger
    $pdo->exec("
        CREATE TRIGGER Log_Order_Status_Change
        AFTER UPDATE ON orders
        FOR EACH ROW
        BEGIN
            IF OLD.status <> NEW.status THEN
                INSERT INTO order_status_logs (order_id, old_status, new_status, changed_at)
                VALUES (NEW.order_id, OLD.status, NEW.status, NOW());
            END IF;
        END
    ");
    echo "Trigger 'Log_Order_Status_Change' created successfully!\n";

    echo "\nAll triggers successfully registered in MySQL!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
