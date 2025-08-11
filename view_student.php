<?php
session_start();
include 'db.php';

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Filters
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter = isset($_GET['marks_filter']) && is_numeric($_GET['marks_filter']) ? (int)$_GET['marks_filter'] : null;

// Sorting
$sort = "id DESC";
$valid_sorts = [
    'name_asc' => 'name ASC', 'name_desc' => 'name DESC',
    'email_asc' => 'email ASC', 'email_desc' => 'email DESC',
    'marks_asc' => 'marks ASC', 'marks_desc' => 'marks DESC'
];
if (isset($_GET['sort']) && array_key_exists($_GET['sort'], $valid_sorts)) {
    $sort = $valid_sorts[$_GET['sort']];
}

// WHERE Conditions
$where = [];
if ($search !== '') $where[] = "(name LIKE '%$search%' OR email LIKE '%$search%')";
if (!is_null($filter)) $where[] = "marks > $filter";
$where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

// SQL Query
$sql = "SELECT * FROM students $where_sql ORDER BY $sort LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);

// Pagination count
$count_sql = "SELECT COUNT(*) AS total FROM students $where_sql";
$count_result = mysqli_query($conn, $count_sql);
$total_row = mysqli_fetch_assoc($count_result);
$total_pages = ceil($total_row['total'] / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        
        <style>
    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', sans-serif;
    }

    h2 {
        text-align: center;
        font-weight: 600;
        color: #333;
    }

    .filter-form {
        background: #ddd0d0ff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 0 8px rgba(0,0,0,0.05);
    }

    .form-control, .form-select {
        border-radius: 8px;
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .export-btn {
        padding: 10px 16px;
        font-weight: 500;
        transition: background 0.3s ease;
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }

    .csv:hover {
        background: #218838;
    }

    .pdf:hover {
        background: #c82333;
    }

    .table {
        background-color: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 12px rgba(0,0,0,0.05);
    }

    th {
        background-color: #f1f1f1;
        color: #333;
    }

    td, th {
        vertical-align: middle !important;
    }

    tr:hover {
        background-color: #f9f9f9;
    }

    .btn-info {
        background-color: #3ac3d8ff;
        border: none;
    }

    .btn-info:hover {
        background-color: #138496;
    }

    .btn-danger {
        background-color: #e94959ff;
        border: none;
    }

    .btn-danger:hover {
        background-color: #c82333;
    }

    .pagination a {
        border-radius: 5px;
        font-weight: 500;
        transition: 0.2s ease-in-out;
    }

    .pagination a.active {
        background-color: #0d6efd;
        color: #fff;
        border-color: #0d6efd;
    }

    .pagination a:hover {
        background-color: #0b5ed7;
        color: white;
    }
    table.table thead tr th {
    background-color: #c9d7eeff;  /* Light sky blue shade */
    color: #000;
    font-weight: bold;
    border-bottom: 2px solid #dee2e6;
    }
    .table-striped tbody tr:nth-of-type(odd) {
    background-color: #f8f9fa;
    }


    </style>
</head>
<body>

<div class="container-fluid mt-4">

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['error'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <h2 class="mb-4"><strong>Student Records</strong></h2>

    <form method="GET" action="" class="mb-4 d-flex flex-wrap gap-2 align-items-left">
        <input type="text" name="search" class="form-control" placeholder="Search by name or email"
            value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" style="max-width: 300px;">
        <button type="submit" class="btn btn-primary">Search</button>

        <select name="marks_filter" class="form-select" style="width:150px">
            <option value="">Filter Marks</option>
            <option value="50" <?= $filter == 50 ? 'selected' : '' ?>>Marks > 50</option>
            <option value="70" <?= $filter == 70 ? 'selected' : '' ?>>Marks > 70</option>
            <option value="90" <?= $filter == 90 ? 'selected' : '' ?>>Marks > 90</option>
        </select>
        <button type="submit" class="btn btn-primary">Apply</button>
    </form>

    <div class="mb-3">
        <a href="export_csv.php" class="export-btn csv">⬇️ Export CSV</a>
        <a href="export_pdf.php" class="export-btn pdf">⬇️ Export PDF</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle text-center">
            <thead>
            <tr>
                <th>ID</th>
                <th>Photo</th>
                <th>
                    Name
                    <a href="?<?= http_build_query(array_merge($_GET, ['sort' => ($sort === 'name ASC' ? 'name_desc' : 'name_asc')])) ?>">↕</a>
                </th>
                <th>
                    Email
                    <a href="?<?= http_build_query(array_merge($_GET, ['sort' => ($sort === 'email ASC' ? 'email_desc' : 'email_asc')])) ?>">↕</a>
                </th>
                <th>
                    Marks
                    <a href="?<?= http_build_query(array_merge($_GET, ['sort' => ($sort === 'marks ASC' ? 'marks_desc' : 'marks_asc')])) ?>">↕</a>
                </th>
                <th>Phone</th>
                <th>Gender</th>
                <th>Class</th>
                <th>Registered At</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><img src="uploads/<?= htmlspecialchars($row['photo']) ?>" alt="Photo"></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['marks']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['gender']) ?></td>
                    <td><?= htmlspecialchars($row['class']) ?></td>
                    <td><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></td>
                    <td>
                        <a class="btn btn-sm btn-info" href="edit_student.php?id=<?= $row['id'] ?>"><strong> Edit</strong></a>
                        <a class="btn btn-sm btn-danger" href="delete_student.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this student?')"><strong> Delete</strong></a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
