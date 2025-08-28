<?php
// Database connection using MySQLi with prepared statements support
// Update these constants with your local database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'barangay_clearance');

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_errno) {
    http_response_code(500);
    die('Failed to connect to MySQL: ' . $mysqli->connect_error);
}

// Ensure proper charset for security and full Unicode support
if (!$mysqli->set_charset('utf8mb4')) {
    http_response_code(500);
    die('Error loading character set utf8mb4: ' . $mysqli->error);
}
?>


