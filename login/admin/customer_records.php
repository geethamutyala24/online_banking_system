<?php
include 'db_connection.php'; // Ensure the database connection file is included

// Collecting form data
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirmpassword = $_POST['confirmpassword'];

// Check if passwords match
if ($password !== $confirmpassword) {
    echo "Passwords do not match!";
    exit;
}

// Hash the password before storing it
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// SQL query to insert customer data into the 'customer' table
$sql = "INSERT INTO customer (username, email, password, full_name, phone, dob, gender, address) 
        VALUES ('$username', '$email', '$hashedPassword', '{$_POST['full_name']}', '{$_POST['phone']}', 
                '{$_POST['dob']}', '{$_POST['gender']}', '{$_POST['address']}')";

// Execute the query and handle success or failure
if (mysqli_query($conn, $sql)) {
    echo "Customer registered successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

// Close the database connection
mysqli_close($conn);
?>
