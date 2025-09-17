<?php
session_start();

// Check if the admin is logged in, otherwise redirect to login page
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

// Include the database connection
include_once '../../db_connection.php';

// Check if customer_id is provided
if (isset($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];

    // Start a transaction to ensure both queries are executed properly
    $conn->begin_transaction();

    try {
        // Delete all related transactions first
        $stmt = $conn->prepare("DELETE FROM transactions WHERE sender_account_id IN (SELECT id FROM bank_accounts WHERE customer_id = ?) OR receiver_account_id IN (SELECT id FROM bank_accounts WHERE customer_id = ?)");
        $stmt->bind_param("ii", $customer_id, $customer_id);
        if ($stmt->execute() === false) {
            throw new Exception("Error deleting related transactions: " . $stmt->error);
        }
        echo "Deleted related transactions.<br>"; // Debug message

        // Delete all related records from the bank_accounts table
        $stmt = $conn->prepare("DELETE FROM bank_accounts WHERE customer_id = ?");
        $stmt->bind_param("i", $customer_id);
        if ($stmt->execute() === false) {
            throw new Exception("Error deleting related bank accounts: " . $stmt->error);
        }
        echo "Deleted bank accounts.<br>"; // Debug message

        // Then, delete the customer from the customer table
        $stmt = $conn->prepare("DELETE FROM customer WHERE customer_id = ?");
        $stmt->bind_param("i", $customer_id);
        if ($stmt->execute() === false) {
            throw new Exception("Error deleting customer: " . $stmt->error);
        }
        echo "Deleted customer.<br>"; // Debug message

        // Commit the transaction if all deletions were successful
        $conn->commit();

        // Redirect to the customer list page with success message
        echo "<script>alert('Customer deleted successfully!'); window.location.href = 'admin_dashboard.php';</script>";

    } catch (Exception $e) {
        // If an error occurs, roll back the transaction
        $conn->rollback();
        echo "<script>alert('Error deleting customer: " . $e->getMessage() . "'); window.location.href = 'admin_dashboard.php';</script>";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    // Redirect to the customer list page if no customer_id is provided
    echo "<script>alert('No customer ID provided!'); window.location.href = 'admin_dashboard.php';</script>";
    exit;
}
?>
