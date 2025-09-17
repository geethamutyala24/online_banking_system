<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Banking Header</title>
  <link rel="stylesheet" type="text/css" href="../assets/css/headercss.css" />
  <style>
  </style>
</head>
<body>

  <!-- Navigation Bar -->
  <div class="top-navbar">
    <div class="logo-container">
      <img src="../assets/images/logo.png" alt="Bank Logo" />
      <div class="bank-name">Online Banking System</div>
    </div>
    <div class="nav-links">
      <a href="/banking/login/index.php">Home</a>
        
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>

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

</body>
</html>
