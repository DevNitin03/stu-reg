<?php
// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "stu-reg";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8");
?>
