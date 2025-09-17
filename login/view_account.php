<?php
session_start();

if (!isset($_SESSION['customer_logged_in'])) {
    echo "<p style='color: red;'>You must be logged in to view accounts.</p>";
    exit;
}

$customer_id = $_SESSION['customer_id'];
$conn = new mysqli("localhost", "root", "", "bank_system");

if ($conn->connect_error) {
    echo "<p style='color: red;'>Database connection failed: " . $conn->connect_error . "</p>";
    exit;
}

$query = $conn->prepare("SELECT bank_name, account_number, account_type, available_balance FROM bank_accounts WHERE customer_id = ?");
$query->bind_param("i", $customer_id);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Linked Accounts</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .table-container {
            padding: 20px;
        }

        h2 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }

        /* Scroll container */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Table styling */
        .customer-table {
            width: 100%;
            min-width: 600px; /* force horizontal scroll if screen < 600px */
            border-collapse: collapse;
            margin: auto;
        }

        .customer-table th, .customer-table td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        .customer-table th {
            background-color: #4CAF50;
            color: white;
        }

        .customer-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .customer-table tr:hover {
            background-color: #f1f1f1;
        }

        /* Responsive text sizing */
        @media (max-width: 600px) {
            h2 {
                font-size: 20px;
            }

            .customer-table {
                font-size: 12px;
            }

            .customer-table th, .customer-table td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="table-container">
        <h2>Linked Bank Accounts</h2>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th>Bank Name</th>
                            <th>Account Number</th>
                            <th>Account Type</th>
                            <th>Available Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['bank_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['account_number']); ?></td>
                                <td><?php echo htmlspecialchars($row['account_type']); ?></td>
                                <td><?php echo number_format($row['available_balance'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>No bank accounts linked yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
$query->close();
$conn->close();
?>
