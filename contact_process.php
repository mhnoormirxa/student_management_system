<?php
include 'db.php'; // DB connection
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        $stmt->execute();
        $stmt->close();

        // ✅ JS alert and redirect back to contact.php
        echo "<script>
                alert('Your message has been sent successfully!');
                window.location.href = 'contact.php';
              </script>";
    } else {
        echo "<script>
                alert('Please fill in all fields.');
                window.location.href = 'contact.php';
              </script>";
    }
}
?>
<footer class="footer text-center py-2">
    <div class="container">
        &copy; <?php echo date('Y'); ?> Student Management System. All rights reserved.
    </div>
</footer>
