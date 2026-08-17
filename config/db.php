<?php
declare(strict_types=1);

/*
 * Digital Library 22
 * Central MySQL connection file.
 * Database name, project folder and BASE_URL are kept consistent.
 */

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'digital_library_22');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit('Digital Library 22 database connection failed. Check MySQL and config/db.php.');
}
