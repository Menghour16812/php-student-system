<?php 
require_once "../db.php"; 

//  GRADE CALCULATION 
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

// SAVE
if (isset($_POST['update_scores'])) {
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $class_name = mysqli_real_escape_string($conn, $_POST['class_name']);
    
    $math = isset($_POST['math']) ? (int)$_POST['math'] : 0;
    $science = isset($_POST['science']) ? (int)$_POST['science'] : 0;
    $english = isset($_POST['english']) ? (int)$_POST['english'] : 0;
    $khmer = isset($_POST['khmer']) ? (int)$_POST['khmer'] : 0;
    
    $total = $math + $science + $english + $khmer;
    $grade = calculateGrade($total); 

    $description = "Class: $class_name | Math: $math | Science: $science | English: $english | Khmer: $khmer | Total: $total | Grade: $grade";
    $created_at = date('Y-m-d H:i:s');

    $check = mysqli_query($conn, "SELECT id FROM data_reports WHERE title='$student_name' AND description LIKE 'Class: $class_name |%'");
    
    if(mysqli_num_rows($check) > 0) {
        $row = mysqli_fetch_assoc($check);
        $id = $row['id'];
        $sql = "UPDATE data_reports SET description='$description' WHERE id='$id'";
    } else {
        $sql = "INSERT INTO data_reports (title, description, created_at) VALUES ('$student_name', '$description', '$created_at')";
    }
    mysqli_query($conn, $sql);
    
    // click Save
    header("Location: score.php?view_class=" . urlencode($class_name));
    exit();
}

// DATA PARSING 
$result = mysqli_query($conn, "SELECT * FROM data_reports ORDER BY title ASC");

function parseScores($desc) {
    preg_match('/Class:\s*(.*?)\s*\|/', $desc, $class);
    preg_match('/Math:\s*(\d+)/', $desc, $m);
    preg_match('/Science:\s*(\d+)/', $desc, $s);
    preg_match('/English:\s*(\d+)/', $desc, $e);
    preg_match('/Khmer:\s*(\d+)/', $desc, $k);
    preg_match('/Total:\s*(\d+)/', $desc, $t);
    preg_match('/Grade:\s*([A-F])/', $desc, $g);
    
    return [
        'class'   => $class[1] ?? 'N/A',
        'math'    => $m[1] ?? 0,
        'science' => $s[1] ?? 0,
        'english' => $e[1] ?? 0,
        'khmer'   => $k[1] ?? 0,
        'total'   => $t[1] ?? 0,
        'grade'   => $g[1] ?? 'F'
    ];
}

$groups = [];
while($row = mysqli_fetch_assoc($result)) {
    $details = parseScores($row['description']);
    $class_key = $details['class'];
    if (!isset($groups[$class_key])) {
        $groups[$class_key] = ['class' => $class_key, 'students' => []];
    }
    if($row['title'] !== "Initialize") {
        $groups[$class_key]['students'][$row['title']] = $details;
    }
}

$view_class = $_GET['view_class'] ?? null;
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
        .admin-navbar {
            background-color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 999;
        }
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
            <!-- <li class="nav-item"><a class="nav-link" href="teacher.php"><i class="bi bi-person-video2 me-3"></i> Manage Teachers</a></li> -->
            <li class="nav-item"><a class="nav-link" href="student.php"><i class="bi bi-people-fill me-3"></i> Manage Students</a></li>
            <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="bi bi-card-checklist me-3"></i> Attendance</a></li>
            <li class="nav-item"><a class="nav-link active" href="score.php"><i class="bi bi-pencil-square me-3"></i> Scores</a></li>
            <li class="nav-item"><a class="nav-link" href="report.php"><i class="bi bi-bar-chart-line-fill me-3"></i> View Reports</a></li>
            <!-- <li class="nav-item"><a class="nav-link" href="setting.php"><i class="bi bi-gear-fill me-3"></i> Settings</a></li> -->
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
                    <i class="bi bi-person-circle me-2"></i> Staff
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <!-- <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                    <li><a class="dropdown-item" href="setting.php">Settings</a></li> -->
                    <li><a class="dropdown-item" href="../auth/Logout.php">Logout</a></li>
                </ul>
            </div>
        </nav>
        <?php if ($view_class): ?>
            <div class="mb-4 mt-4">
                <a href="score.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>
                <h3 class="fw-bold">Scoring Sheet: <?= htmlspecialchars($view_class) ?></h3>
            </div>
            <div class="table-container ">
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
                        $class_data = $groups[$view_class]['students'] ?? [];
                        $all_st = mysqli_query($conn, "SELECT name FROM data_student ORDER BY name ASC");
                        while($s = mysqli_fetch_assoc($all_st)): 
                            $name = $s['name'];
                            $st = $class_data[$name] ?? ['math'=>0, 'science'=>0, 'english'=>0, 'khmer'=>0, 'total'=>0, 'grade'=>'F'];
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
                <?php foreach($groups as $g): ?>
                    <div class="col-md-3 mb-3 ">
                        <div class="card px-3 py-5 gap-3 shadow-sm border-0 " style="cursor:pointer" onclick="location.href='?view_class=<?=urlencode($g['class'])?>'">
                            <h4 class="fw-bold"><?= htmlspecialchars($g['class']) ?></h4>
                            <p class="text-muted mb-0"><?= count($g['students']) ?> Students</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>