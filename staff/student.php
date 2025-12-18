<?php
include '../db.php';

// INSERT 
if (isset($_POST['BtnAdd'])) {
    $name = $_POST['names'];
    $gender = $_POST['genders'];
    $age = $_POST['ages'];
    $address = $_POST['addressS'];

    // Check duplicate 
    $check = $conn->query("SELECT * FROM data_student WHERE name='$name'");
    if ($check->num_rows > 0) {
        echo "<script>alert('This student already exists!'); window.history.back();</script>";
        exit;
    }

    $conn->query("INSERT INTO data_student (name, gender, age, address) 
                  VALUES ('$name','$gender','$age','$address')");
}

// UPDATE 
if (isset($_POST['BtnUpdate'])) {
    $id = $_POST['id'];
    $name = $_POST['names'];
    $gender = $_POST['genders'];
    $age = $_POST['ages'];
    $address = $_POST['addressS'];

    $check = $conn->query("SELECT * FROM data_student WHERE name='$name' AND id<>$id");
    if ($check->num_rows > 0) {
        echo "<script>alert('This student already exists!'); window.history.back();</script>";
        exit;
    }

    $conn->query("UPDATE data_student 
                  SET name='$name', gender='$gender', age='$age', address='$address' 
                  WHERE id=$id");
}

//  DELETE 
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM data_student WHERE id=$id");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Students | Apex Academy</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
:root { --sidebar-width: 280px; --primary-blue: #242c46ff; --light-bg: #f4f7f6; }
body { background-color: var(--light-bg); min-height: 100vh; }
.sidebar { width: var(--sidebar-width); background-color: #fff; position: fixed; top: 0; left: 0; height: 100%; padding: 1rem; box-shadow: 2px 0 5px rgba(0,0,0,0.05); z-index: 1000; }
.sidebar .nav-link { color: #495057; padding: 0.75rem 1rem; border-radius: 0.5rem; display: flex; align-items: center; text-decoration: none; margin-bottom: 4px; transition: all 0.3s ease; }
.sidebar .nav-link.active { background-color: var(--primary-blue) !important; color: #fff !important; }
.sidebar .nav-link:hover:not(.active) { background-color: #e9ecef; color: #000; }
.sidebar-header { padding: 1rem 0; border-bottom: 1px solid #eee; margin-bottom: 1.5rem; }
.main-content { margin-left: var(--sidebar-width); padding-bottom: 2rem; }
.admin-navbar { background-color: #fff; padding: 1rem 2rem; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 1.5rem; }
.card { border-radius: 0.75rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
@media (max-width: 991.98px) { .sidebar { width: 100%; height: auto; position: relative; } .main-content { margin-left: 0; } }
</style>
</head>
<body>

<!-- SIDEBAR -->
<nav class="sidebar">
    <div class="sidebar-header d-flex align-items-center">
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSA75b7P393wl1JIL45_VZ7MqQyZau1j9wT2Q&s"
             alt="Logo" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;" class="me-2">
        <span class="fs-5 fw-bold">Apex Academy</span>
    </div>
    <ul class="nav flex-column" id="sidebarNav">
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-grid-fill me-3"></i> Dashboard</a></li>
        <!-- <li class="nav-item"><a class="nav-link" href="teacher.php"><i class="bi bi-person-video2 me-3"></i> Manage Teachers</a></li> -->
        <li class="nav-item"><a class="nav-link active" href="student.php"><i class="bi bi-people-fill me-3"></i> Manage Students</a></li>
        <li class="nav-item"><a class="nav-link" href="attendance.php"><i class="bi bi-card-checklist me-3"></i> Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="score.php"><i class="bi bi-pencil-square me-3"></i> Scores</a></li>
        <li class="nav-item"><a class="nav-link" href="report.php"><i class="bi bi-bar-chart-line-fill me-3"></i> View Reports</a></li>
        <!-- <li class="nav-item"><a class="nav-link" href="setting.php"><i class="bi bi-gear-fill me-3"></i> Settings</a></li> -->
    </ul>
    <hr class="my-4">
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link text-danger" href="../auth/login.php"><i class="bi bi-box-arrow-left me-3"></i> Logout</a></li>
    </ul>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content">
    <nav class="admin-navbar d-flex justify-content-between align-items-center">
        <div class="search-box input-group" style="max-width: 400px;">
            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
            <input type="text" class="form-control border-start-0" placeholder="Search students by name or roll...">
        </div>
        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-2"></i> Staff
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <!-- <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                <li><hr class="dropdown-divider"></li> -->
                <li><a class="dropdown-item" href="../auth/Logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0 fw-bold"><i class="bi bi-people-fill me-2"></i> Student Records</h2>
            <!-- <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="bi bi-person-plus-fill me-2"></i> Enroll New Student
            </button> -->
        </div>

        <div class="card border-0">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Roll No</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Age</th>
                                <th>Address</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = $conn->query("SELECT * FROM data_student");
                            while($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?= $row['id'] ?></td>
                                <td class="fw-bold"><?= $row['name'] ?></td>
                                <td><?= $row['gender'] ?></td>
                                <td><?= $row['age'] ?></td>
                                <td><?= $row['address'] ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#edit<?= $row['id'] ?>"><i class="bi bi-pencil"></i></button>
                                    <a href="?delete=<?= $row['id'] ?>"
                                       onclick="return confirm('Unenroll this student?')"
                                       class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>

                            <!-- EDIT MODAL -->
                            <div class="modal fade" id="edit<?= $row['id'] ?>">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content border-0 shadow">
                                        <form method="POST">
                                            <div class="modal-header bg-info text-white">
                                                <h5>Edit Student</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <input type="text" class="form-control" name="names" value="<?= $row['name'] ?>" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <select class="form-select" name="genders" required>
                                                            <option value="Male" <?= $row['gender']=='Male'?'selected':'' ?>>Male</option>
                                                            <option value="Female" <?= $row['gender']=='Female'?'selected':'' ?>>Female</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="number" class="form-control" name="ages" value="<?= $row['age'] ?>" required>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <input type="text" class="form-control" name="addressS" value="<?= $row['address'] ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light">
                                                <button type="submit" class="btn btn-info" name="BtnUpdate">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ADD MODAL  -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-person-plus-fill me-2"></i> New Student Enrollment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="names" placeholder="Name" required>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" name="genders" required>
                                <option value="">Other</option>
                                <option>Male</option>
                                <option>Female</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="number" class="form-control" name="ages" placeholder="Age" required>
                        </div>
                        <div class="col-md-12">
                            <input type="text" class="form-control" name="addressS" placeholder="Address" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" name="BtnAdd">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
