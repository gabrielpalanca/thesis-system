<?php
// Restore database from SQL backup with proper parsing
$sqlFile = 'c:\\Users\\kyree\\Downloads\\evaluation_system-1.sql';

if (!file_exists($sqlFile)) {
    echo "SQL file not found: $sqlFile\n";
    exit(1);
}

$sql = file_get_contents($sqlFile);

try {
    $mysqli = new mysqli('127.0.0.1', 'root', '', 'evaluation_system');
    
    if ($mysqli->connect_error) {
        die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
    }
    
    $mysqli->set_charset("utf8mb4");
    
    // Disable foreign key checks to allow dropping tables
    $mysqli->query("SET FOREIGN_KEY_CHECKS=0");
    
    // Drop all existing tables first to avoid conflicts
    $tables = $mysqli->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'evaluation_system'");
    if ($tables) {
        while ($row = $tables->fetch_assoc()) {
            $tableName = $row['TABLE_NAME'];
            $mysqli->query("DROP TABLE IF EXISTS `$tableName`");
        }
        $tables->free();
        echo "Dropped existing tables\n";
    }
    
    // Use multi_query to handle the SQL dump properly
    if ($mysqli->multi_query($sql)) {
        $executed = 0;
        $errors = 0;
        do {
            if ($result = $mysqli->store_result()) {
                $result->free();
            }
            // Check for errors
            if ($mysqli->error) {
                // Skip "already exists" errors
                if (strpos($mysqli->error, 'already exists') === false && strpos($mysqli->error, '1050') === false) {
                    echo "Warning: " . $mysqli->error . "\n";
                    $errors++;
                }
            }
            $executed++;
        } while ($mysqli->next_result());
        
        echo "Database restored successfully!\n";
        echo "Processed: $executed statement groups\n";
        if ($errors > 0) {
            echo "Errors encountered: $errors (most ignored)\n";
        }
    } else {
        echo "Error executing query: " . $mysqli->error . "\n";
        exit(1);
    }
    
    $mysqli->close();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
