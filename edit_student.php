<?php
session_start();
require_once "db.php";

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Student ID not provided.");
}

$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

$id = $_GET['id'] ?? null; 

if (!$row) {
    die("Student not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST["name"];
    $email   = $_POST["email"];
    $gender  = $_POST["gender"];
    $class   = $_POST["class"];
    $phone   = $_POST["phone"];
    $marks   = $_POST["marks"];

    // Handle image upload
    $imageName = $row["photo"]; // keep existing image if no new image
    if ($_FILES["photo"]["error"] == 0) {
        $imageName = basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], "uploads/" . $imageName);
    }

    try {
        $updateSql = "UPDATE students SET name=?, email=?, gender=?, class=?, phone=?, marks=?, photo=? WHERE id=?";
        $updateStmt = $conn->prepare($updateSql);
        $updateStmt->bind_param("sssssssi", $name, $email, $gender, $class, $phone, $marks, $imageName, $id);
        $updateStmt->execute();
        $successMsg = "Student updated successfully!";

    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
    <style>
      form {
    max-width: 600px;
    margin: auto;
    padding: 30px;
    border: 1px solid #ccc;
    border-radius: 10px;
    background: #f7ededff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

form label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
    color: #333;
}

form input[type="text"],
form input[type="email"],
form input[type="number"],
form select,
form input[type="file"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 15px;
    box-sizing: border-box;
}

form button {
    margin-top: 20px;
    padding: 12px 20px;
    background-color: #1a4222ff;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

form button:hover {
    background-color: #387036ff;
}

form p {
    margin-top: 10px;
    font-style: italic;
    font-size: 14px;
    color: #555;
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #06213bff;
}
  
    </style>
</head>
<body>
    <h2><strong>Edit Student</strong></h2>
    <?php if (isset($successMsg)): ?>
    <div style="background-color: #bcdac3ff; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align:center;">
        <?= $successMsg ?>
    </div>
    <?php endif; ?>
    
    <form method="post" enctype="multipart/form-data">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($row['name'] ?? '') ?>" required><br>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($row['email'] ?? '') ?>" required><br>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male" <?= (isset($row['gender']) && $row['gender'] == "Male") ? "selected" : "" ?>>Male</option>
            <option value="Female" <?= (isset($row['gender']) && $row['gender'] == "Female") ? "selected" : "" ?>>Female</option>
        </select><br>

        <label>Class:</label>
        <input type="text" name="class" value="<?= isset($row['class']) ? htmlspecialchars($row['class']) : '' ?>" required placeholder="Class"><br>

        <label>Phone:</label>
        <input type="text" name="phone" value="<?= isset($row['phone']) ? htmlspecialchars($row['phone']) : '' ?>" required><br>

        <label>Marks:</label>
        <input type="number" name="marks" value="<?= htmlspecialchars($row['marks'] ?? '') ?>" required><br>

        <label>Photo:</label>
        <input type="file" name="photo">
        <p>Current: <?= htmlspecialchars($row['photo'] ?? 'No file') ?></p><br>

        <button type="submit">Update Student</button>
    </form>

    <p style="text-align:center; margin-top: 20px;">
    <a href="view_student.php" style="text-decoration: none; background-color:  #1a4222ff; color: white; padding: 8px 16px; border-radius: 5px; font-weight: bold; display: inline-block;">← Back to List</a>
</p>
<<footer class="footer text-center py-2">
    <div class="container">
        &copy; <?php echo date('Y'); ?> Student Management System. All rights reserved.
    </div>
</footer>
</body>
</html>
