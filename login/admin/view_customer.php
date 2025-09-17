<?php
session_start();

// Check if the admin is logged in, otherwise redirect to login page
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

// Include the database connection
include_once '../../db_connection.php';

// Check if the database connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch customer data from the database
$query = "SELECT * FROM customer WHERE status = 'active'";
$result = $conn->query($query);

// Check if any rows are returned
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer List</title>

    <!-- Link to the CSS file -->
    <link rel="stylesheet" href="/banking/assets/css/view_customers.css" />
</head>
<body>

<?php
if ($result->num_rows > 0) {
    echo "<h2>Customer List</h2>";
    echo "<table class='customer-table'>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Full Name</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th>Gender</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['username']) . "</td>
                <td>" . htmlspecialchars($row['email']) . "</td>
                <td>" . htmlspecialchars($row['full_name']) . "</td>
                <td>" . htmlspecialchars($row['phone']) . "</td>
                <td>" . htmlspecialchars($row['dob']) . "</td>
                <td>" . htmlspecialchars($row['gender']) . "</td>
                <td>" . htmlspecialchars($row['address']) . "</td>
                <td>
                    <a href='update_customer.php?customer_id=" . $row['customer_id'] . "' class='action-btn'>Edit</a> |
                    <a href='delete_customer.php?customer_id=" . $row['customer_id'] . "' class='action-btn' onclick=\"return confirm('Are you sure you want to delete this customer?');\">Delete</a>
                </td>
            </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No customers found.</p>";
}

$conn->close();
?>

</body>
</html>
