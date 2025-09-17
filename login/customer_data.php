<?php
// Start session if needed (optional)
// session_start();

include '../db_connection.php'; // Make sure this file properly sets $conn (mysqli connection)

// Collecting and sanitizing form data
$username         = trim($_POST['username']);
$email            = trim($_POST['email']);
$password         = $_POST['password'];
$confirmpassword  = $_POST['confirmpassword'];
$full_name        = trim($_POST['full_name']);
$phone            = trim($_POST['phone']);
$dob              = $_POST['dob'];
$gender           = $_POST['gender'];
$address          = trim($_POST['address']);

// Check if passwords match
if ($password !== $confirmpassword) {
    echo "Passwords do not match!";
    exit;
}

// Hash the password before storing
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Prepare SQL query using prepared statements
$stmt = $conn->prepare("INSERT INTO customer (username, email, password, full_name, phone, dob, gender, address) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

if ($stmt === false) {
    echo "Prepare failed: (" . $conn->errno . ") " . $conn->error;
    exit;
}

// Bind parameters (s = string)
$stmt->bind_param("ssssssss", $username, $email, $hashedPassword, $full_name, $phone, $dob, $gender, $address);

// Execute and check for success
if ($stmt->execute()) {
    // Redirect to login page
    header("Location: customer_login.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
