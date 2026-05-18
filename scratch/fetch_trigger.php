<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=tuslo-buwa", "root", "");
    
    $triggers = ['Update_Order_Total_After_Insert', 'Log_Order_Status_Change'];
    
    foreach ($triggers as $triggerName) {
        $stmt = $pdo->query("SHOW CREATE TRIGGER $triggerName");
        $trigger = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($trigger) {
            echo "===========================================\n";
            echo "Trigger Found: $triggerName\n";
            echo "===========================================\n";
            echo "SQL Definition:\n";
            echo $trigger['SQL Original Statement'] ?? $trigger['Statement'] ?? "Could not find statement key.";
            echo "\n\n";
        } else {
            echo "Trigger '$triggerName' not found in database.\n\n";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
