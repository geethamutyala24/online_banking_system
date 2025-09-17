<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Register</title>
    <link rel="stylesheet" href="../assets/css/customer_regitration.css" />
    <link rel="stylesheet" href="assets/css/headercss.css" />
    <link rel="stylesheet" href="assets/css/footercss.css" />
</head>
<body>
    <?php include '../includes/header.php'; ?>
 
    <div class="container">
        <h2>Customer Registration Form</h2>
 
        <!-- Success alert from URL param -->
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <script>
                window.onload = function() {
                    alert("✅ Customer registered successfully!");
                };
            </script>
        <?php endif; ?>
 
        <form action="customer_data.php" method="post" onsubmit="return validateForm()">
            <label>Username:</label>
            <input type="text" id="username" name="username" required><br>
 
            <label>Email:</label>
            <input type="email" id="email" name="email" required><br>
 
            <label>Password:</label>
            <input type="password" id="password" name="password" required><br>
 
            <label>Confirm Password:</label>
            <input type="password" id="confirmpassword" name="confirmpassword" required><br>
 
            <label>Full Name:</label>
            <input type="text" name="full_name" id="full_name" required><br>
 
            <label>Phone:</label>
            <input type="text" name="phone" id="phone" required><br>
 
            <label>Date of Birth:</label>
            <input type="date" name="dob" id="dob" required><br>
 
            <label>Gender:</label>
            <select name="gender" id="gender" required>
                <option value="" disabled selected>-- Select Gender --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select><br>
 
            <label>Address:</label>
            <textarea name="address" id="address" required></textarea><br>
 
            <input type="submit" value="Register">
        </form>
    </div>
 
    <?php include '../includes/footer.php'; ?>
 
<script>
    function validateForm() {
        // Email Pattern
        const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;
 
        // Username Validation
        const username = document.getElementById("username").value.trim();
        if (!username) {
            alert("Please enter username.");
            return false;
        }
 
        // Email Validation
        const email = document.getElementById("email").value.trim();
        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            return false;
        } else {
            const domain = email.split('@')[1]?.toLowerCase();
            const allowedDomains = ["gmail.com", "yahoo.com", "outlook.com", "hotmail.com", "live.com"];
            const commonTypos = {
                "gamil.com": "gmail.com",
                "gmial.com": "gmail.com",
                "gnail.com": "gmail.com",
                "yaho.com": "yahoo.com",
                "hotmal.com": "hotmail.com"
            };
 
            if (domain && !allowedDomains.includes(domain)) {
                if (commonTypos[domain]) {
                    alert(`Did you mean "${email.split('@')[0]}@${commonTypos[domain]}"?`);
                } else {
                    alert("Email domain is not supported example email@gmail.com.");
                }
                return false;
            }
        }
 
        // Password Validation
        const password = document.getElementById("password").value;
        const passwordPattern = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%?&])[A-Za-z\d@$!%?&]{6,}$/;
        if (!passwordPattern.test(password)) {
            alert("Password must include uppercase, symbol, and number (min 6 chars).");
            return false;
        }
 
        // Confirm Password Validation
        const confirmPassword = document.getElementById("confirmpassword").value;
        if (confirmPassword !== password) {
            alert("Passwords do not match.");
            return false;
        }
 
        // Full Name Validation
        const fullName = document.getElementById("full_name").value.trim();
        const fullNamePattern = /^[A-Za-z ]+$/;
        if (!fullNamePattern.test(fullName)) {
            alert("Full Name should contain only letters and spaces.");
            return false;
        }
 
        // Indian Phone Number Validation
        const phone = document.getElementById("phone").value.trim();
        const phonePattern = /^[6-9]\d{9}$/;
        if (!phonePattern.test(phone)) {
            alert("Please enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.");
            return false;
        }
 
        // DOB Validation - User must be at least 18
        const dob = document.getElementById("dob").value;
        const dobDate = new Date(dob);
        const today = new Date();
        let age = today.getFullYear() - dobDate.getFullYear();
        const m = today.getMonth() - dobDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dobDate.getDate())) {
            age--;
        }
        if (age < 18) {
            alert("You must be at least 18 years old to register.");
            return false;
        }
 
        // Gender Validation
        const gender = document.getElementById("gender").value;
        if (gender === "") {
            alert("Please select your gender.");
            return false;
        }
 
        // Address Validation
        const address = document.getElementById("address").value.trim();
        if (address === "") {
            alert("Please enter your address.");
            return false;
        }
 
        // If all validations pass, show a success alert
        alert("Form submitted successfully!");
        return true;
    }
</script>
 
</body>
</html>