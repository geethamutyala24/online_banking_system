<?php
session_start();
include('../../db_connection.php');

// Redirect to admin dashboard if already logged in
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_dashboard.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error_message = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_name'] = $admin['username'];
            header('Location: admin_dashboard.php');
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
    <title>Admin Login</title>
    <link rel="stylesheet" href="../../assets/css/admin_login.css" />
    <link rel="stylesheet" href="../../assets/css/headercss.css" />
    <link rel="stylesheet" href="../../assets/css/footercss.css" />
    <script src="../assets/js/login.js"></script>
</head>
<body>
<header>
     <div class="top-navbar">
    <div class="logo-container">
      <img src="../../assets/images/logo.png" alt="Bank Logo" />
      <div class="bank-name">Online Banking System</div>
    </div>
    <div class="nav-links">
      <a href="/banking/login/index.php">Home</a>
      <a href="services.php">Services</a>
      <a href="contact.php">Contact</a>

      <!-- Dropdown Menu for Login/Signup -->
      <div class="dropdown">
        <button class="dropbtn">Sign Up / Login</button>
        <div class="dropdown-content">
          <a href="/banking/login/customer_register.php">User Sign Up</a>
          <a href="/banking/login/customer_login.php">User Login</a>
          <a href="/banking/login/admin/admin_login.php">Admin Login</a>
        </div>
      </div>
    </div>
  </div>
</header>

<div class="login-wrapper">
    <div class="login-image">
        <img src="../../assets/images/login.avif" alt="Login Illustration" />
    </div>
    <div class="login-form">
        <h2>Admin Login</h2>
        <form method="POST" onsubmit="return validateForm()">
            <label>Email:</label><br>
            <input type="email" name="email" id="email" required><br>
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
            <p><a href="forgot_password.php">Forgot Password?</a></p><br><br>
        </div>
    </div>
</div>
   
<footer>
    <?php include('../../includes/footer.php'); ?>
</footer>

</body>
</html>
