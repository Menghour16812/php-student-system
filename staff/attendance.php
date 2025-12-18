<?php 
require_once "../db.php";

//  VARIABLES
$selected_class_id = $_GET['class_id'] ?? '';
$students = [];
$display_name = "";
$message = ""; 
$message_type = "success"; 

// ADD NEW CLASS
if (isset($_POST['add_new_class'])) {
    $class_name = mysqli_real_escape_string($conn, $_POST['new_classroom_name']);
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']); 
    $subject = mysqli_real_escape_string($conn, $_POST['subject_name']);
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    
    $insert_class = "INSERT INTO data_classes (class_name, teacher_id, subject) VALUES ('$class_name', '$teacher_id', '$subject')";
    
    if(mysqli_query($conn, $insert_class)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_query($conn, "UPDATE data_student SET class_id = '$new_id' WHERE id = '$student_id'");
        $message = "New class <b>$class_name</b> created successfully!";
    }
}

// ADD STUDENT TO EXISTING CLASS
if (isset($_POST['quick_add_student'])) {
    $class_id = mysqli_real_escape_string($conn, $_POST['target_class_id']);
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    
    if(mysqli_query($conn, "UPDATE data_student SET class_id = '$class_id' WHERE id = '$student_id'")) {
        $message = "Student assigned to class successfully!";
    }
}

// SAVE ATTENDANCE
if (isset($_POST['save_attendance'])) {
    $date = $_POST['attendance_date'];
    foreach ($_POST['status'] as $student_id => $status) {
        $remark = mysqli_real_escape_string($conn, $_POST['remarks'][$student_id] ?? '');
        $student_id = mysqli_real_escape_string($conn, $student_id);
        
        $check = mysqli_query($conn, "SELECT id FROM data_attendance WHERE student_id = '$student_id' AND date = '$date'");
        
        if (mysqli_num_rows($check) > 0) {
            $sql = "UPDATE data_attendance SET status='$status', remarks='$remark' WHERE student_id='$student_id' AND date='$date'";
        } else {
            $sql = "INSERT INTO data_attendance (student_id, status, date, remarks) VALUES ('$student_id', '$status', '$date', '$remark')";
        }
        mysqli_query($conn, $sql);
    }
    $message = "Attendance records for <b>$date</b> have been saved!";
}

// FETCH CLASSES
$class_list_query = "SELECT c.*, t.name as teacher_display_name, 
                    (SELECT COUNT(*) FROM data_student WHERE class_id = c.id) as student_count
                    FROM data_classes c 
                    LEFT JOIN data_teacher t ON c.teacher_id = t.id";
$class_result = mysqli_query($conn, $class_list_query);

