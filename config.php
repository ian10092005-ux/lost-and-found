<?php
// Database credentials
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "tiplost";

// Create database connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("❌ Database connection failed: " . mysqli_connect_error());
}

// Optional: Set character encoding to avoid symbol issues
mysqli_set_charset($conn, "utf8mb4");

// (Optional) Error reporting for debugging — disable in production
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
