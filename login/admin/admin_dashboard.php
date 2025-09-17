<?php
session_start();

// Check if the admin is logged in, otherwise redirect to login page
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

// Fetch admin information from session
$admin_name = $_SESSION['admin_name'];
$admin_email = $_SESSION['admin_email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/banking/assets/css/admin_dashboar.css" />
    <link rel="icon" type="image/png" href="../assets/images/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body class="dashboard-page">

<div class="header">
    <div class="welcome">
        Welcome, <strong><?php echo htmlspecialchars($admin_name); ?></strong> (Admin)
    </div>

    <div class="profile-container">
        <div class="profile-box">
            <img src="../../assets/images/geetha.jpg" alt="Admin profile" />
        </div>
    </div>
</div>

<!-- Horizontal menu bar -->
<div  class="top-navbar">
    <ul>
        <li><a href="#" class="menu-link" data-page="../admin/add_customer.php" data-css="add_customer.css">Add User</a></li>
        <li><a href="#" class="menu-link" data-page="../admin/view_customer.php" data-css="view_customer.css">View All Users</a></li>
        <li><a href="#" class="menu-link" data-page="../admin/change_password.php" data-css="admin_changepassword.css">Change Password</a></li>
        <li><a href="admin_logout.php">Logout</a></li>
    </ul>
</div>

<!-- Content area -->
<div id="dynamic-content">
    <p>Welcome to the Admin Dashboard. Please select an option from the menu.</p>
</div>

<script>
$(document).ready(function () {
    $('.menu-link').click(function (e) {
        e.preventDefault(); // Prevent default link behavior

        var page = $(this).data('page');
        console.log("Loading page: " + page); // Log the page URL

        var cssFile = $(this).data('css');

        // Remove any previous CSS files
        $('link[rel="stylesheet"][type="text/css"]').each(function () {
            if (this.href.includes("assets/css/")) {
                $(this).remove();
            }
        });

        // Append new CSS
        var newLink = $('<link rel="stylesheet" type="text/css" href="../assets/css/' + cssFile + '">');
        $('head').append(newLink);

        // Show loading message
        $('#dynamic-content').html('<p>Loading...</p>');

        // Load the content for the selected page
        $('#dynamic-content').load(page);
    });

    // Handle delete button click
    $(document).on('click', '.delete-btn', function () {
        var customerId = $(this).data('customer-id');  // Get customer_id from button data

        if (confirm('Are you sure you want to delete this customer?')) {
            $.ajax({
                url: 'delete_customer.php',  // Path to your PHP script
                type: 'GET',
                data: { customer_id: customerId },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        alert(response.message);
                        // Remove the customer row from the table
                        $('button[data-customer-id="' + customerId + '"]').closest('tr').remove();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('An error occurred while deleting the customer.');
                }
            });
        }
    });
});
</script>

</body>
</html>
