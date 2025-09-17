<?php
session_start();
header('Content-Type: application/json');

// Check if the request is from the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_SESSION['customer_logged_in'])) {
        echo json_encode(['success' => false, 'message' => 'Please log in first.']);
        exit;
    }

    $customer_id = $_SESSION['customer_id'];

    $conn = mysqli_connect("localhost", "root", "", "bank_system");
    if (!$conn) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
        exit;
    }

    // Get form values
    $from_account = isset($_POST['from_account']) ? trim($_POST['from_account']) : '';
$to_account = isset($_POST['to_account']) ? trim($_POST['to_account']) : '';
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;


    if (empty($from_account) || empty($to_account) || $amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Please fill all fields correctly.']);
        exit;
    }

    if ($from_account === $to_account) {
        echo json_encode(['success' => false, 'message' => 'Source and destination accounts must be different.']);
        exit;
    }

    // Check source account belongs to user
    $from_query = "SELECT * FROM bank_accounts WHERE account_number = '$from_account' AND customer_id = '$customer_id'";
    $to_query = "SELECT * FROM bank_accounts WHERE account_number = '$to_account'";

    $from_result = mysqli_query($conn, $from_query);
    $to_result = mysqli_query($conn, $to_query);

    if (mysqli_num_rows($from_result) == 0) {
        echo json_encode(['success' => false, 'message' => 'Source account not found or does not belong to you.']);
        exit;
    }

    if (mysqli_num_rows($to_result) == 0) {
        echo json_encode(['success' => false, 'message' => 'Destination account not found.']);
        exit;
    }

    $from_data = mysqli_fetch_assoc($from_result);
    $to_data = mysqli_fetch_assoc($to_result);

    if ($from_data['available_balance'] < $amount) {
        echo json_encode(['success' => false, 'message' => 'Insufficient balance in source account.']);
        exit;
    }

    // Deduct and add balance
    $deduct_query = "UPDATE bank_accounts SET available_balance = available_balance - $amount WHERE account_number = '$from_account'";
    $add_query = "UPDATE bank_accounts SET available_balance = available_balance + $amount WHERE account_number = '$to_account'";

    $transaction_query = "INSERT INTO transactions (sender_account_id, receiver_account_id, amount, transaction_type) 
                          VALUES ('{$from_data['id']}', '{$to_data['id']}', $amount, 'Debit')";

    mysqli_begin_transaction($conn);
    try {
        mysqli_query($conn, $deduct_query);
        mysqli_query($conn, $add_query);
        mysqli_query($conn, $transaction_query);
        mysqli_commit($conn);
        echo json_encode(['success' => true, 'message' => 'Fund transferred successfully.']);
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo json_encode(['success' => false, 'message' => 'Transaction failed. Please try again.']);
    }

    mysqli_close($conn);
    exit;
}

// If not POST, show the form HTML
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fund Transfer</title>
    <link rel="stylesheet" href="../assets/css/fund_transferS.css">
</head>
<body>
    <div class="container">
        <h2>Transfer Funds</h2>
        <form id="transferForm">
            <label for="from_account">From Account:</label>
            <select name="from_account" id="from_account" required>
                <option value="">--Select Account--</option>
                <?php
                $conn = mysqli_connect("localhost", "root", "", "bank_system");
               $customer_id = isset($_SESSION['customer_id']) ? $_SESSION['customer_id'] : 0;

                $acc_query = "SELECT account_number FROM bank_accounts WHERE customer_id = '$customer_id'";
                $acc_result = mysqli_query($conn, $acc_query);
                while ($row = mysqli_fetch_assoc($acc_result)) {
                    echo "<option value=\"{$row['account_number']}\">{$row['account_number']}</option>";
                }
                mysqli_close($conn);
                ?>
            </select>

            <label for="to_account">To Account:</label>
            <input type="text" name="to_account" id="to_account" required placeholder="Enter destination account number">

            <label for="amount">Amount:</label>
            <input type="number" name="amount" id="amount" step="0.01" min="0.01" required>

            <button type="submit">Transfer</button>
        </form>
    </div>

    <script>
    document.getElementById('transferForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('fund_transfer.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            alert((data.success ? "✅ " : "❌ ") + data.message);
            if (data.success) {
                document.getElementById('transferForm').reset();
            }
        })
        .catch(err => {
            alert("⚠️ Something went wrong.");
        });
    });
    </script>
</body>
</html>
