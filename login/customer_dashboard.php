<?php
session_start();

if (!isset($_SESSION['customer_logged_in'])) {
    header('Location: customer_login.php');
    exit;
}

$customer_name = $_SESSION['customer_name'];
$customer_email = $_SESSION['customer_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="../assets/css/custom_dashboar.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <style>
        /* Add any additional styles here if needed */
    </style>
</head>
<body class="dashboard-page">

<div class="header">
    <div class="welcome">
        Welcome, <strong><?php echo htmlspecialchars($customer_name); ?></strong>
    </div>
    <div class="profile-container">
        <div class="profile-box">
            <img src="../assets/images/geetha.jpg" alt="User profile" />
        </div>
    </div>
</div>

<div class="menu">
    <ul>
        <li><a href="#" class="menu-link" data-page="view_account.php" data-css="view_account.css">View Accounts</a></li>
        <li><a href="#" class="menu-link" data-page="link_accountt.php" data-css="link_account.css">Link New Account</a></li>
        <li><a href="#" class="menu-link" data-page="fund_transfer.php" data-css="fund_transfer.css">Fund Transfer</a></li>
        <li><a href="#" class="menu-link" data-page="transaction_history.php" data-css="transaction_history.css">Transaction History</a></li>
        <li><a href="#" class="menu-link" data-page="changepassword.php" data-css="">Change Password</a></li>
        <li><a href="customer_logout.php">Logout</a></li>
    </ul>
</div>

<div id="dynamic-content">
    <p>Welcome to your Dashboard. Please select an option from the menu.</p>
</div>

<script>
$(document).ready(function() {
    // Load content when menu item is clicked
    $('.menu-link').click(function(e) {
        e.preventDefault();
        
        var page = $(this).data('page');
        var cssFile = $(this).data('css');

        // Load CSS dynamically
        $('link.dynamic-css').remove();
        if (cssFile) {
            var newLink = $('<link rel="stylesheet" type="text/css" class="dynamic-css" href="../assets/css/' + cssFile + '">');
            $('head').append(newLink);
        }

        $('#dynamic-content').html('<p>Loading...</p>');

        $('#dynamic-content').load(page, function(response, status, xhr) {
            if (status == "error") {
                $('#dynamic-content').html('<p>Error loading content. Please try again.</p>');
            }
        });
    });

    // Handle password change form submission via AJAX
    $(document).on('submit', '#password-change-form', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: 'changepassword.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(data) {
                $('#dynamic-content').html(data);
            },
            error: function() {
                $('#dynamic-content').html('<p>Error processing password change.</p>');
            }
        });
    });

    // Handle transaction filter form submission via AJAX
    $(document).on('submit', '#transaction-filter-form', function(e) {
        e.preventDefault();

        const from = $('#from_date').val();
        const to = $('#to_date').val();
        const today = new Date().toISOString().split('T')[0];

        if (!from && !to) {
            alert('Please enter From and/or To dates.');
            return;
        }
        if (from && from > today) {
            alert('From date cannot be in the future.');
            return;
        }
        if (to && to > today) {
            alert('To date cannot be in the future.');
            return;
        }
        if (from && to && from > to) {
            alert('From date cannot be after To date.');
            return;
        }

        $('#dynamic-content').html('<p>Loading transactions...</p>');

        $.ajax({
            url: 'transaction_history.php',
            type: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(data) {
                $('#dynamic-content').html(data);
            },
            error: function() {
                $('#dynamic-content').html('<p>Error loading transaction history.</p>');
            }
        });
    });
});
</script>

</body>
</html>