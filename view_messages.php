<?php
session_start();
include 'db.php';

// Handle delete request
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM messages WHERE id = $id");
    echo "<script>
        window.location.href = 'view_messages.php?deleted=1';
    </script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Messages</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

<div class="container my-5">
    <h2 class="mb-4 text-center"><strong>Contact Messages</strong></h2>

    <?php if (isset($_GET['deleted'])): ?>
        <script>
        Swal.fire({
            icon: 'success',
            title: 'Message deleted!',
            toast: true,
            timer: 2000,
            position: 'top-end',
            showConfirmButton: false
        });
        </script>
    <?php endif; ?>

    <table class="table table-bordered table-striped shadow">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC");
            if (mysqli_num_rows($result) > 0) {
                $i = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$i}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['message']}</td>
                            <td>{$row['created_at']}</td>
                            <td>
                                <button class='btn btn-sm btn-danger' onclick='confirmDelete({$row['id']})'>Delete</button>
                            </td>
                          </tr>";
                    $i++;
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No messages yet.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'This message will be permanently deleted.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'view_messages.php?delete_id=' + id;
        }
    });
}
</script>
<footer class="footer text-center py-2">
    <div class="container">
        &copy; <?php echo date('Y'); ?> Student Management System. All rights reserved.
    </div>
</footer>

</body>
</html>
