<?php
$hosts = ['127.0.0.1', 'localhost'];
$users = ['root'];
$passwords = ['', 'root', 'password'];

foreach ($hosts as $host) {
    foreach ($users as $user) {
        foreach ($passwords as $password) {
            try {
                $pdo = new PDO("mysql:host=$host", $user, $password);
                $pdo->exec("CREATE DATABASE IF NOT EXISTS tuslob_buwa_menu");
                echo "SUCCESS: Created database 'tuslob_buwa_menu' on $host as $user\n";
                exit(0);
            } catch (PDOException $e) {
                // Continue trying
            }
        }
    }
}

echo "ERROR: Could not connect to any MySQL server to create the database.\n";
exit(1);
