<?php
session_start();
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Safer typecasting

    try {
        // Prepare and execute a secure SELECT query to get the photo
        $stmt = $conn->prepare("SELECT photo FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if record exists
        if ($result->num_rows > 0) {
            $photoData = $result->fetch_assoc();
            $photoName = $photoData['photo'];

            // Delete student from DB
            $deleteStmt = $conn->prepare("DELETE FROM students WHERE id = ?");
            $deleteStmt->bind_param("i", $id);
            $deleteStmt->execute();

            if ($deleteStmt->affected_rows > 0) {
                // Delete photo from uploads folder if it exists
                if (!empty($photoName) && file_exists("uploads/$photoName")) {
                    unlink("uploads/$photoName");
                }

                $_SESSION['success'] = "Student deleted successfully!";
            } else {
                $_SESSION['error'] = "Failed to delete student.";
            }
        } else {
            $_SESSION['error'] = "Student not found.";
        }

        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
} else {
    $_SESSION['error'] = "Invalid request.";
}

// Redirect to view_student.php
header("Location: view_student.php");
exit;
?>
<footer class="footer text-center py-2">
    <div class="container">
        &copy; <?php echo date('Y'); ?> Student Management System. All rights reserved.
    </div>
</footer>
