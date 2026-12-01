
<?php
session_start();

// Remove customer login information
unset($_SESSION["customer_id"]);
unset($_SESSION["customer_name"]);
unset($_SESSION["customer_email"]);

// Destroy the session
session_destroy();

// Return to the login page
header("Location: login.php");
exit();
?>