<?php
require_once "../db.php";

// VARIABLES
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

    if (mysqli_query($conn, $insert_class)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_query($conn, "UPDATE data_student SET class_id = '$new_id' WHERE id = '$student_id'");
        $message = "New class <b>$class_name</b> created successfully!";
    }
}

// EDIT EXISTING CLASS
if (isset($_POST['edit_class'])) {
    $class_id = mysqli_real_escape_string($conn, $_POST['edit_class_id']);
    $class_name = mysqli_real_escape_string($conn, $_POST['edit_classroom_name']);
    $teacher_id = mysqli_real_escape_string($conn, $_POST['edit_teacher_id']);
    $subject = mysqli_real_escape_string($conn, $_POST['edit_subject_name']);

    $update_query = "UPDATE data_classes SET 
                    class_name = '$class_name', 
                    teacher_id = '$teacher_id', 
                    subject = '$subject' 
                    WHERE id = '$class_id'";

    if (mysqli_query($conn, $update_query)) {
        $message = "Class <b>$class_name</b> updated successfully!";
    }
}

// ADD STUDENT TO EXISTING CLASS
if (isset($_POST['quick_add_student'])) {
    $class_id = mysqli_real_escape_string($conn, $_POST['target_class_id']);
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);

    if (mysqli_query($conn, "UPDATE data_student SET class_id = '$class_id' WHERE id = '$student_id'")) {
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
    $message = "Attendance records saved!";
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
    while ($row = mysqli_fetch_assoc($student_res)) {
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
        :root {
            --sidebar-width: 280px;
            --primary-blue: #242c46ff;
            --light-bg: #f4f7f6;
        }

        body {
            background-color: var(--light-bg);
            min-height: 100vh;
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

        .class-card {
            border: none;
            border-radius: 12px;
            transition: 0.3s;
            border-left: 5px solid var(--primary-blue);
            background: #fff;
            position: relative;
            height: 100%;
        }

        .class-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
            padding: 1.25rem;
        }

        .card-subject {
            font-size: 0.75rem;
            color: #6c757d;
            font-weight: bold;
            text-transform: uppercase;
        }

        .btn-add-student {
            position: absolute;
            bottom: 15px;
            right: 15px;
            border-radius: 50px;
            font-size: 0.7rem;
            padding: 4px 12px;
        }

        .alert-floating {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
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
            <h5 class="mb-0">Management Portal</h5>
        </nav>

        <div class="container-fluid px-4">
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
            <?php if ($message != ""): ?>
                <div class="alert alert-<?= $message_type ?> alert-dismissible fade show"><?= $message ?></div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><?php echo $selected_class_id ? "Attendance: $display_name" : "Select Class"; ?></h2>
                <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addClassModal"><i class="bi bi-plus-lg"></i> Add Class</button>
            </div>

            <?php if (!$selected_class_id): ?>
                <div class="row g-4">
                    <?php while ($class = mysqli_fetch_assoc($class_result)): ?>
                        <div class="col-md-4">
                            <div class="card class-card shadow-sm">
                                <a href="attendance.php?class_id=<?= $class['id'] ?>" class="card-link">
                                    <p class="card-subject mb-1"><?= htmlspecialchars($class['subject']) ?></p>
                                    <h4 class="fw-bold text-dark"><?= htmlspecialchars($class['class_name']) ?></h4>
                                    <div class="text-muted small mb-2"><?= htmlspecialchars($class['teacher_display_name']) ?></div>
                                    <span class="badge bg-light text-dark border"><?= $class['student_count'] ?> Students</span>
                                </a>
                                <div class="position-absolute" style="bottom: 15px; right: 15px;">
                                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 me-1"
                                        onclick="openEditClass(<?= $class['id'] ?>, '<?= htmlspecialchars($class['class_name'], ENT_QUOTES) ?>', '<?= $class['teacher_id'] ?>', '<?= htmlspecialchars($class['subject'], ENT_QUOTES) ?>')">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="btn btn-primary btn-sm rounded-pill px-3" onclick="openQuickAdd(<?= $class['id'] ?>, '<?= htmlspecialchars($class['class_name'], ENT_QUOTES) ?>')">
                                        <i class="bi bi-person-plus"></i> Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <form method="POST">
                    <div class="card p-3 shadow-sm">
                        <input type="date" name="attendance_date" class="form-control mb-3 w-25" value="<?= date('Y-m-d') ?>">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Roll</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $s): ?>
                                    <tr>
                                        <td><?= $s['roll_no'] ?></td>
                                        <td><?= $s['name'] ?></td>
                                        <td>
                                            <input type="radio" name="status[<?= $s['id'] ?>]" value="Present" checked> P
                                            <input type="radio" name="status[<?= $s['id'] ?>]" value="Absent" class="ms-2"> A
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <button type="submit" name="save_attendance" class="btn btn-success">Save Attendance</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="modal fade" id="addClassModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Add Class</h5>
                    </div>
                    <div class="modal-body"><input type="text" name="new_classroom_name" class="form-control mb-2" placeholder="Class Name" required><select name="teacher_id" class="form-select mb-2"><?php $teachers = mysqli_query($conn, "SELECT id, name FROM data_teacher");
                                                                                                                                                                                                        while ($t = mysqli_fetch_assoc($teachers)) echo "<option value='{$t['id']}'>{$t['name']}</option>"; ?></select><select name="subject_name" class="form-select">
                            <option>Mathematics</option>
                            <option>Science</option>
                        </select></div>
                    <div class="modal-footer"><button type="submit" name="add_new_class" class="btn btn-primary">Create</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editClassModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Edit Class</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="edit_class_id" id="edit_class_id">
                        <div class="mb-3"><label>Class Name</label><input type="text" name="edit_classroom_name" id="edit_classroom_name" class="form-control" required></div>
                        <div class="mb-3">
                            <label>Teacher</label>
                            <select name="edit_teacher_id" id="edit_teacher_id" class="form-select">
                                <?php
                                $t_edit = mysqli_query($conn, "SELECT id, name FROM data_teacher");
                                while ($row = mysqli_fetch_assoc($t_edit)) echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Subject</label>
                            <select name="edit_subject_name" id="edit_subject_name" class="form-select">
                                <option value="Mathematics">Mathematics</option>
                                <option value="Science">Science</option>
                                <option value="English">English</option>
                                <option value="ICT">ICT</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" name="edit_class" class="btn btn-primary w-100">Update Class</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="quickAddStudentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5>Add Student to <span id="modalClassName"></span></h5>
                    </div>
                    <div class="modal-body"><input type="hidden" name="target_class_id" id="target_class_id"><select name="student_id" class="form-select"><?php $st = mysqli_query($conn, "SELECT id, name FROM data_student");
                                                                                                                                                            while ($row = mysqli_fetch_assoc($st)) echo "<option value='" . $row['id'] . "'>" . $row['name'] . "</option>"; ?></select></div>
                    <div class="modal-footer"><button type="submit" name="quick_add_student" class="btn btn-primary">Add</button></div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openEditClass(id, name, teacherId, subject) {
            document.getElementById('edit_class_id').value = id;
            document.getElementById('edit_classroom_name').value = name;
            document.getElementById('edit_teacher_id').value = teacherId;
            document.getElementById('edit_subject_name').value = subject;
            var myModal = new bootstrap.Modal(document.getElementById('editClassModal'));
            myModal.show();
        }

        function openQuickAdd(classId, className) {
            document.getElementById('target_class_id').value = classId;
            document.getElementById('modalClassName').innerText = className;
            var myModal = new bootstrap.Modal(document.getElementById('quickAddStudentModal'));
            myModal.show();
        }
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname.split('/').pop() || 'index.php';
            const navLinks = document.querySelectorAll('.sidebar .nav-link');

            navLinks.forEach(link => {
                const linkHref = link.getAttribute('href');
                link.classList.remove('active');

                if (linkHref === currentPath) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>

</html>