<?php
$path = 'E:/game/puzzle-app/database/db.sqlite';
echo "Testing connection to: $path\n";

if (!file_exists($path)) {
    echo "File does not exist!\n";
    touch($path);
    echo "Created file.\n";
}

try {
    $pdo = new PDO("sqlite:$path");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE TABLE IF NOT EXISTS tests (id INTEGER PRIMARY KEY, name TEXT)");
    echo "Success: Connected and created table.\n";
} catch (PDOException $e) {
    echo "Fail: " . $e->getMessage() . "\n";
    // Check drivers
    echo "Available Drivers: " . implode(', ', PDO::getAvailableDrivers()) . "\n";
}
