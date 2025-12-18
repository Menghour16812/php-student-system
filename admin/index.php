<?php
include "../db.php";

// Teachers
$teacher_query = "SELECT COUNT(*) as total FROM data_teacher";
$teacher_result = mysqli_query($conn, $teacher_query);
$total_teachers = mysqli_fetch_assoc($teacher_result)['total'];

// Students
$student_query = "SELECT COUNT(*) as total FROM data_student";
$student_result = mysqli_query($conn, $student_query);
$total_students = mysqli_fetch_assoc($student_result)['total'];
//  Attendance 
$att_query = "SELECT COUNT(DISTINCT student_id) as present FROM data_attendance WHERE status='Present' AND date = CURDATE()";
$att_result = mysqli_query($conn, $att_query);
$present_today = mysqli_fetch_assoc($att_result)['present'];
$attendance_pct = ($total_students > 0) ? round(($present_today / $total_students) * 100) : 0;

// Reports 
$report_query = "SELECT COUNT(*) as total FROM data_reports WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
$report_result = mysqli_query($conn, $report_query);
$new_reports = mysqli_fetch_assoc($report_result)['total'] ?? 0;
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 280px;
            --primary-blue: #242c46ff;
            --light-bg: #f4f7f6;
            --blue-accent: #0d6efd;
            --green-accent: #198754;
            --orange-accent: #fd7e14;
            --red-accent: #dc3545;
        }

        body {
            background-color: var(--light-bg);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            width: var(--sidebar-width);
            background-color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            padding: 1rem;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
            z-index: 1000;
        }

        .sidebar .nav-link {
            color: #495057;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            text-decoration: none;
            margin-bottom: 4px;
        }

        .sidebar .nav-link.active {
            background-color: var(--primary-blue) !important;
            color: #fff !important;
        }

        .sidebar .nav-link:hover:not(.active) {
            background-color: #e9ecef;
            color: #000;
        }

        .sidebar-header {
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
            margin-bottom: 1.5rem;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 0;
            min-height: 100vh;
        }

        .admin-navbar {
            background-color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .dashboard-card {
            background: #fff;
            border-radius: 0.75rem;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #fff;
        }

        .icon-blue {
            background-color: var(--blue-accent);
        }

        .icon-green {
            background-color: var(--green-accent);
        }

        .icon-orange {
            background-color: var(--orange-accent);
        }

        .icon-red {
            background-color: var(--red-accent);
        }

        .activity-card {
            background-color: #fff;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <nav class="sidebar">
        <div class="sidebar-header d-flex align-items-center">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSA75b7P393wl1JIL45_VZ7MqQyZau1j9wT2Q&s"
                alt="Logo" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;" class="me-2">
            <span class="fs-5 fw-bold">Apex Academy</span>
        </div>

        <ul class="nav flex-column" id="sidebarNav">
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="bi bi-grid-fill me-3"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="teacher.php">
                    <i class="bi bi-person-video2 me-3"></i> Manage Teachers
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="student.php">
                    <i class="bi bi-people-fill me-3"></i> Manage Students
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="attendance.php">
                    <i class="bi bi-card-checklist me-3"></i> Attendance
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="score.php">
                    <i class="bi bi-pencil-square me-3"></i> Scores
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="report.php">
                    <i class="bi bi-bar-chart-line-fill me-3"></i> View Reports
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="setting.php">
                    <i class="bi bi-gear-fill me-3"></i> Settings
                </a>
            </li>
        </ul>

        <hr class="my-4">

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-danger" href="../auth/login.php">
                    <i class="bi bi-box-arrow-left me-3"></i> Logout
                </a>
            </li>
        </ul>
    </nav>

    <div class="main-content">
        <nav class="admin-navbar d-flex justify-content-between align-items-center">
            <div class="search-box input-group w-50">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control border-start-0" placeholder="Search...">
            </div>

            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i> Admin
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <!-- <li><a class="dropdown-item" href="profile.php">Profile</a></li> -->
                    <li><a class="dropdown-item" href="setting.php">Settings</a></li>
                </ul>
            </div>
        </nav>

        <div class="container-fluid px-4 py-4">
            <h2 class="mb-4">Admin Dashboard</h2>

            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon icon-blue me-3"><i class="bi bi-person-fill"></i></div>
                        <div>
                            <h4 class="mb-0 fw-bold"><?php echo $total_teachers; ?></h4>
                            <p class="text-muted mb-0">Total Teachers</p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon icon-green me-3"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <h4 class="mb-0 fw-bold"><?php echo $total_students; ?></h4>
                            <p class="text-muted mb-0">Total Students</p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon icon-orange me-3"><i class="bi bi-patch-check-fill"></i></div>
                        <div>
                            <h4 class="mb-0 fw-bold"><?php echo $attendance_pct; ?>%</h4>
                            <p class="text-muted mb-0">Attendance</p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <div class="dashboard-card">
                        <div class="card-icon icon-red me-3"><i class="bi bi-bar-chart-fill"></i></div>
                        <div>
                            <h4 class="mb-0 fw-bold"><?php echo $new_reports; ?></h4>
                            <p class="text-muted mb-0">New Reports</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="activity-card">
                        <h5>Recent Activities</h5>
                        <ul class="list-unstyled mt-3">
                            <li class="mb-3"><small class="text-primary fw-bold">2 min ago</small><br>Mark Spencer submitted attendance</li>
                            <li class="mb-3"><small class="text-success fw-bold">3 days ago</small><br>Sarah Lee added as student</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="activity-card">
                        <h5>Attendance Trend</h5>
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px; border: 1px dashed #ccc;">
                            <p class="text-muted">Chart Visualization Area</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get the current file name from the URL
            const currentPath = window.location.pathname.split('/').pop() || 'index.php';
            const navLinks = document.querySelectorAll('.sidebar .nav-link');

            navLinks.forEach(link => {
                const linkHref = link.getAttribute('href');
                // Remove 'active' class from all links
                link.classList.remove('active');

                // If the link's href matches the current page name, make it active
                if (linkHref === currentPath) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>

</html>