<?php
$mysqlDir = 'C:/xamp/mysql/';
$dataDir = $mysqlDir . 'data';
$dataOldDir = $mysqlDir . 'data_old';
$backupDir = $mysqlDir . 'backup';

if (!file_exists($dataDir)) {
    die("Error: Data directory not found.\n");
}

if (file_exists($dataOldDir)) {
    echo "Warning: data_old already exists. Deleting it to make a fresh one.\n";
    // Recursive delete helper would be needed here, but for now let's just rename with timestamp
    $dataOldDir = $mysqlDir . 'data_old_' . time();
}

echo "Renaming data to " . basename($dataOldDir) . "...\n";
if (!rename($dataDir, $dataOldDir)) {
    die("Error: Could not rename data directory. Is MySQL still running?\n");
}

echo "Creating new data directory...\n";
mkdir($dataDir);

echo "Copying backup files to data...\n";
copy_dir($backupDir, $dataDir);

echo "Copying user databases from data_old...\n";
$items = scandir($dataOldDir);
foreach ($items as $item) {
    if ($item === '.' || $item === '..') continue;
    
    $source = $dataOldDir . '/' . $item;
    $dest = $dataDir . '/' . $item;
    
    // Skip standard system databases
    if (in_array($item, ['mysql', 'performance_schema', 'phpmyadmin', 'test'])) {
        continue;
    }
    
    if (is_dir($source)) {
        echo "Copying database: $item...\n";
        copy_dir($source, $dest);
    } elseif ($item === 'ibdata1') {
        echo "Copying ibdata1 (the heart of the databases)...\n";
        copy($source, $dest);
    }
}

echo "\nMySQL repair attempt complete! Try starting MySQL in XAMPP now.\n";

function copy_dir($src, $dst) {
    if (!is_dir($dst)) mkdir($dst);
    $files = scandir($src);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        if (is_dir("$src/$file")) {
            copy_dir("$src/$file", "$dst/$file");
        } else {
            copy("$src/$file", "$dst/$file");
        }
    }
}
