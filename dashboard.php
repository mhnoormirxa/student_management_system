<?php
session_start();
include 'db.php';

// Total students
$totalStudents = 0;
$res = mysqli_query($conn, "SELECT COUNT(*) as total FROM students");
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $totalStudents = $row['total'];
}

// Average marks
$avgMarks = "N/A";
$res = mysqli_query($conn, "SELECT AVG(marks_obtained) as avg_marks FROM marks");
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $avgMarks = $row['avg_marks'] ? round($row['avg_marks'], 2) : "N/A";
}

// Recent 3 students
$recentStudents = [];
$res = mysqli_query($conn, "SELECT name, email, photo FROM students ORDER BY created_at DESC LIMIT 3");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $recentStudents[] = $row;
    }
}

// Subject-wise Average Marks (needed for avgSubjectChart)
$subjectData = [];
$res = mysqli_query($conn, "SELECT subject, AVG(marks_obtained) as avg_marks FROM marks GROUP BY subject");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $subjectData[] = $row;
    }
}

// Gender Count for Bar Chart
$genderCounts = ['Male' => 0, 'Female' => 0];
$res = mysqli_query($conn, "SELECT gender, COUNT(*) as total FROM students GROUP BY gender");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $gender = ucfirst(strtolower($row['gender']));
        $genderCounts[$gender] = $row['total'];
    }
}


$topScorers = [];
$res = mysqli_query($conn, "
    SELECT s.name, SUM(m.marks_obtained) as total_marks 
    FROM students s 
    JOIN marks m ON s.id = m.student_id 
    GROUP BY s.id 
    ORDER BY total_marks DESC 
    LIMIT 5
");
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $topScorers[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Student Management System</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: #c6d5e4ff;
            font-family: 'Segoe UI', sans-serif;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
        }
        .student-photo, .admin-photo {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .navbar {
            margin-bottom: 20px;
        }
        .chart-container {
            width: 100%;
            height: 215px ;
            max-width: 300px;
            margin: 0 auto;
        }

        .action-buttons a {
            transition: all 0.3s ease;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .action-buttons a:hover {
            transform: scale(1.05);
             box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .bg-soft-blue {
    background-color: #b1b9bdff; /* light sky blue */
        }
        .bg-soft-black {
    background-color: #bdb289ff; /* creamy pastel yellow */
        }   
        .bg-soft-gray {
    background-color: #f3e0e0ff ; /* soft light gray */
        }
        .bg-soft-white {
    background-color: #ecdfe8ff; /* soft light gray */
        }
        .card {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    border: none;
        }
        /* Sidebar width */
#sidebar {
    width: 210px;
    transition: all 0.3s ease;
    z-index: 1000;
}

/* Push page content when sidebar is visible */
#main-content {
    margin-left: 240px;
    transition: margin-left 0.3s ease;
}

/* Hamburger button (mobile only) */
#toggleSidebarBtn {
    display: none;
    background: none;
    border: none;
    font-size: 24px;
    color: #fff;
    margin: 10px;
    z-index: 1100;
}

/* Mobile responsiveness */
@media (max-width: 768px) {
    #sidebar {
        left: -240px;
        position: fixed;
        top: 0;
    }

    #sidebar.active {
        left: 0;
    }

    #toggleSidebarBtn {
        display: block;
        position: absolute;
        top: 10px;
        left: 10px;
    }

    #main-content {
        margin-left: 0;
    }
}

    </style>
</head>
<!-- ☰ Hamburger Button -->
<button id="toggleSidebarBtn"><i class="fas fa-bars"></i></button>
<body>
    <!-- ✅ SIDEBAR START -->
<nav id="sidebar" class="bg-dark text-white position-fixed vh-100 d-flex flex-column p-3">
    <h4 class="text-center mb-4">Admin Panel</h4>
    <ul class="nav nav-pills flex-column">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link text-white"><i class="fas fa-home me-2"></i>Dashboard</a>
        </li>
        <li class="nav-item">
            <a href="view_student.php" class="nav-link text-white"><i class="fas fa-users me-2"></i>View Students</a>
        </li>
        <li class="nav-item">
            <a href="add_student.php" class="nav-link text-white"><i class="fas fa-user-plus me-2"></i>Add Student</a>
        </li>
        <li class="nav-item">
            <a href="view_messages.php" class="nav-link text-white"><i class="fas fa-envelope-open-text me-2"></i>View Messages</a>
        </li>
        <li class="nav-item">
            <a href="contact.php" class="nav-link text-white"><i class="fas fa-paper-plane me-2"></i>Contact Us</a>
        </li>
        <li class="nav-item">
            <a href="#" onclick="showLogoutPopup()" class="nav-link text-white"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
        </li>
    </ul>
</nav>
<!-- ✅ SIDEBAR END -->

