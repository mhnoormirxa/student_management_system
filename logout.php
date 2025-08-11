
<?php
session_start();

// Destroy session
session_unset();
session_destroy();

// Redirect to login page
header("Location: index.php");
exit();
?>
<footer class="footer text-center py-2">
    <div class="container">
        &copy; <?php echo date('Y'); ?> Student Management System. All rights reserved.
    </div>
</footer>

