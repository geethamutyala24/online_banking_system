<?php
// Database connection details
$host = "localhost"; // or your database host
$user = "root";      // database username
$password = "";      // database password
$database = "bank_system"; // name of the database

// Create a connection to MySQL
$conn = new mysqli($host, $user, $password);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create the database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $database";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists.<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select the database
$conn->select_db($database);

// 1. Create Admin Table
$sql = "CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Admin table created successfully.<br>";
} else {
    echo "Error creating admin table: " . $conn->error . "<br>";
}

// Sample admin data
$username = "team1";
$email = "team@gmail.com";
$password = "password"; 

// Insert query to add an admin
$hashedPassword = password_hash($password, PASSWORD_DEFAULT); // Hash password
$sql = "INSERT INTO admin (username, email, password) VALUES ('$username', '$email', '$hashedPassword')";

// Execute the query
if ($conn->query($sql) === TRUE) {
    echo "Admin user inserted successfully.<br>";
} else {
    echo "Error inserting admin: " . $conn->error . "<br>";
}

// 2. Create Customer Table
$sql = "CREATE TABLE IF NOT EXISTS customer (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(15)UNIQUE,
    dob DATE,
    gender ENUM('Male', 'Female', 'Other') DEFAULT 'Other',
    address TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Customer table created successfully.<br>";
} else {
    echo "Error creating customer table: " . $conn->error . "<br>";
}

// 3. Create Bank Accounts Table
$sql_bank_accounts = "CREATE TABLE IF NOT EXISTS bank_accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    bank_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(50) UNIQUE NOT NULL,
    account_type ENUM('Savings', 'Current') NOT NULL,
    available_balance DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customer(customer_id)
)";

if ($conn->query($sql_bank_accounts) === TRUE) {
    echo "Bank account table created successfully.<br>";
} else {
    echo "Error creating bank account table: " . $conn->error . "<br>";
}

// 4. Create Transactions Table
$sql_transactions = "CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_account_id INT NOT NULL,
    receiver_account_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    transaction_type ENUM('Debit', 'Credit') NOT NULL,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_account_id) REFERENCES bank_accounts(id),
    FOREIGN KEY (receiver_account_id) REFERENCES bank_accounts(id)
)";



if ($conn->query($sql_transactions) === TRUE) {
    echo "Transactions table created successfully.<br>";
} else {
    echo "Error creating transactions table: " . $conn->error . "<br>";
}

// Close the connection
$conn->close();
?>