<?php
if (ob_get_length()) ob_clean();
ob_start();

require('fpdf/fpdf.php');
include 'db.php';

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Table heading
$pdf->Cell(20, 10, 'ID', 1);
$pdf->Cell(40, 10, 'Photo', 1);
$pdf->Cell(40, 10, 'Name', 1);
$pdf->Cell(50, 10, 'Email', 1);
$pdf->Cell(30, 10, 'Marks', 1);
$pdf->Ln();

$query = "SELECT * FROM students";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $photo = isset($row['photo']) ? basename($row['photo']) : 'N/A';
    $name = isset($row['name']) ? $row['name'] : 'N/A';
    $email = isset($row['email']) ? $row['email'] : 'N/A';
    $marks = isset($row['marks']) ? $row['marks'] : 'N/A';
    $id = isset($row['id']) ? $row['id'] : '';

    $pdf->Cell(20, 10, $id, 1);
    $pdf->Cell(40, 10, $photo, 1);
    $pdf->Cell(40, 10, $name, 1);
    $pdf->Cell(50, 10, $email, 1);
    $pdf->Cell(30, 10, $marks, 1);
    $pdf->Ln();
}

$pdf->Output();
exit;
?>
