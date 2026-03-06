<?php

if (!isset($conn)) {
    die("Database connection not found.");
}

try {

    $tables = [];

    // Theme table
    $tables[] = "
        CREATE TABLE IF NOT EXISTS theme (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            mode ENUM('weekly','monthly','yearly') NOT NULL,
            week_number TINYINT UNSIGNED NULL COMMENT 'Week of year (1-53)',
            week_date TIMESTAMP NULL DEFAULT NULL COMMENT 'Used for month/year reference',
            thought TEXT NOT NULL,
            topic VARCHAR(255) NOT NULL,
            themeVerse TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
     $tables[] = "
        CREATE TABLE IF NOT EXISTS devotion (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            devotion_date TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Used for month/year reference',
            topic VARCHAR(255) NOT NULL,
            scripture VARCHAR(255) NOT NULL,
            reflection TEXT NOT NULL,
            prayer TEXT NOT NULL ,
            challenge TEXT ,   
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    // Loop through tables and create them
    foreach ($tables as $sql) {
        $conn->exec($sql);
    }

    echo "✅ All tables created successfully.";

} catch (PDOException $e) {
    echo "❌ Table creation failed: " . $e->getMessage();
}
?>