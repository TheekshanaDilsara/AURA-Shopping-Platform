<?php

session_start(); // Start the session

// Destroy all session variables
$_SESSION = array(); // Clear session variables
session_destroy(); // Destroy the session

// Redirect to the login page
header("Location: index.php");
exit();


?>