<?php
// Database connection details
$host = "localhost"; // Database host (usually localhost)
$user = "root";      // Database username (default is usually 'root')
$password = "";      // Database password (leave blank if no password is set)
$database = "bank_system"; // The name of the database you created

// Create a connection to MySQL
$conn = new mysqli($host, $user, $password, $database);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Your database operations go here...

// Close the connection when done
// $conn->close();
?>

