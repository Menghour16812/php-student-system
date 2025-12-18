<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Profile | School Management System</title>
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
    }

    /* Sidebar Styling */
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

        /* Fixed Active State */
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
    }
    
    .admin-navbar {
            background-color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
    }

    .card {
        border-radius: 0.75rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        border: none;
    }
    
    .profile-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 991.98px) {
        .sidebar { width: 100%; height: auto; position: relative; }
        .main-content { margin-left: 0; padding: 1rem; }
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
            <!-- <li class="nav-item">
                <a class="nav-link" href="teacher.php">
                    <i class="bi bi-person-video2 me-3"></i> Manage Teachers
                </a>
            </li> -->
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
        <nav class="admin-navbar d-flex justify-content-between gap-3 align-items-center">
            <div class="search-box input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control border-start-0" placeholder="Search reports...">
            </div>
            
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i> Staff
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                    <li><a class="dropdown-item" href="setting.php">Settings</a></li>
                </ul>
            </div>
        </nav>
        
        <div class="container-fluid px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0"><i class="bi bi-person-badge me-2"></i> Teacher Profile: Mr. David Chen</h2>
                <button class="btn btn-warning text-dark fw-bold"><i class="bi bi-pencil-square me-2"></i> Edit Profile</button>
            </div>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card p-4 text-center mb-4">
                        <div class="d-flex justify-content-center mb-3">
                            <img src="https://via.placeholder.com/120/242c46/ffffff?text=DC" alt="Profile Picture" class="profile-img">
                        </div>
                        <h4 class="mb-0">Mr. David Chen</h4>
                        <p class="text-muted">Head of Mathematics Department</p>
                        <hr>
                        <div class="text-start">
                            <p class="mb-2"><i class="bi bi-envelope-fill text-primary me-2"></i> dchen@school.edu</p>
                            <p class="mb-2"><i class="bi bi-phone-fill text-primary me-2"></i> (555) 123-4567</p>
                            <p class="mb-2"><i class="bi bi-geo-alt-fill text-primary me-2"></i> 123 School Rd, Cityville</p>
                        </div>
                    </div>
                    
                    <div class="card p-3">
                        <h5 class="card-title"><i class="bi bi-graph-up-arrow me-2"></i> Performance</h5>
                        <ul class="list-group list-group-flush mt-2">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                Avg. Student Score: <span class="badge bg-success">88%</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                Attendance Rate: <span class="badge bg-primary">99.5%</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                Years of Service: <span class="badge bg-info text-dark">7 Years</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-8 mb-4">
                    <div class="card mb-4 p-4">
                        <h5 class="card-title mb-3"><i class="bi bi-clipboard-data-fill me-2"></i> Staff Details</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3"><strong>Staff ID:</strong> T001</div>
                            <div class="col-md-6 mb-3"><strong>Main Subject:</strong> Mathematics</div>
                            <div class="col-md-6 mb-3"><strong>Joined Date:</strong> 2018-08-15</div>
                            <div class="col-md-6 mb-3"><strong>Status:</strong> <span class="badge bg-success">Full-Time</span></div>
                            <div class="col-md-12"><strong>Qualifications:</strong> M.Sc. Mathematics, B.Ed.</div>
                        </div>
                    </div>
                    
                    <div class="card p-4">
                        <h5 class="card-title mb-3"><i class="bi bi-list-columns-reverse me-2"></i> Current Assignments</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Class Name</th>
                                        <th>Period</th>
                                        <th>Students</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Grade 10 Math (A)</td>
                                        <td>M, W, F (P2)</td>
                                        <td>32</td>
                                        <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                                    </tr>
                                    <tr>
                                        <td>Grade 11 Calculus</td>
                                        <td>T, Th (P3)</td>
                                        <td>28</td>
                                        <td><button class="btn btn-sm btn-outline-primary">View</button></td>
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
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname.split('/').pop();
            const navLinks = document.querySelectorAll('.sidebar .nav-link');

            navLinks.forEach(link => {
                const linkHref = link.getAttribute('href');
                link.classList.remove('active');
                
                // Highlight Settings if on profile, or highlight based on file name
                if (linkHref === currentPath) {
                    link.classList.add('active');
                } else if (currentPath === 'teacher_profile.html' && linkHref === 'teacher.php') {
                    // Logic: If looking at a teacher profile, keep 'Manage Teachers' blue
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>