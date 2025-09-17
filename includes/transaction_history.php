<?php
// Include header
include('includes/header.php');

// Start session
session_start();

// Check if the user is logged in, if not, redirect to login page
if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit();
}

// Database connection
include('db_connection.php');

// Initialize variables for filtering
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';
$account_id = isset($_POST['account_id']) ? $_POST['account_id'] : '';

// Query to fetch the customer's bank accounts
$customer_id = $_SESSION['customer_id'];
$accounts_query = "SELECT id, account_number, account_type FROM bank_accounts WHERE customer_id = '$customer_id'";
$accounts_result = mysqli_query($conn, $accounts_query);

// Build the SQL query for transactions with optional filters
$transaction_query = "SELECT t.date, t.amount, t.transaction_type, t.sender_account, t.receiver_account, 
                            sa.account_number AS sender_account_number, 
                            ra.account_number AS receiver_account_number
                      FROM transactions t
                      JOIN bank_accounts sa ON t.sender_account = sa.id
                      JOIN bank_accounts ra ON t.receiver_account = ra.id
                      WHERE (t.sender_account IN (SELECT id FROM bank_accounts WHERE customer_id = '$customer_id') 
                             OR t.receiver_account IN (SELECT id FROM bank_accounts WHERE customer_id = '$customer_id'))";

// Apply filters if provided
if ($start_date && $end_date) {
    $transaction_query .= " AND t.date BETWEEN '$start_date' AND '$end_date'";
}
if ($account_id) {
    $transaction_query .= " AND (t.sender_account = '$account_id' OR t.receiver_account = '$account_id')";
}

$transaction_query .= " ORDER BY t.date DESC"; // Order transactions by date (most recent first)
$transactions_result = mysqli_query($conn, $transaction_query);

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Transaction History Section -->
    <section class="transaction-history">
        <div class="container">
            <h2>Transaction History</h2>

            <!-- Filter Form -->
            <form action="transaction_history.php" method="POST" class="filter-form">
                <label for="start_date">Start Date:</label>
                <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>">

                <label for="end_date">End Date:</label>
                <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>">

                <label for="account_id">Account:</label>
                <select id="account_id" name="account_id">
                    <option value="">Select Account</option>
                    <?php while ($account = mysqli_fetch_assoc($accounts_result)): ?>
                        <option value="<?php echo $account['id']; ?>" 
                            <?php echo ($account_id == $account['id']) ? 'selected' : ''; ?>>
                            <?php echo $account['account_number'] . ' (' . $account['account_type'] . ')'; ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <button type="submit" class="btn">Filter</button>
            </form>

            <!-- Transaction Table -->
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Transaction Type</th>
                        <th>Sender Account</th>
                        <th>Receiver Account</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($transactions_result) > 0): ?>
                        <?php while ($transaction = mysqli_fetch_assoc($transactions_result)): ?>
                            <tr>
                                <td><?php echo $transaction['date']; ?></td>
                                <td><?php echo number_format($transaction['amount'], 2); ?></td>
                                <td><?php echo $transaction['transaction_type']; ?></td>
                                <td><?php echo $transaction['sender_account_number']; ?></td>
                                <td><?php echo $transaction['receiver_account_number']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">No transactions found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <p><a href="customer_dashboard.php">Back to Dashboard</a></p>
        </div>
    </section>

    <!-- Footer Section -->
    <?php include('includes/footer.php'); ?>

</body>
</html>
