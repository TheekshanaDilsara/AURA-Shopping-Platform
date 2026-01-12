<?php
//start session
session_start();

//check if admin is logged in, if not redirect to login page
if (!isset($_SESSION['Username'])) 
{
    header("Location: index.php"); // Redirect to login if not logged in
    exit();
}

?>