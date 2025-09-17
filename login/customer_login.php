<?php
session_start();
include('../db_connection.php');

// Redirect to dashboard if the customer is already logged in
if (isset($_SESSION['customer_logged_in'])) {
    header('Location: customer_dashboard.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error_message = "Please enter both email and password.";
    } else {
        // Use prepared statements for security
        $stmt = $conn->prepare("SELECT * FROM customer WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();

        if ($customer && password_verify($password, $customer['password'])) {
            $_SESSION['customer_logged_in'] = true;
            $_SESSION['customer_id'] = $customer['customer_id']; // ✅ Fix: store customer_id
            $_SESSION['customer_email'] = $customer['email'];
            $_SESSION['customer_name'] = $customer['username'];
            header('Location: customer_dashboard.php');
            exit;
        } else {
            $error_message = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Customer Login</title>
    <link rel="stylesheet" href="../assets/css/customer_login.css" />
    <link rel="stylesheet" href="assets/css/headercss.css" />
    <link rel="stylesheet" href="assets/css/footercss.css" />
    <script src="assets/js/login.js"></script>
</head>
<body>

<header>
    <?php include('../includes/header.php'); ?>
</header>

<div class="login-wrapper">
    <div class="login-image">
        <img src="../assets/images/login.avif" alt="Login Illustration" />
    </div>
    <div class="login-form">
        <h2>Customer Login</h2>
        <form method="POST" onsubmit="return validateForm()">
            <label>Email:</label><br>
            <input type="email" name="email" id="email"><br>
            <span id="emailError" class="error"></span><br>

            <label>Password:</label><br>
            <input type="password" name="password" id="password" required><br>
            <span id="passwordError" class="error"></span><br><br>

            <button type="submit">Login</button>
        </form>

        <?php 
        if (isset($error_message)) {
            echo "<p style='color:red;'>$error_message</p>";
        }
        ?>

        <div class="login-links">
            <p>Don't have an account? <a href="customer_register.php">Register here</a></p>
            <p><a href="forgot_password.php">Forgot Password?</a></p>
        </div>
    </div>
</div>

<footer>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>