<!-- ✅ Navbar with Admin Profile -->
 <nav class="navbar navbar-expand-lg px-4" style="background-color: #526475ff;">
     <!-- Centered Title -->
    <h4 class="position-absolute top-50 start-50 translate-middle text-white m-0"><strong>Student Dashboard</strong></h4>
     <!-- Right Side Admin Info -->
    <div class="ms-auto d-flex align-items-center">
        <span class="text-white me-3"><strong> Admin, Profile</strong></span>
        <img src="uploads/admin_photo.jpg" alt="Admin Profile" class="admin-photo border border-black">
    </div>
</nav>

<div style="text-align: center;">
  <h1><strong>Welcome, Admin</strong><a href="#" onclick="showLogoutPopup()" class="btn btn-dark btn-sm float-end" style="margin: 10px;"><strong>Log out</strong></a></h1>
</div>

  
<div class="container py-4">
    <div class="mb-4">

        <!-- Button Group -->
    <div class="d-flex flex-wrap justify-content-center gap-4 my-4 action-buttons">
    <a href="add_student.php" class="btn btn-outline-primary btn-lg shadow rounded-pill px-5">
        ➕ Add Student
    </a>
    <a href="view_student.php" class="btn btn-outline-success btn-lg shadow rounded-pill px-5">
        📄 View Students
    </a>
    </div>

    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card text-center p-4 bg-soft-blue">
                <h4>Total Students</h4>
                <p class="display-6 text-success"><?= $totalStudents ?></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center p-4 bg-soft-black">
                <h4>Average Marks</h4>
                <p class="display-6 text-warning"><?= $avgMarks ?></p>
            </div>
        </div>
    </div>

    <div class="card mb-4 p-4 bg-soft-gray">
    <h5 class="mb-3">Recent Students</h5>
    <div class="row">
        <?php foreach ($recentStudents as $student): ?>
            <div class="col-md-4 text-center mb-3">
                <img src="uploads/<?= $student['photo'] ?>" class="student-photo mb-2">
                <h6><?= $student['name'] ?></h6>
                <small><?= $student['email'] ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</div>

    <!-- CHARTS -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card p-3 bg-soft-white">
                <h5> Average Marks per Subject</h5>
                <canvas id="avgSubjectChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
        <div class="card p-3 bg-soft-white text-center">
        <h5 class="mb-3">Gender Distribution</h5>
        <div class="chart-container mx-auto" style="max-width: 300px;">
            <canvas id="genderDonutChart"></canvas>
        </div>
        <p class="mt-2">Total: <?= $totalStudents ?></p>
        <div class="d-flex justify-content-center gap-3">
            <span><span style="color:#4d87c8;">●</span> Male</span>
            <span><span style="color:#ff99c8;">●</span> Female</span>
        </div>
        </div>
    </div>



</div>

    <div class="card p-4 mb-5 bg-soft-white">
        <h5>The Top 5 Scorers</h5>
        <canvas id="topScorersChart"></canvas>
    </div>
</div>

<script>
    function showLogoutPopup() {
    Swal.fire({
        title: 'Are you sure?',
        text: "You will be logged out of the system!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, log me out',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "logout.php";
        }
    });
}
    const avgSubjectChart = new Chart(document.getElementById("avgSubjectChart"), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($subjectData, 'subject')) ?>,
            datasets: [{
                label: 'Avg Marks',
                data: <?= json_encode(array_map('floatval', array_column($subjectData, 'avg_marks'))) ?>,
                backgroundColor: '#7280acff'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    const genderDonutChart = new Chart(document.getElementById("genderDonutChart"), {
    type: 'doughnut',
    data: {
        labels: ['Male', 'Female'],
        datasets: [{
            data: [<?= $genderCounts['Male'] ?>, <?= $genderCounts['Female'] ?>],
            backgroundColor: ['#4d87c8', '#ff99c8'],
            borderWidth: 1
        }]
    },
    options: {
        cutout: '70%',
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return `${context.label}: ${context.raw}`;
                    }
                }
            }
        }
    }
});



    const topScorersChart = new Chart(document.getElementById("topScorersChart"), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($topScorers, 'name')) ?>,
            datasets: [{
                label: 'Total Marks',
                data: <?= json_encode(array_map('intval', array_column($topScorers, 'total_marks'))) ?>,
                backgroundColor: '#917bccff'
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y',
            scales: {
                x: { beginAtZero: true }
            }
        }
    });
    const toggleBtn = document.getElementById("toggleSidebarBtn");
    const sidebar = document.getElementById("sidebar");

    toggleBtn.addEventListener("click", () => {
        sidebar.classList.toggle("active");
    });

</script>

<footer class="footer text-center py-2">
    <div class="container">
        &copy; <?php echo date('Y'); ?> Student Management System. All rights reserved.
    </div>
</footer>
</body>
</html>
