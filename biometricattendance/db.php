<?php
// Database configuration
$servername = "localhost:3307";
$username = "root";
$password = "";
$dbname = "biometricattendance";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
