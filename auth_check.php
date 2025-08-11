<?php
session_start();
// Standardized to check $_SESSION['admin'] instead of $_SESSION['user_logged_in']
if (!isset($_SESSION['admin'])) {
    // Redirect to login page if user is not authenticated
     header("Location: index.php");
    exit();
}
?>


   
