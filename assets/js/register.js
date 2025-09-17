    function validateForm() {
            var fullname = document.getElementById("fullname").value.trim();
            var email = document.getElementById("email").value.trim();
            var mobile = document.getElementById("mobile").value.trim();
            var password = document.getElementById("password").value;
            var confirmpassword = document.getElementById("confirmpassword").value;

            var nameRegex = /^[A-Za-z\s]+$/;
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            var mobileRegex = /^\d{10}$/;
            var passwordRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{6,}$/;

            if (!nameRegex.test(fullname)) {
                alert("Full Name should contain only letters and spaces.");
                return false;
            }
            if (!emailRegex.test(email)) {
                alert("Please enter a valid email address.");
                return false;
            }
            if (!mobileRegex.test(mobile)) {
                alert("Mobile number must be exactly 10 digits.");
                return false;
            }
            if (!passwordRegex.test(password)) {
                alert("Password must include uppercase, number, special char & 6+ chars.");
                return false;
            }
            if (password !== confirmpassword) {
                alert("Passwords do not match.");
                return false;
            }
            return true;
        }