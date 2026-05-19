<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "portfolio_db";

$conn = new mysqli($host, $user, $password, $database);

// Connection Check
if ($conn->connect_error) {
    die("Failed Connection: " . $conn->connect_error);
}

echo "Database connected!";
?>