<?php
session_start();

// Include the database connection file
require_once '../db_connection.php';

// Initialize error and success messages
$error_msg = $success_msg = "";

// Check if the user is logged in
if (!isset($_SESSION['customer_logged_in'])) {
    header('Location: customer_login.php');
    exit();
}

$customer_id = $_SESSION['customer_id']; // Assuming the customer ID is stored in session

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate form inputs
    $current_password = isset($_POST['current_password']) ? trim($_POST['current_password']) : '';
    $new_password = isset($_POST['new_password']) ? trim($_POST['new_password']) : '';
    $confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : '';

    // Check if all fields are filled
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error_msg = "All fields are required.";
    }
    // Check if new password and confirm password match
    elseif ($new_password !== $confirm_password) {
        $error_msg = "New password and confirm password do not match.";
    } else {
        // Initialize an array to hold error messages
        $password_errors = [];

        // Check password length
        if (strlen($new_password) < 8) {
            $password_errors[] = "Password must be at least 8 characters long.";
        }
        // Check for uppercase letter
        if (!preg_match('/[A-Z]/', $new_password)) {
            $password_errors[] = "Password must include at least one uppercase letter.";
        }
        // Check for lowercase letter
        if (!preg_match('/[a-z]/', $new_password)) {
            $password_errors[] = "Password must include at least one lowercase letter.";
        }
        // Check for number
        if (!preg_match('/[0-9]/', $new_password)) {
            $password_errors[] = "Password must include at least one number.";
        }
        // Check for special character
        if (!preg_match('/[\W_]/', $new_password)) {
            $password_errors[] = "Password must include at least one special character.";
        }

        // If there are any validation errors, join them into a single message
        if (!empty($password_errors)) {
            $error_msg = implode(" ", $password_errors);
        } else {
            // Prepare SQL to check current password
            $stmt = $conn->prepare("SELECT password FROM customer WHERE customer_id = ?");
            $stmt->bind_param("i", $customer_id);
            $stmt->execute();
            $stmt->store_result();
            $stmt->bind_result($stored_password);

            // Check if user exists
            if ($stmt->num_rows === 0) {
                $error_msg = "User not found.";
            } else {
                $stmt->fetch();
                if (!password_verify($current_password, $stored_password)) {
                    $error_msg = "Current password is incorrect.";
                } else {
                    // Proceed with updating the password
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    
                    // Update the new password in the database
                    $update_stmt = $conn->prepare("UPDATE customer SET password = ? WHERE customer_id = ?");
                    $update_stmt->bind_param("si", $hashed_password, $customer_id);
                    if ($update_stmt->execute()) {
                        $success_msg = "Password changed successfully!";
                    } else {
                        $error_msg = "Failed to update the password. Please try again.";
                    }
                    $update_stmt->close();
                }
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <style>
        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 10px;
            font-weight: bold;
            color: #555;
        }
        input[type="password"] {
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        button {
            margin-top: 20px;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .message {
            text-align: center;
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 4px;
        }
        .error {
            background-color: #ffebee;
            color: #f44336;
        }
        .success {
            background-color: #e8f5e9;
            color: #4CAF50;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Change Password</h2>

        <!-- Display error and success messages -->
        <?php if ($error_msg): ?>
            <div class="message error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>
        <?php if ($success_msg): ?>
            <div class="message success"><?php echo htmlspecialchars($success_msg); ?></div>
        <?php endif; ?>

        <!-- Form for password change -->
        <form method="post" id="password-change-form">
            <label for="current_password">Current Password:</label>
            <input type="password" name="current_password" id="current_password" required>

            <label for="new_password">New Password:</label>
            <input type="password" name="new_password" id="new_password" required>

            <label for="confirm_password">Confirm New Password:</label>
            <input type="password" name="confirm_password" id="confirm_password" required>

            <button type="submit">Change Password</button>
        </form>
    </div>
</body>
</html>
