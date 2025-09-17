<?php
session_start();
 
// ✅ Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}
 
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    include_once '../../db_connection.php';
 
    // ✅ Enable detailed error reporting
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
 
    // ✅ Collect and sanitize form data
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $raw_password = $_POST['password'];
    $password = password_hash($raw_password, PASSWORD_DEFAULT); // Secure password hash
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $status = 'active';
 
    try {
        // ✅ Check for duplicate email
        $stmt = $conn->prepare("SELECT 1 FROM customer WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            header("Location: add_customer.php?error=email");
            exit;
        }
        $stmt->close();
 
        // ✅ Check for duplicate phone
        $stmt = $conn->prepare("SELECT 1 FROM customer WHERE phone = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            header("Location: add_customer.php?error=phone");
            exit;
        }
        $stmt->close();
 
        // ✅ Insert new customer
        $stmt = $conn->prepare("INSERT INTO customer (username, email, password, full_name, phone, dob, gender, address, status)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $username, $email, $password, $full_name, $phone, $dob, $gender, $address, $status);
        $stmt->execute();
        $stmt->close();
 
        echo "<script>alert('Customer added successfully.'); window.location.href='admin_dashboard.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Database Error: " . $e->getMessage() . "');</script>";
    }
 
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Add Customer</title>
    <link rel="stylesheet" href="/banking/assets/css/add_customer.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
<div class="form-wrapper">
    <div class="form-container">
        <h2>Add Customer</h2>
        <form action="add_customer.php" method="post" onsubmit="return validateForm()">
            <label>Username:</label>
            <input type="text" name="username" id="username" required><br>

            <label>Email:</label>
            <input type="email" name="email" id="email" required><br>

            <label>Password:</label>
            <input type="password" name="password" id="password" required><br>
                        <label>Confirm Password:</label>
            <input type="password" id="confirmpassword" name="confirmpassword" required><br>

            <label>Full Name:</label>
            <input type="text" name="full_name" id="full_name" required><br>

            <label>Phone:</label>
            <input type="text" name="phone" id="phone" required><br>

            <label>Date of Birth:</label>
            <input type="date" name="dob" id="dob" required><br>

            <label>Gender:</label>
            <select name="gender" id="gender">
                <option value="">Select</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select><br>

            <label>Address:</label>
            <textarea name="address" id="address" required></textarea><br>

            <button type="submit" class="submit-btn">Add Customer</button>
        </form>

        <script>
        function validateForm() {
            // Username
            var username = document.getElementById("username").value.trim();
            if (username.length < 3) {
                alert("Username must be at least 3 characters long");
                return false;
            }

            // Email
            var email = document.getElementById("email").value.trim();
            var emailPattern = /^[a-zA-Z0-9._%+-]+@([a-zA-Z0-9.-]+\.[a-zA-Z]{2,})$/;
            var allowedDomains = ["gmail.com", "yahoo.com", "outlook.com", "hotmail.com"];
            var match = email.match(emailPattern);
            if (!match) {
                alert("Please enter a valid email address");
                return false;
            }
            var domain = email.split('@')[1].toLowerCase();
            if (!allowedDomains.includes(domain)) {
                alert("emiail should be in format domain@gmail.com");
                return false;
            }

            // Password
           const password = document.getElementById("password").value;
        const passwordPattern = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%?&])[A-Za-z\d@$!%?&]{6,}$/;
        if (!passwordPattern.test(password)) {
            alert("Password must include uppercase, symbol, and number (min 6 chars).");
            return false;
        }
            const confirmPassword = document.getElementById("confirmpassword").value;
        if (confirmPassword !== password) {
            alert("Passwords do not match.");
            return false;
        }

            // Full Name
            var fullName = document.getElementById("full_name").value.trim();
            var fullNamePattern = /^[A-Za-z\s]+$/;
            if (!fullNamePattern.test(fullName)) {
                alert("Full Name can only contain letters and spaces");
                return false;
            }

            // Phone
             const phone = document.getElementById("phone").value.trim();
        const phonePattern = /^[6-9]\d{9}$/;
        if (!phonePattern.test(phone)) {
            alert("Please enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.");
            return false;
        }
            // DOB
            var dob = document.getElementById("dob").value;
            var birthDate = new Date(dob);
            var today = new Date();
            var age = today.getFullYear() - birthDate.getFullYear();
            var m = today.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            if (age < 18) {
                alert("Customer must be at least 18 years old");
                return false;
            }

            // Gender
            var gender = document.getElementById("gender").value;
            if (gender === "") {
                alert("Please select a gender");
                return false;
            }

            // Address
            var address = document.getElementById("address").value.trim();
            if (address.length < 5) {
                alert("Address must be at least 5 characters long");
                return false;
            }

            return true;
        }
        </script>
    </div>
</div>
</body>
</html>