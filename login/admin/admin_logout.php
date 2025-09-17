<?php
session_start();

// Destroy all session data to log the admin out
session_unset(); // Clears all session variables
session_destroy(); // Destroys the session

// Redirect to the admin login page after logout
header("Location: admin_login.php");
exit;
?>
