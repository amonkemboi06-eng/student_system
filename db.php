

<?php
// Database connection settings
$host = "localhost";
$username = "root";
$password = "";
$database = "college_db";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//echo "Database connected successfully!";
?>
