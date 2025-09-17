<?php
session_start();
 
// Check if the admin is logged in, otherwise redirect to login page
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}
 
// Include the database connection
include_once '../../db_connection.php';
 
// Check if customer_id is provided
if (isset($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];
 
    // Fetch customer details from the database
    $stmt = $conn->prepare("SELECT * FROM customer WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
 
    if ($result->num_rows > 0) {
        // Fetch the customer data
        $customer = $result->fetch_assoc();
    } else {
        // Redirect if customer not found
        echo "<script>alert('Customer not found!'); window.location.href = 'admin_dashboard.php';</script>";
        exit;
    }
} else {
    // Redirect if customer_id is not provided
    echo "<script>alert('No customer ID provided!'); window.location.href = 'admin_dashboard.php';</script>";
    exit;
}
 
// Handle the form submission for updating customer details
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and fetch form inputs
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
 
    // Update the customer information in the database
    $stmt = $conn->prepare("UPDATE customer SET username = ?, email = ?, full_name = ?, phone = ?, dob = ?, gender = ?, address = ? WHERE customer_id = ?");
    $stmt->bind_param("sssssssi", $username, $email, $full_name, $phone, $dob, $gender, $address, $customer_id);
 
    if ($stmt->execute()) {
        echo "<script>alert('Customer details updated successfully!'); window.location.href = 'admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error updating customer details!');</script>";
    }
    $stmt->close();
    $conn->close();
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<link rel="stylesheet" href="/banking/assets/css/update_customer.css" />
 
    <title>Update Customer</title>
</head>
<body>
<h2>Update Customer</h2>
 
    <form action="update_customer.php?customer_id=<?php echo $customer_id; ?>" method="POST" onsubmit="return validateForm()">
<label>Username:</label>
<input type="text" name="username" id="username" value="<?php echo htmlspecialchars($customer['username']); ?>" required><br>
 
        <label>Email:</label>
<input type="email" name="email" id="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required><br>
 
        <label>Full Name:</label>
<input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($customer['full_name']); ?>" required><br>
 
        <label>Phone:</label>
<input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($customer['phone']); ?>" required><br>
 
        <label>Date of Birth:</label>
<input type="date" name="dob" id="dob" value="<?php echo htmlspecialchars($customer['dob']); ?>" required><br>
 
        <label>Gender:</label>
<select name="gender" id="gender" required>
<option value="Male" <?php echo $customer['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
<option value="Female" <?php echo $customer['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
<option value="Other" <?php echo $customer['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
</select><br>
 
        <label>Address:</label>
<textarea name="address" id="address" required><?php echo htmlspecialchars($customer['address']); ?></textarea><br>
 
        <button type="submit">Update Customer</button>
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
                alert("Email should be in format domain@gmail.com");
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
            var phone = document.getElementById("phone").value.trim();
            var phonePattern = /^[6-9]\d{9}$/;
            if (!phonePattern.test(phone)) {
                alert("Please enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.");
                return false;
            }
 
            // Date of Birth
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
</body>
</html>