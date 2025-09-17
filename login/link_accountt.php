<!DOCTYPE html>
<html>
<head>
    <title>Link Bank Account</title>
    <link rel="stylesheet" href="../assets/css/link_account.css">
    <link rel="stylesheet" href="../assets/css/custom_dashboar.css">
</head>
<body>

    <form id="linkAccountForm" method="post">
        <h2>Link New Bank Account</h2>

        <label>Bank Name:</label><br>
        <input type="text" name="bank_name" required><br><br>

        <label>Account Number:</label><br>
        <input type="text" name="account_number" required><br><br>

        <label>Account Type:</label><br>
        <select name="account_type" required>
            <option value="">-- Select --</option>
            <option value="Savings">Savings</option>
            <option value="Current">Current</option>
        </select><br><br>

        <label>Add Balance:</label><br>
        <input type="number" step="0.01" name="available_balance" required><br><br>

        <button type="submit" id="linkAccountBtn">Link Account</button>
    </form>

    <div id="formStatus"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#linkAccountForm').on('submit', function (e) {
                e.preventDefault(); // Prevent default form submission

                let bankName = $('input[name="bank_name"]').val().trim();
                let accountNumber = $('input[name="account_number"]').val().trim();
                let accountType = $('select[name="account_type"]').val();
                let balance = $('input[name="available_balance"]').val().trim();
                let errors = [];

                // Validation rules
                if (!/^[A-Za-z ]+$/.test(bankName)) {
                    errors.push("Bank name must contain letters and spaces only.");
                }

                if (!/^\d{9,15}$/.test(accountNumber)) {
                    errors.push("Account number must be 9 to 15 digits.");
                }

                if (accountType !== "Savings" && accountType !== "Current") {
                    errors.push("Please select a valid account type.");
                }

                if (isNaN(balance) || Number(balance) < 0) {
                    errors.push("Balance must be a positive number.");
                }

                if (errors.length > 0) {
                    alert(errors.join("\n"));
                    return false;
                }

                // If no errors, continue AJAX submit
                var formData = $(this).serialize();

                $.ajax({
                    type: 'POST',
                    url: 'process_link_account.php',
                    data: formData,
                    success: function(response) {
                        alert(response);
                        $('#linkAccountForm')[0].reset(); // Reset the form on success
                    },
                    error: function() {
                        alert('There was an error processing your request.');
                    }
                });
            });
        });
    </script>
</body>
</html>