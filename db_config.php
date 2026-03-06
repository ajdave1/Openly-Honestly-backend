<?php
// db_config.php - Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // WAMP default
define('DB_PASS', '');           // WAMP default (empty)
define('DB_NAME', 'test');
define('DB_CHARSET', 'utf8mb4');

$conn = null;
$connection_status = '';
$status_class = '';

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // throw exceptions on error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // return arrays by default
    PDO::ATTR_EMULATE_PREPARES   => false,                   // use real prepared statements
];

try {
    $conn = new PDO($dsn, DB_USER, DB_PASS, $options);
    $connection_status = "✅ Connected successfully to database: <strong>" . DB_NAME . "</strong>";
    $status_class = 'success';
} catch (PDOException $e) {
    $connection_status = "❌ Connection Failed: " . $e->getMessage();
    $status_class = 'error';
}

//echo $connection_status;

//require_once "create_tables.php";

?>