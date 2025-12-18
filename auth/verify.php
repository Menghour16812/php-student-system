<?php
session_start();
require_once "../db.php";

if (!isset($_SESSION['temp_user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['verify_code'])) {
    $input_code = mysqli_real_escape_string($conn, $_POST['otp']);
    $user_id = $_SESSION['temp_user_id'];

    $res = mysqli_query($conn, "SELECT * FROM data_role WHERE id='$user_id'");
    $user = mysqli_fetch_assoc($res);

    $now = date("Y-m-d H:i:s");

    if ($user['verification_code'] == $input_code && $now < $user['code_expiry']) {
        // SUCCESS - Log them in fully
        mysqli_query($conn, "UPDATE data_role SET verification_code=NULL, code_expiry=NULL WHERE id='$user_id'");
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        unset($_SESSION['temp_user_id']);
        
        header("Location: ../admin/index.php"); // Path to your dashboard
        exit();
    } else {
        $error = "Incorrect or expired code!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Code - Apex Academy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { background: #f0f4f8; font-family: 'Poppins', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; padding: 30px; }
        .btn-primary { background: #242c46; border: none; border-radius: 8px; padding: 12px; }
    </style>
</head>
<body>
    <div class="card text-center">
        <h4 class="fw-bold">Security Verification</h4>
        <p class="text-muted small">Enter the 6-digit code sent to your email.</p>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2 small"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="otp" class="form-control form-control-lg text-center mb-3" placeholder="000000" maxlength="6" required autofocus>
            <button type="submit" name="verify_code" class="btn btn-primary w-100">Verify Code</button>
            <a href="login.php" class="d-block mt-3 small text-secondary">Cancel Login</a>
        </form>
    </div>
</body>
</html>