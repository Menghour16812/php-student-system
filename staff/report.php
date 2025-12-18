<?php 
require_once "../db.php"; 

// DATA PROCESSING LOGIC ---

// variables
$total_reports = 0;
$overall_avg = 0;
$subject_stats = [];
$total_passing_count = 0;

// Fetch all data from the reports table
$query = "SELECT * FROM data_reports";
$result = mysqli_query($conn, $query);

if ($result) {
    $total_reports = mysqli_num_rows($result);
    $all_scores = [];

    while($row = mysqli_fetch_assoc($result)) {
        // Use Regex to extract Subject, Class, and Score from the description string
        preg_match('/Class: (.*?) \|/', $row['description'], $class_match);
        preg_match('/Subject: (.*?) \|/', $row['description'], $sub_match);
        preg_match('/Score: (\d+)%/', $row['description'], $score_match);
        
        $subject = $sub_match[1] ?? 'Unknown';
        $score = (int)($score_match[1] ?? 0);
        $all_scores[] = $score;

        // Group data
        if (!isset($subject_stats[$subject])) {
            $subject_stats[$subject] = [
                'total_score' => 0,
                'count' => 0,
                'passing' => 0
            ];
        }
        
        $subject_stats[$subject]['total_score'] += $score;
        $subject_stats[$subject]['count'] += 1;
        if ($score >= 50) {
            $subject_stats[$subject]['passing'] += 1;
            $total_passing_count++;
        }
    }

    //  Average
    if ($total_reports > 0) {
        $overall_avg = round(array_sum($all_scores) / $total_reports, 1);
    }
}

// Calculate overall
$overall_pass_rate = ($total_reports > 0) ? round(($total_passing_count / $total_reports) * 100, 1) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Reports and Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
    :root {
        --sidebar-width: 280px;
        --primary-blue: #242c46ff; 
        --light-bg: #f4f7f6; 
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
        top: 0; left: 0; height: 100%;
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
        padding-bottom: 3rem;
    }
    
    .admin-navbar {
        background-color: #fff;
        padding: 1rem 2rem;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }

    .search-box { max-width: 400px; }

    .card {
        border-radius: 0.75rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05); 
    }
    
    .chart-placeholder {
        height: 300px;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-style: italic;
        text-align: center;
        padding: 20px;
    }

    @media (max-width: 991.98px) {
        .sidebar { width: 100%; height: auto; position: relative; box-shadow: none; }
        .main-content { margin-left: 0; }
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
            <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-grid-fill me-3"></i> Dashboard</a></li>
            <!-- <li class="nav-item"><a class="nav-link" href="teacher.php"><i class="bi bi-person-video2 me-3"></i> Manage Teachers</a></li> -->
            <li class="nav-item"><a class="nav-link" href="student.php"><i class="bi bi-people-fill me-3"></i> Manage Students</a></li>
            <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="bi bi-card-checklist me-3"></i> Attendance</a></li>
            <li class="nav-item"><a class="nav-link" href="score.php"><i class="bi bi-pencil-square me-3"></i> Scores</a></li>
            <li class="nav-item"><a class="nav-link active" href="report.php"><i class="bi bi-bar-chart-line-fill me-3"></i> View Reports</a></li>
            <!-- <li class="nav-item"><a class="nav-link" href="setting.php"><i class="bi bi-gear-fill me-3"></i> Settings</a></li> -->
        </ul>

        <hr class="my-4">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link text-danger" href="../auth/login.php"><i class="bi bi-box-arrow-left me-3"></i> Logout</a></li>
        </ul>
    </nav>
    
    <div class="main-content">
        <nav class="admin-navbar d-flex justify-content-between align-items-center">
            <div class="search-box input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control border-start-0" placeholder="Search reports...">
            </div>
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i> Staff
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <!-- <li><a class="dropdown-item" href="profile.php">Profile</a></li> -->
                    <li><a class="dropdown-item" href="../auth/Logout.php">Logout</a></li>
                </ul>
            </div>
        </nav>
        
        <div class="container-fluid px-4">
            <h2 class="mb-4">School Reports and Analytics</h2>
            
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3"><i class="bi bi-sliders me-2"></i> Report Filters</h5>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Report Type</label>
                            <select class="form-select">
                                <option selected>Overall Performance</option>
                                <option>Attendance Summary</option>
                                <option>Subject Grade Distribution</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Class</label>
                            <select class="form-select">
                                <option selected>All Classes</option>
                                <option>M1</option>
                                <option>M2</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Time Period</label>
                            <select class="form-select">
                                <option selected>Current Semester</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button class="btn btn-success w-100">Generate Report</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card border-info h-100">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Overall Passing Rate</h6>
                            <h3 class="text-info"><?php echo $overall_pass_rate; ?>%</h3>
                            <small class="text-success"><i class="bi bi-check-circle"></i> Target: 50%+</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-warning h-100">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Avg Midterm Score</h6>
                            <h3 class="text-warning"><?php echo $overall_avg; ?>%</h3>
                            <small>Based on <?php echo $total_reports; ?> entries</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-primary h-100">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Report Status</h6>
                            <h3 class="text-primary">Active</h3>
                            <small>Semester 1 - 2025</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-white fw-bold">Average Score Trend</div>
                        <div class="card-body">
                            <div class="chart-placeholder">
                                [Chart: Line Graph Showing <?php echo $overall_avg; ?>%]
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header bg-white fw-bold">Grade Distribution</div>
                        <div class="card-body">
                            <div class="chart-placeholder">
                                [Pie Chart: <?php echo count($subject_stats); ?> Subjects Analyzed]
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Subject Performance Summary</h5>
                    <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">Export PDF</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Entries</th>
                                    <th>Avg Score</th>
                                    <th>Passing Rate</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($subject_stats)): ?>
                                    <tr><td colspan="5" class="text-center">No data found</td></tr>
                                <?php else: ?>
                                    <?php foreach($subject_stats as $name => $stat): 
                                        $avg = round($stat['total_score'] / $stat['count'], 1);
                                        $pass_rate = round(($stat['passing'] / $stat['count']) * 100, 1);
                                    ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo htmlspecialchars($name); ?></td>
                                        <td><?php echo $stat['count']; ?></td>
                                        <td><?php echo $avg; ?>%</td>
                                        <td class="<?php echo $pass_rate >= 50 ? 'text-success' : 'text-danger'; ?>">
                                            <?php echo $pass_rate; ?>%
                                        </td>
                                        <td>
                                            <?php if($pass_rate >= 80): ?>
                                                <span class="badge bg-success">Excellent</span>
                                            <?php elseif($pass_rate >= 50): ?>
                                                <span class="badge bg-info">Good</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Critical</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div> 
    </div> 

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            const currentPath = window.location.pathname.split('/').pop();
            
            navLinks.forEach(link => {
                const linkHref = link.getAttribute('href');
                if (linkHref === currentPath) {
                    navLinks.forEach(l => l.classList.remove('active'));
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>