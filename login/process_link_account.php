<?php 
session_start();

if (!isset($_SESSION['customer_logged_in'])) {
    echo "Not logged in.";
    exit;
}

$customer_id = $_SESSION['customer_id'];
$conn = new mysqli("localhost", "root", "", "bank_system");

if ($conn->connect_error) {
    echo "Database connection failed: " . $conn->connect_error;
    exit;
}

$bank_name = $conn->real_escape_string($_POST['bank_name']);
$account_number = $conn->real_escape_string($_POST['account_number']);
$account_type = $_POST['account_type'];
$available_balance = $_POST['available_balance'];

if (empty($bank_name) || empty($account_number) || empty($account_type) || empty($available_balance)) {
    echo "All fields are required.";
    exit;
}

$check_query = $conn->prepare("SELECT * FROM bank_accounts WHERE account_number = ?");
$check_query->bind_param("s", $account_number);
$check_query->execute();
$check_result = $check_query->get_result();

if ($check_result->num_rows > 0) {
    echo "Account number already linked.";
} else {
    $insert_query = $conn->prepare("INSERT INTO bank_accounts (customer_id, bank_name, account_number, account_type, available_balance)
                                    VALUES (?, ?, ?, ?, ?)");
    $insert_query->bind_param("isssd", $customer_id, $bank_name, $account_number, $account_type, $available_balance);

    if ($insert_query->execute()) {
        echo "Bank account linked successfully.";
    } else {
        echo "Error linking account: " . $insert_query->error;
    }
}
?>
