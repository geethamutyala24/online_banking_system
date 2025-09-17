<?php
session_start();
 
if (!isset($_SESSION['customer_logged_in'])) {
    exit('Unauthorized access');
}
 
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    // Prevent direct access
    exit('This page can only be loaded via AJAX');
}
 
$conn = mysqli_connect("localhost", "root", "", "bank_system");
if (!$conn) {
    exit("DB Connection failed: " . mysqli_connect_error());
}
 
$customer_id = $_SESSION['customer_id'];
$accounts_query = "SELECT account_number FROM bank_accounts WHERE customer_id = '$customer_id'";
$accounts_result = mysqli_query($conn, $accounts_query);
 
$account_numbers = [];
while ($row = mysqli_fetch_assoc($accounts_result)) {
    $account_numbers[] = $row['account_number'];
}
 
$from_date = isset($_POST['from_date']) ? $_POST['from_date'] : '';
$to_date = isset($_POST['to_date']) ? $_POST['to_date'] : '';
$selected_account = isset($_POST['account']) ? $_POST['account'] : '';
 
// Validate the dates and selected account
$transactions = [];
$show_table = false;
$error = '';
 
$current_date = date('Y-m-d');
 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (($from_date && $from_date > $current_date) || ($to_date && $to_date > $current_date)) {
        $error = "Future dates are not allowed";
    } elseif ($from_date && $to_date && $from_date > $to_date) {
        $error = "From date cannot be after To date";
    } else {
        $query = "SELECT t.*, 
                         sa.account_number as sender_account,
                         ra.account_number as receiver_account
                  FROM transactions t
                  LEFT JOIN bank_accounts sa ON t.sender_account_id = sa.id
                  LEFT JOIN bank_accounts ra ON t.receiver_account_id = ra.id
                  WHERE (sa.account_number IN ('" . implode("','", $account_numbers) . "') 
                         OR ra.account_number IN ('" . implode("','", $account_numbers) . "'))";
 
        if (!empty($from_date)) {
            $query .= " AND t.transaction_date >= '$from_date'";
        }
        if (!empty($to_date)) {
            $query .= " AND t.transaction_date <= '$to_date 23:59:59'";
        }
        if (!empty($selected_account) && in_array($selected_account, $account_numbers)) {
            $query .= " AND (sa.account_number = '$selected_account' OR ra.account_number = '$selected_account')";
        }
 
        $query .= " ORDER BY t.transaction_date DESC";
 
        $result = mysqli_query($conn, $query);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $transactions[] = $row;
            }
            $show_table = true;
        } else {
            $error = "Query error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transaction History</title>
<link rel="stylesheet" href="../assets/css/transaction_history.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
        $(document).ready(function() {
            $('#transaction-filter-form').on('submit', function(e) {
                e.preventDefault();
 
                const toDate = $('#to_date').val();
                if (!toDate) {
                    alert('To Date is required!');
                    return false;
                }
 
                const scrollPosition = $(window).scrollTop();
 
                $.ajax({
                    type: 'POST',
                    url: 'transaction_history.php',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('.container').html($(response).find('.container').html());
                        $('html, body').scrollTop(scrollPosition);
                    },
                    error: function() {
                        alert('Error submitting the form');
                    }
                });
            });
        });
</script>
</head>
<body>
<div class="container">
<h2>Transaction History</h2>
 
    <div class="filter-form">
<?php if ($error): ?>
<div class="error" style="color: red;"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
 
        <form id="transaction-filter-form">
<label>From Date: <input type="date" name="from_date" id="from_date" value="<?php echo htmlspecialchars($from_date); ?>"></label>
<label>To Date: <input type="date" name="to_date" id="to_date" value="<?php echo htmlspecialchars($to_date); ?>"></label>
<label>Account:
<select name="account">
<option value="">All Accounts</option>
<?php foreach ($account_numbers as $acc): ?>
<option value="<?php echo htmlspecialchars($acc); ?>" <?php if ($selected_account == $acc) echo 'selected'; ?>>
<?php echo htmlspecialchars($acc); ?>
</option>
<?php endforeach; ?>
</select>
</label>
<button type="submit">Show Transactions</button>
</form>
</div>
 
    <?php if ($show_table): ?>
<?php if (count($transactions) > 0): ?>
<!-- If "All Accounts" is selected, show a table for each account -->
<?php if (empty($selected_account)): ?>
<?php foreach ($account_numbers as $account): ?>
<h3>Transactions for Account: <?php echo htmlspecialchars($account); ?></h3>
<table border="1" cellpadding="8" cellspacing="0" style="width:100%; margin-top: 20px;">
<thead>
<tr>
<th>Date</th>
<th>Transaction Type</th>
<th>Amount</th>
<th>Sender</th>
<th>Receiver</th>
</tr>
</thead>
<tbody>
<?php foreach ($transactions as $t): ?>
<?php
                                    // Show transactions only for the current account
                                    $is_sender = $t['sender_account'] === $account;
                                    $is_receiver = $t['receiver_account'] === $account;
                                ?>
<?php if ($is_sender || $is_receiver): ?>
<tr>
<td><?php echo htmlspecialchars($t['transaction_date']); ?></td>
 
                                        <?php if ($is_sender): ?>
<td>Debit</td>
<td><?php echo number_format($t['amount'], 2); ?></td>
<?php elseif ($is_receiver): ?>
<td>Credit</td>
<td><?php echo number_format($t['amount'], 2); ?></td>
<?php endif; ?>
 
                                        <td><?php echo htmlspecialchars($t['sender_account']); ?></td>
<td><?php echo htmlspecialchars($t['receiver_account']); ?></td>
</tr>
<?php endif; ?>
<?php endforeach; ?>
</tbody>
</table>
<?php endforeach; ?>
<?php else: ?>
<!-- If a specific account is selected, show its transactions in a single table -->
<table border="1" cellpadding="8" cellspacing="0" style="width:100%; margin-top: 20px;">
<thead>
<tr>
<th>Date</th>
<th>Transaction Type</th>
<th>Amount</th>
<th>Sender</th>
<th>Receiver</th>
</tr>
</thead>
<tbody>
<?php foreach ($transactions as $t): ?>
<?php if ($t['sender_account'] === $selected_account || $t['receiver_account'] === $selected_account): ?>
<tr>
<td><?php echo htmlspecialchars($t['transaction_date']); ?></td>
 
                                    <?php if ($t['sender_account'] === $selected_account): ?>
<td>Debit</td>
<td><?php echo number_format($t['amount'], 2); ?></td>
<?php elseif ($t['receiver_account'] === $selected_account): ?>
<td>Credit</td>
<td><?php echo number_format($t['amount'], 2); ?></td>
<?php endif; ?>
 
                                    <td><?php echo htmlspecialchars($t['sender_account']); ?></td>
<td><?php echo htmlspecialchars($t['receiver_account']); ?></td>
</tr>
<?php endif; ?>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
<?php else: ?>
<p>No transactions found for selected filters.</p>
<?php endif; ?>
<?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
<p>No transactions found matching your criteria.</p>
<?php else: ?>
<p>Please enter filter criteria to view transactions.</p>
<?php endif; ?>
</div>
</body>
</html>
 
<?php 
if (isset($conn) && $conn) {
    mysqli_close($conn);
}
?>