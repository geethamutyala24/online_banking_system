<?php
session_start();

// Check if the admin is logged in, otherwise redirect to login page
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

// Include the database connection
include_once '../../db_connection.php';

// Fetch the current admin's ID from session
$admin_id = $_SESSION['admin_id'];

// Handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize the input fields
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if the new password and confirmation password match
    if ($new_password !== $confirm_password) {
        echo "<script>alert('New password and confirmation password do not match!');</script>";
        exit;
    }

    // Fetch the current password from the database
    $stmt = $conn->prepare("SELECT password FROM admin WHERE admin_id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        // Verify the current password
        if (password_verify($current_password, $admin['password'])) {
            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the password in the database
            $update_stmt = $conn->prepare("UPDATE admin SET password = ? WHERE admin_id = ?");
            $update_stmt->bind_param("si", $hashed_password, $admin_id);

            if ($update_stmt->execute()) {
                echo "<script>alert('Password updated successfully!'); window.location.href = 'admin_dashboard.php';</script>";
            } else {
                echo "<script>alert('Error updating password!');</script>";
            }

            $update_stmt->close();
        } else {
            echo "<script>alert('Current password is incorrect!');</script>";
        }
    } else {
        echo "<script>alert('Admin not found!');</script>";
    }

    $stmt->close();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
     <link rel="stylesheet" href="/banking/assets/css/admin_change_password.css" />
    <title>Change Password</title>
</head>
<body>
   

<form action="change_password.php" method="POST" onsubmit="return validateForm()">
    
    <div class="form-group">
        <h2>Change Password</h2>
        <label for="current_password">Current Password:</label>
        <input type="password" id="current_password" name="current_password" required>
    </div>

    <div class="form-group">
        <label for="new_password">New Password:</label>
        <input type="password" id="new_password" name="new_password" required>
    </div>

    <div class="form-group">
        <label for="confirm_password">Confirm New Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>
    </div>

    <div class="form-group">
        <button type="submit">Change Password</button>
    </div>
</form>

<script>
    function validateForm() {
        // Get values from the form fields
        var currentPassword = document.getElementById("current_password").value;
        var newPassword = document.getElementById("new_password").value;
        var confirmPassword = document.getElementById("confirm_password").value;

        // Current Password check (cannot be empty)
        if (currentPassword.trim() === "") {
            alert("Current password is required.");
            return false;
        }

        // New Password check (complexity: at least one lowercase, one uppercase, one number, one special character)
        var passwordPattern = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
        if (!passwordPattern.test(newPassword)) {
            alert("New password must be at least 8 characters long, and include at least one lowercase letter, one uppercase letter, one number, and one special character.");
            return false;
        }

        // Confirm Password check (must match New Password)
        if (newPassword !== confirmPassword) {
            alert("New password and confirmation do not match.");
            return false;
        }

        // If all validations pass, allow form submission
        return true;
    }
</script>

</body>
</html>
