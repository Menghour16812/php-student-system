<?php
require_once "../db.php";

// ១. កំណត់តម្លៃលំនាំដើមឱ្យអថេរ ដើម្បីការពារ Warning "Undefined variable"
$view_class = isset($_GET['view_class']) ? $_GET['view_class'] : null;
$groups = [];
$score_data = [];

// ២. GRADE CALCULATION 
function calculateGrade($total) {
    if ($total <= 0) return 'F';
    $percentage = ($total / 400) * 100;
    if ($percentage >= 90) return 'A';
    if ($percentage >= 80) return 'B';
    if ($percentage >= 70) return 'C';
    if ($percentage >= 60) return 'D';
    if ($percentage >= 50) return 'E';
    return 'F';
}

// ៣. SAVE & UPDATE Logic
if (isset($_POST['update_scores'])) {
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $class_name = mysqli_real_escape_string($conn, $_POST['class_name']);
    $math = (int)$_POST['math'];
    $science = (int)$_POST['science'];
    $english = (int)$_POST['english'];
    $khmer = (int)$_POST['khmer'];

    $total = $math + $science + $english + $khmer;
    $grade = calculateGrade($total);

    $check = mysqli_query($conn, "SELECT id FROM data_scores WHERE student_name='$student_name' AND class_name='$class_name'");

    if (mysqli_num_rows($check) > 0) {
        $sql = "UPDATE data_scores SET math=$math, science=$science, english=$english, khmer=$khmer, total=$total, grade='$grade' 
                WHERE student_name='$student_name' AND class_name='$class_name'";
    } else {
        $sql = "INSERT INTO data_scores (student_name, class_name, math, science, english, khmer, total, grade) 
                VALUES ('$student_name', '$class_name', $math, $science, $english, $khmer, $total, '$grade')";
    }
    mysqli_query($conn, $sql);

    header("Location: score.php?view_class=" . urlencode($class_name));
    exit();
}

// ៤. ទាញយកទិន្នន័យថ្នាក់រៀនសម្រាប់បង្ហាញ Overview (Card)
$class_query = mysqli_query($conn, "SELECT classroom, COUNT(*) as student_count FROM data_student GROUP BY classroom");
while ($row = mysqli_fetch_assoc($class_query)) {
    if (!empty($row['classroom'])) {
        $groups[$row['classroom']] = [
            'class' => $row['classroom'],
            'student_count' => $row['student_count']
        ];
    }
}

