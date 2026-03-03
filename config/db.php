<?php
// Database Configuration

$host = "localhost";
$username = "root";
$password = "";
$database = "ritu"; // ⚠ change if your DB name is different

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Optional: Set charset
mysqli_set_charset($conn, "utf8");
?>