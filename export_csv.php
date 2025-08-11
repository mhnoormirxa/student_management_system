<?php
if (ob_get_length()) ob_clean();
ob_start(); // Start output buffer

include 'db.php'; // Tumhari database file

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="students.csv"');

$output = fopen("php://output", "w");

// Heading line
fputcsv($output, ['ID', 'Photo', 'Name', 'Email', 'Marks']);

$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $id = isset($row['id']) ? $row['id'] : '';
    $photo = isset($row['photo']) ? basename($row['photo']) : 'N/A';
    $name = isset($row['name']) ? $row['name'] : '';
    $email = isset($row['email']) ? $row['email'] : '';
    $marks = isset($row['marks']) ? $row['marks'] : '';

    // Action column remove kar diya (DB mein exist nahi karta)
    fputcsv($output, [$id, $photo, $name, $email, $marks]);
}

fclose($output);
exit;
?>


