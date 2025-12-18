<!-- <?php
// // Include your database connection
// require_once('../db.php'); 

// // 1. Get the ID from the URL
// $teacher_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : null;

// if (!$teacher_id) {
//     header("Location: teacher.php"); // Redirect if no ID provided
//     exit();
// }

// // 2. Fetch Teacher Data
// $query = "SELECT * FROM teachers WHERE id = '$teacher_id' LIMIT 1";
// $result = mysqli_query($conn, $query);
// $teacher = mysqli_fetch_assoc($result);

// if (!$teacher) {
//     die("Teacher not found.");
// }

// // 3. Fetch Assigned Classes (Dynamic Table)
// $class_query = "SELECT * FROM classes WHERE teacher_id = '$teacher_id'";
// $classes_result = mysqli_query($conn, $class_query);
?> -->