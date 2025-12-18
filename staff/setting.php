<?php
require_once "../db.php";
session_start();

/** * AUTHENTICATION CHECK
 * If the session is not set, redirect to login.
 */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id']; 

/** * DATABASE FETCHING
 * Fetching user details from 'data_role' table.
 */
$query = "SELECT * FROM data_role WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user_data = mysqli_fetch_assoc($result);

// If user session exists but ID is not in DB, clear session and login
if (!$user_data) {
    session_destroy();
    header("Location: ../auth/login.php");
    exit();
}

/** * ROLE LOGIC
 * Per your request: Role 2 = Staff Member
 */
$role_label = ($user_data['role'] == 2) ? "Staff Member" : "Administrator";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Profile | <?php echo htmlspecialchars($user_data['name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        :root { --sidebar-width: 280px; --primary-blue: #242c46; --light-bg: #f4f7f6; }
        body { background-color: var(--light-bg); min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        
        .sidebar {
            width: var(--sidebar-width); background-color: #fff; position: fixed;
            top: 0; left: 0; height: 100%; padding: 1rem;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05); z-index: 1000;
        }
        .sidebar .nav-link {
            color: #495057; padding: 0.75rem 1rem; border-radius: 0.5rem;
            display: flex; align-items: center; text-decoration: none; margin-bottom: 4px;
        }
        .sidebar .nav-link.active { background-color: var(--primary-blue) !important; color: #fff !important; }
        
        .main-content { margin-left: var(--sidebar-width); }
        .admin-navbar { background-color: #fff; padding: 1rem 2rem; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05); margin-bottom: 1.5rem; }
        .card { border-radius: 0.75rem; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05); border: none; }
        .profile-img { 
            width: 120px; height: 120px; border-radius: 50%; 
            object-fit: cover; border: 4px solid #fff; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); 
        }

        @media (max-width: 991.98px) { .sidebar { width: 100%; position: relative; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    
    <nav class="sidebar">
        <div class="sidebar-header d-flex align-items-center mb-4 pb-3 border-bottom">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSA75b7P393wl1JIL45_VZ7MqQyZau1j9wT2Q&s" alt="Logo" style="width: 30px; height: 30px; border-radius: 50%;" class="me-2">
            <span class="fs-5 fw-bold">Apex Academy</span>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-grid-fill me-3"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="student.php"><i class="bi bi-people-fill me-3"></i> Manage Students</a></li>
            <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="bi bi-card-checklist me-3"></i> Attendance</a></li>
            <li class="nav-item"><a class="nav-link" href="score.php"><i class="bi bi-pencil-square me-3"></i> Scores</a></li>
            <li class="nav-item"><a class="nav-link active" href="setting.php"><i class="bi bi-person-circle-fill me-3"></i> My Profile</a></li>
        </ul>
        <hr>
        <a class="nav-link text-danger" href="../auth/login.php"><i class="bi bi-box-arrow-left me-3"></i> Logout</a>
    </nav>
    
    <div class="main-content">
        <nav class="admin-navbar d-flex justify-content-between align-items-center">
            <div class="text-muted small fw-bold text-uppercase">Staff Portal / View Profile</div>
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i> <?php echo htmlspecialchars($user_data['name']); ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item text-danger" href="../auth/login.php">Logout</a></li>
                </ul>
            </div>
        </nav>
        
        <div class="container-fluid px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0 fw-bold">User Information</h2>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card p-4 text-center">
                        <div class="d-flex justify-content-center mb-3">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user_data['name']); ?>&background=242c46&color=fff&size=120" class="profile-img">
                        </div>
                        <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user_data['name']); ?></h4>
                        <p class="text-primary fw-semibold"><?php echo $role_label; ?></p>
                        <hr>
                        <div class="text-start">
                            <p class="mb-2 small text-muted text-uppercase fw-bold">Contact Email</p>
                            <p class="mb-3"><i class="bi bi-envelope-fill text-primary me-2"></i> <?php echo htmlspecialchars($user_data['email']); ?></p>
                            
                            <p class="mb-2 small text-muted text-uppercase fw-bold">Employee ID</p>
                            <p class="mb-0"><i class="bi bi-hash text-primary me-2"></i> STAFF-<?php echo str_pad($user_data['id'], 4, '0', STR_PAD_LEFT); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="card p-4 mb-4">
                        <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-info-circle-fill me-2"></i> Employment Details</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small d-block">Full Name</label>
                                <span class="h6 fw-bold"><?php echo htmlspecialchars($user_data['name']); ?></span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small d-block">Role Type</label>
                                <span class="h6 fw-bold"><?php echo $role_label; ?></span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small d-block">Department</label>
                                <span class="h6 fw-bold">Academic Faculty</span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted small d-block">Account Status</label>
                                <span class="badge bg-success">Active Member</span>
                            </div>
                        </div>
                    </div>

                    <div class="card p-4">
                        <h5 class="fw-bold mb-3 text-primary"><i class="bi bi-shield-lock-fill me-2"></i> Access Level</h5>
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle">
                                <thead class="table-light">
                                    <tr class="text-muted small text-uppercase">
                                        <th>Module</th>
                                        <th>Permission Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Student Records</td>
                                        <td><span class="text-success fw-bold"><i class="bi bi-check2-circle"></i> Manage & Edit</span></td>
                                    </tr>
                                    <tr>
                                        <td>Attendance Logging</td>
                                        <td><span class="text-success fw-bold"><i class="bi bi-check2-circle"></i> Full Access</span></td>
                                    </tr>
                                    <tr>
                                        <td>System Settings</td>
                                        <td><span class="text-danger fw-bold"><i class="bi bi-lock-fill"></i> View Only</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>