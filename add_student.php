<?php
session_start();
include 'db.php';

// File upload folder
$uploadDir = "uploads/";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $name   = trim($_POST['name'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $gender = trim($_POST['gender'] ?? '');
        $class  = trim($_POST['class'] ?? '');
        $phone  = trim($_POST['phone'] ?? '');
        $marks  = trim($_POST['marks'] ?? '');
        $photo  = $_FILES['photo']['name'] ?? '';

        // Validate required fields
        if (empty($name) || empty($email) || empty($gender) || empty($class) || empty($phone) || empty($marks)) {
            throw new Exception("All fields are required.");
        }

        // Validate gender
        if ($gender !== 'Male' && $gender !== 'Female') {
            throw new Exception("Invalid gender selected.");
        }

        // Validate marks
        if (!is_numeric($marks)) {
            throw new Exception("Marks must be a number.");
        }

        // File upload handling
        $photo_tmp = $_FILES['photo']['tmp_name'];
        $photo_path = "";

        // Allowed types
        $allowed = ['image/jpeg', 'image/png'];
        if (!in_array($_FILES['photo']['type'], $allowed)) {
            throw new Exception("Invalid file type. Only JPG/PNG allowed.");
        }

        if ($photo) {
            $photo_path = time() . "_" . basename($photo);
            if (!move_uploaded_file($photo_tmp, $uploadDir . $photo_path)) {
                throw new Exception("File upload failed.");
            }
        }

        // Prepared SQL
        $stmt = $conn->prepare("INSERT INTO students (name, email, gender, class, phone, marks, photo) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssis", $name, $email, $gender, $class, $phone, $marks, $photo_path);
        $stmt->execute();

        $_SESSION['success'] = "Student added successfully!";
        header("Location: view_student.php");
        exit();

    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
}
?>

<?php
if (isset($_SESSION['success'])) {
    echo "<p class='success'>" . $_SESSION['success'] . "</p>";
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo "<p class='error'>" . $_SESSION['error'] . "</p>";
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* All your CSS is here */
    
 body {
     font-family: 'Poppins', sans-serif;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(to right, #daedf0ff, #f3d8edff);
    margin: 0;
    padding: 0;
}

.student-form {
    background-color: #f7ededff;
    max-width: 500px;
    margin: 50px auto;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.student-form h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #0b554cff;
}

.student-form input[type="text"],
.student-form input[type="email"],
.student-form input[type="file"],
.student-form select {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
}

.student-form input[type="submit"] {
    background-color: #0b7064ff;
    color: rgb(241, 213, 213);
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.student-form input[type="submit"]:hover {
    background-color: #0c5046ff;
}

.student-form .btn-secondary {
    display: inline-block;
    margin-top: 15px;
    text-decoration: none;
    background-color: #ccc;
    color: #333;
    padding: 10px 15px;
    border-radius: 6px;
    text-align: center;
    font-size: 14px;
}

.success, .error {
    max-width: 500px;
    margin: 10px auto;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
}

.success {
    background-color: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #81c784;
}

.error {
    background-color: #ffebee;
    color: #c62828;
    border: 1px solid #e57373;
}

    </style>

</head>
<body>
    <form method="POST" enctype="multipart/form-data" class="student-form">
        <h2>Add Student</h2>

        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>

        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <input type="text" name="class" placeholder="Class" required>
        <input type="text" name="marks" placeholder="Marks" required>
        <input type="file" name="photo" accept="image/*" required>

        <input type="submit" name="add" value="Add Student">
        <a href="view_student.php" class="btn btn-secondary"><strong>Back to List</strong></a>
    </form>
<footer class="footer text-center py-2">
    <div class="container">
        &copy; <?php echo date('Y'); ?> Student Management System. All rights reserved.
    </div>
</footer>
</body>
</html>
