<?php
// Database configuration
// INSTRUCTIONS: Copy this file to database.php and update with your credentials

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', 'ADMIN');  // Change this to your password
define('DB_NAME', '8266Data');

function getDbConnection() {
    $conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

    if ($conn->connect_error) {
        http_response_code(500);
        die("Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
