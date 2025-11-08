<?php
require_once __DIR__ . '/../config/database.php';

$conn = getDbConnection();

$sql = "SELECT Soil FROM 8266Data.TempData ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo $row["Soil"];
} else {
    echo "0";
}

$conn->close();