// FETCH STUDENTS FOR CLASS VIEW
if ($selected_class_id) {
    $safe_id = mysqli_real_escape_string($conn, $selected_class_id);
    $class_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT class_name FROM data_classes WHERE id = '$safe_id'"));
    $display_name = $class_info['class_name'] ?? 'Unknown Class';

    $student_query = "SELECT id, name, roll_no FROM data_student WHERE class_id = '$safe_id' ORDER BY roll_no ASC";
    $student_res = mysqli_query($conn, $student_query);
    while($row = mysqli_fetch_assoc($student_res)) {
        $students[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 280px; --primary-blue: #242c46ff; --light-bg: #f4f7f6; }
        body { background-color: var(--light-bg); min-height: 100vh; }
        .sidebar { width: var(--sidebar-width); background-color: #fff; position: fixed; top: 0; left: 0; height: 100%; padding: 1rem; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05); z-index: 1000; }
        .sidebar .nav-link { color: #495057; padding: 0.75rem 1rem; border-radius: 0.5rem; transition: all 0.3s ease; display: flex; align-items: center; text-decoration: none; margin-bottom: 4px; }
        .sidebar .nav-link.active { background-color: var(--primary-blue) !important; color: #fff !important; }
        .sidebar-header { padding: 1rem 0; border-bottom: 1px solid #eee; margin-bottom: 1.5rem; }
        .main-content { margin-left: var(--sidebar-width); padding: 0; }
        .admin-navbar { background-color: #fff; padding: 1rem 2rem; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05); margin-bottom: 1.5rem; }
        .class-card { border: none; border-radius: 12px; transition: 0.3s; border-left: 5px solid var(--primary-blue); background: #fff; position: relative; height: 100%; }
        .class-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .card-link { text-decoration: none; color: inherit; display: block; padding: 1.25rem; }
        .card-subject { font-size: 0.75rem; color: #6c757d; font-weight: bold; text-transform: uppercase; }
        .btn-add-student { position: absolute; bottom: 15px; right: 15px; border-radius: 50px; font-size: 0.7rem; padding: 4px 12px; }
        .alert-floating { border: none; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    
    <nav class="sidebar">
        <div class="sidebar-header d-flex align-items-center">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSA75b7P393wl1JIL45_VZ7MqQyZau1j9wT2Q&s" alt="Logo" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;" class="me-2">
            <span class="fs-5 fw-bold">Apex Academy</span>
        </div>
        <ul class="nav flex-column" id="sidebarNav">
            <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-grid-fill me-3"></i> Dashboard</a></li>
            <!-- <li class="nav-item"><a class="nav-link" href="teacher.php"><i class="bi bi-person-video2 me-3"></i> Manage Teachers</a></li> -->
            <li class="nav-item"><a class="nav-link" href="student.php"><i class="bi bi-people-fill me-3"></i> Manage Students</a></li>
            <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="bi bi-card-checklist me-3"></i> Attendance</a></li>
            <li class="nav-item"><a class="nav-link" href="score.php"><i class="bi bi-pencil-square me-3"></i> Scores</a></li>
            <li class="nav-item"><a class="nav-link" href="report.php"><i class="bi bi-bar-chart-line-fill me-3"></i> View Reports</a></li>
            <!-- <li class="nav-item"><a class="nav-link" href="setting.php"><i class="bi bi-gear-fill me-3"></i> Settings</a></li> -->
        </ul>
         <hr class="my-4">

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-danger" href="../auth/logout.php">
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
                    <i class="bi bi-person-circle me-2"></i> Staff
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <!-- <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                    <li><a class="dropdown-item" href="setting.php">Settings</a></li> -->
                    <li><a class="dropdown-item" href="../auth/Logout.php">Logout</a></li>
                </ul>
            </div>
        </nav>
        
        <div class="container-fluid px-4">
            
            <?php if ($message != ""): ?>
                <div class="alert alert-<?= $message_type ?> alert-dismissible fade show alert-floating" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><?php echo $selected_class_id ? "Attendance: $display_name" : "Select Class"; ?></h2>
                <div>
                    <?php if($selected_class_id): ?>
                        <a href="attendance.php" class="btn btn-outline-secondary btn-sm me-2">Back</a>
                    <?php endif; ?>
                    <!-- <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addClassModal">
                        <i class="bi bi-plus-lg"></i> Add Class
                    </button> -->
                </div>
            </div>

            <?php if (!$selected_class_id): ?>
            <div class="row g-4">
                <?php while($class = mysqli_fetch_assoc($class_result)): ?>
                <div class="col-md-4">
                    <div class="card class-card shadow-sm">
                        <a href="attendance.php?class_id=<?= $class['id'] ?>" class="card-link">
                            <p class="card-subject mb-1"><?= htmlspecialchars($class['subject']) ?></p>
                            <h4 class="fw-bold text-dark"><?= htmlspecialchars($class['class_name']) ?></h4>
                            <div class="text-muted small mb-2">
                                <i class="bi bi-person-video3 me-2"></i><?= htmlspecialchars($class['teacher_display_name']) ?>
                            </div>
                            <span class="badge bg-light text-dark border"><?= $class['student_count'] ?> Students</span>
                        </a>
                        <!-- <button class="btn btn-outline-primary btn-add-student" 
                                onclick="openQuickAdd(<?= $class['id'] ?>, '<?= htmlspecialchars($class['class_name']) ?>')">
                            <i class="bi bi-person-plus"></i> Add
                        </button> -->
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <form method="POST">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <input type="date" name="attendance_date" class="form-control w-25" value="<?= date('Y-m-d') ?>">
                        <span class="badge bg-primary">Table View</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Roll</th><th>Name</th><th class="text-center">Present</th><th class="text-center">Absent</th><th class="text-center">Leave</th><th>Remarks</th></tr>
                            </thead>
                            <tbody>
                                <?php if(empty($students)): ?>
                                    <tr><td colspan="6" class="text-center py-4 text-muted">No students found.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($students as $s): ?>
                                <tr>
                                    <td><?= $s['roll_no'] ?></td>
                                    <td class="fw-bold"><?= $s['name'] ?></td>
                                    <td class="text-center"><input type="radio" name="status[<?= $s['id'] ?>]" value="Present" checked></td>
                                    <td class="text-center"><input type="radio" name="status[<?= $s['id'] ?>]" value="Absent"></td>
                                    <td class="text-center"><input type="radio" name="status[<?= $s['id'] ?>]" value="Leave"></td>
                                    <td><input type="text" name="remarks[<?= $s['id'] ?>]" class="form-control form-control-sm"></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white text-end py-3">
                        <button type="submit" name="save_attendance" class="btn btn-success px-4">Save Attendance</button>
                    </div>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="addClassModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header"><h5>Add New Class</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">Class Name</label><input type="text" name="new_classroom_name" class="form-control" required></div>
                        <div class="mb-3">
                            <label class="form-label">Teacher</label>
                            <select name="teacher_id" class="form-select" required>
                                <?php 
                                $teachers = mysqli_query($conn, "SELECT id, name FROM data_teacher");
                                while($t = mysqli_fetch_assoc($teachers)) echo "<option value='{$t['id']}'>{$t['name']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <select name="subject_name" class="form-select" required>
                                <option value="Mathematics">Mathematics</option>
                                <option value="Science">Science</option>
                                <option value="English">English</option>
                                <option value="ICT">ICT</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Initial Student</label>
                            <select name="student_id" class="form-select" required>
                                <?php 
                                $all_students = mysqli_query($conn, "SELECT id, name FROM data_student");
                                while($row = mysqli_fetch_assoc($all_students)) echo "<option value='".$row['id']."'>".$row['name']."</option>";
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" name="add_new_class" class="btn btn-primary w-100">Create Class</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="quickAddStudentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Add Student to <span id="modalClassName" class="text-primary"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="target_class_id" id="target_class_id">
                        <div class="mb-3">
                            <label class="form-label">Select Student</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">-- Choose Student --</option>
                                <?php 
                                $all_students_q = mysqli_query($conn, "SELECT id, name FROM data_student ORDER BY name ASC");
                                while($row = mysqli_fetch_assoc($all_students_q)) echo "<option value='".$row['id']."'>".$row['name']."</option>";
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" name="quick_add_student" class="btn btn-primary w-100">Add to Class</button></div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const path = window.location.pathname;
        const page = path.split("/").pop();
        const links = document.querySelectorAll("#sidebarNav .nav-link");
        links.forEach(link => {
            const href = link.getAttribute("href");
            if (page === href || (page === "" && href === "index.php")) {
                link.classList.add("active");
            }
        });
        
        // Auto-hide alert after 5 seconds
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    });

    function openQuickAdd(classId, className) {
        document.getElementById('target_class_id').value = classId;
        document.getElementById('modalClassName').innerText = className;
        var myModal = new bootstrap.Modal(document.getElementById('quickAddStudentModal'));
        myModal.show();
    }
    </script>
</body>
</html>