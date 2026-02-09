<?php
$host = "localhost";
$db   = "dynamic_forms";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=UTF8",
        <?php
        // Database connection settings
        $host = 'localhost'; // Database host
        $db   = 'dynamic_form_db'; // Database name
        $user = 'root'; // Database username
        $pass = ''; // Database password
        $charset = 'utf8mb4'; // Character set

        // Data Source Name (DSN) for PDO
        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch associative arrays by default
            PDO::ATTR_EMULATE_PREPARES   => false, // Use native prepared statements
        ];
        try {
            // Create PDO instance for database access
            $pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            // Handle connection error
            throw new PDOException($e->getMessage(), (int)$e->getCode());
        }
        ?>
