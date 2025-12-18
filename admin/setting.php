<?php
require_once "../db.php";
session_start();

// 
$user_id = $_SESSION['user_id'] ?? 1; 

//  Fetch Data 
$user_res = mysqli_query($conn, "SELECT * FROM data_role WHERE id = $user_id");
$user_data = mysqli_fetch_assoc($user_res);

// Fetch School Settings
$sys_res = mysqli_query($conn, "SELECT * FROM system_settings WHERE id = 1");
$sys = mysqli_fetch_assoc($sys_res);

// Update Logic ---
$message = "";


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update Personal Profile
    if (isset($_POST['update_profile'])) {
        $name = mysqli_real_escape_string($conn, $_POST['full_name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        
        $update_query = "UPDATE data_role SET name='$name', email='$email' WHERE id=$user_id";
        if(mysqli_query($conn, $update_query)) {
            header("Location: setting.php?success=1");
            exit();
        }
    }

    // Update School Configurations
    if (isset($_POST['update_system'])) {
        $school = mysqli_real_escape_string($conn, $_POST['school_name']);
        $year = mysqli_real_escape_string($conn, $_POST['academic_year']);
        
        mysqli_query($conn, "UPDATE system_settings SET school_name='$school', academic_year='$year' WHERE id=1");
        header("Location: setting.php?success=1");
        exit();
    }

    // Update Password
    if (isset($_POST['update_password'])) {
        $new_pass = mysqli_real_escape_string($conn, $_POST['new_password']);
 
        mysqli_query($conn, "UPDATE data_role SET password='$new_pass' WHERE id=$user_id");
        header("Location: setting.php?success=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings | Apex Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 280px; --primary-blue: #242c46; --light-bg: #f4f7f6; }
        body { background-color: var(--light-bg); min-height: 100vh; }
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
        .main-content { margin-left: var(--sidebar-width); padding-bottom: 3rem; }
        .admin-navbar { background-color: #fff; padding: 1rem 2rem; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 1.5rem; }
        .card { border: none; border-radius: 0.75rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .nav-pills .nav-link.active { background-color: var(--primary-blue); }
        @media (max-width: 991.98px) { .sidebar { width: 100%; position: relative; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div class="sidebar-header d-flex align-items-center mb-4">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSA75b7P393wl1JIL45_VZ7MqQyZau1j9wT2Q&s" alt="Logo" style="width: 30px; height: 30px; border-radius: 50%;" class="me-2">
            <span class="fs-5 fw-bold">Apex Academy</span>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-grid-fill me-3"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="teacher.php"><i class="bi bi-person-video2 me-3"></i> Manage Teachers</a></li>
            <li class="nav-item"><a class="nav-link" href="student.php"><i class="bi bi-people-fill me-3"></i> Manage Students</a></li>
            <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="bi bi-card-checklist me-3"></i> Attendance</a></li>
            <li class="nav-item"><a class="nav-link" href="score.php"><i class="bi bi-pencil-square me-3"></i> Scores</a></li>
            <li class="nav-item"><a class="nav-link" href="report.php"><i class="bi bi-bar-chart-line-fill me-3"></i> View Reports</a></li>
            <li class="nav-item"><a class="nav-link active" href="setting.php"><i class="bi bi-gear-fill me-3"></i> Settings</a></li>
        </ul>
        <hr class="my-4">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link text-danger" href="../auth/login.php"><i class="bi bi-box-arrow-left me-3"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <nav class="admin-navbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-muted">Role: <strong><?php echo ($user_data['role'] == 1) ? 'Administrator' : 'Staff Member'; ?></strong></h5>
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i> <?php echo htmlspecialchars($user_data['name']); ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item text-danger" href="../auth/login.php">Logout</a></li>
                </ul>
            </div>
        </nav>

        <div class="container-fluid px-4">
            <h2 class="mb-4 fw-bold"><i class="bi bi-sliders me-2 text-primary"></i> System Settings</h2>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i> Settings updated successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body p-4">
                    <ul class="nav nav-pills mb-4" id="settingsTab">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#profile"><i class="bi bi-person-gear me-2"></i>Profile</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#system"><i class="bi bi-building-fill me-2"></i>Institutional</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#security"><i class="bi bi-shield-lock-fill me-2"></i>Security</button>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="profile">
                            <form method="POST">
                                <div class="row mb-3">
                                    <label class="col-md-2 col-form-label fw-semibold">Full Name</label>
                                    <div class="col-md-6">
                                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user_data['name']); ?>">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-2 col-form-label fw-semibold">Email Address</label>
                                    <div class="col-md-6">
                                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user_data['email']); ?>">
                                    </div>
                                </div>
                                <button type="submit" name="update_profile" class="btn btn-primary px-4">Save Profile</button>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="system">
                            <form method="POST">
                                <div class="row mb-3">
                                    <label class="col-md-2 col-form-label fw-semibold">School Name</label>
                                    <div class="col-md-6">
                                        <input type="text" name="school_name" class="form-control" value="<?php echo htmlspecialchars($sys['school_name'] ?? ''); ?>">
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-md-2 col-form-label fw-semibold">Academic Year</label>
                                    <div class="col-md-3">
                                        <select name="academic_year" class="form-select">
                                            <option value="2024-2025" <?php echo ($sys['academic_year'] == '2024-2025') ? 'selected' : ''; ?>>2024-2025</option>
                                            <option value="2025-2026" <?php echo ($sys['academic_year'] == '2025-2026') ? 'selected' : ''; ?>>2025-2026</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" name="update_system" class="btn btn-primary px-4">Update Institutional Data</button>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="security">
                            <form method="POST">
                                <div class="row mb-3">
                                    <label class="col-md-2 col-form-label fw-semibold">New Password</label>
                                    <div class="col-md-4">
                                        <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required>
                                    </div>
                                </div>
                                <button type="submit" name="update_password" class="btn btn-danger px-4">Change Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>