// ៥. ប្រសិនបើកំពុងមើលថ្នាក់ណាមួយ (Scoring Sheet) ត្រូវទាញយកពិន្ទុពី data_scores
if ($view_class) {
    $fetch_scores = mysqli_query($conn, "SELECT * FROM data_scores WHERE class_name='$view_class'");
    while($s_row = mysqli_fetch_assoc($fetch_scores)) {
        $score_data[$s_row['student_name']] = $s_row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Score Management | Apex Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        :root { --sidebar-width: 280px; --primary-dark: #242c46; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: var(--sidebar-width); background-color: #fff; position: fixed; top: 0; left: 0; height: 100%; padding: 1rem; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05); z-index: 1000; }
        .sidebar .nav-link { color: #495057; padding: 0.75rem 1rem; border-radius: 0.5rem; display: flex; align-items: center; text-decoration: none; margin-bottom: 4px; }
        .sidebar .nav-link.active { background-color: var(--primary-dark) !important; color: #fff !important; }
        .sidebar-header { padding: 1rem 0; border-bottom: 1px solid #eee; margin-bottom: 1.5rem; }
        .admin-navbar { background-color: #fff; padding: 1rem 2rem; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05); position: sticky; top: 0; z-index: 999; }
        .main-content { margin-left: var(--sidebar-width); padding: 2.5rem; }
        .table-container { background: white; border-radius: 12px; border: 1px solid #e0e0e0; overflow: hidden; }
        .score-input { width: 70px; text-align: center; border: 1px solid #ced4da; border-radius: 6px; }
        .grade-badge { display: inline-block; width: 35px; height: 35px; line-height: 35px; text-align: center; border-radius: 8px; font-weight: bold; background: #f8d7da; color: #842029; }
        .grade-A { background: #d1e7dd; color: #0f5132; }
        .grade-B { background: #cfe2ff; color: #084298; }
        .grade-C { background: #fff3cd; color: #664d03; }
    </style>
</head>
<body>
    <nav class="sidebar">
        <div class="sidebar-header d-flex align-items-center">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSA75b7P393wl1JIL45_VZ7MqQyZau1j9wT2Q&s" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;" class="me-2">
            <span class="fs-5 fw-bold">Apex Academy</span>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-grid-fill me-3"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="teacher.php"><i class="bi bi-person-video2 me-3"></i> Manage Teachers</a></li>
            <li class="nav-item"><a class="nav-link" href="student.php"><i class="bi bi-people-fill me-3"></i> Manage Students</a></li>
            <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="bi bi-card-checklist me-3"></i> Attendance</a></li>
            <li class="nav-item"><a class="nav-link active" href="score.php"><i class="bi bi-pencil-square me-3"></i> Scores</a></li>
            <li class="nav-item"><a class="nav-link" href="report.php"><i class="bi bi-bar-chart-line-fill me-3"></i> View Reports</a></li>
            <li class="nav-item"><a class="nav-link" href="setting.php"><i class="bi bi-gear-fill me-3"></i> Settings</a></li>
        </ul>
        <hr class="my-4">
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-left me-3"></i> Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <nav class="admin-navbar d-flex justify-content-between gap-3 align-items-center">
            <div class="search-box input-group w-50">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control border-start-0" placeholder="Search...">
            </div>
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i> Admin
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="setting.php">Settings</a></li>
                </ul>
            </div>
        </nav>

        <?php if ($view_class): ?>
            <div class="mb-4 mt-4">
                <a href="score.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>
                <h3 class="fw-bold">Scoring Sheet: <?= htmlspecialchars($view_class) ?></h3>
            </div>
            <div class="table-container">
                <table class="table align-middle text-center mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start ps-4">Student Name</th>
                            <th>Math</th><th>Science</th><th>English</th><th>Khmer</th>
                            <th class="fw-bold">Total</th><th class="fw-bold">Grade</th><th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $all_st = mysqli_query($conn, "SELECT name FROM data_student WHERE classroom='$view_class' ORDER BY name ASC");
                        while ($s = mysqli_fetch_assoc($all_st)):
                            $name = $s['name'];
                            // ទាញពិន្ទុពី Array ដែលយើងបានទាញទុកមុន
                            $st = $score_data[$name] ?? ['math' => 0, 'science' => 0, 'english' => 0, 'khmer' => 0, 'total' => 0, 'grade' => 'F'];
                        ?>
                            <tr>
                                <form method="POST">
                                    <td class="text-start ps-4 fw-bold"><?= htmlspecialchars($name) ?></td>
                                    <td><input type="number" name="math" class="score-input" value="<?= $st['math'] ?>"></td>
                                    <td><input type="number" name="science" class="score-input" value="<?= $st['science'] ?>"></td>
                                    <td><input type="number" name="english" class="score-input" value="<?= $st['english'] ?>"></td>
                                    <td><input type="number" name="khmer" class="score-input" value="<?= $st['khmer'] ?>"></td>
                                    <td class="fw-bold"><?= $st['total'] ?></td>
                                    <td><span class="grade-badge grade-<?= $st['grade'] ?>"><?= $st['grade'] ?></span></td>
                                    <td>
                                        <input type="hidden" name="student_name" value="<?= htmlspecialchars($name) ?>">
                                        <input type="hidden" name="class_name" value="<?= htmlspecialchars($view_class) ?>">
                                        <button type="submit" name="update_scores" class="btn btn-sm btn-dark px-3">Save</button>
                                    </td>
                                </form>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <h2 class="fw-bold mb-4 mt-5">Class Overview</h2>
            <div class="row">
                <?php if (!empty($groups)): ?>
                    <?php foreach ($groups as $g): ?>
                        <div class="col-md-3 mb-3">
                            <div class="card px-3 py-5 gap-3 shadow-sm border-0" style="cursor:pointer" onclick="location.href='?view_class=<?= urlencode($g['class']) ?>'">
                                <h4 class="fw-bold"><?= htmlspecialchars($g['class']) ?></h4>
                                <p class="text-muted mb-0"><?= $g['student_count'] ?> Students</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">No classes found. Please add students to a class first.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>