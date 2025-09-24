<?php
$host = "localhost";   // usually localhost
$user = "root";        // MySQL username
$pass = "";            // MySQL password (empty if using XAMPP default)
$dbname = "library";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
