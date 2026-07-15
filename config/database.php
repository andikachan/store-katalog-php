<?php
/**
 * Database configuration.
 * IMPORTANT: On shared hosting / cPanel, update these values with the
 * database name, username, and password created in cPanel > MySQL Databases.
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'tjkth763_store2');
define('DB_USER', 'tjkth763_store2');
define('DB_PASS', 'Q%lumN)^RZIIXtgX');
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Never leak DB details to visitors
            error_log('DB connection error: ' . $e->getMessage());
            http_response_code(500);
            die('Database connection failed. Please try again later.');
        }
    }
    return $pdo;
}
