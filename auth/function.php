<?php
include '../db.php';
session_start();

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $select = "SELECT `email`,`password`,`role` FROM data_role 
               WHERE email = '$email' AND password = '$password'";

    $response = $conn->query($select);

    if ($response && $response->num_rows > 0) {
        $user = $response->fetch_assoc();
        $_SESSION['is_login'] = $user['email'];
        $_SESSION['role']     = $user['role'];

        if ($user['role'] == 0) {
            header('Location: ../staff/index.php');
        } else {
            header('Location: ../admin/index.php');
        }
        exit();
    } 
    else {
        // This sets the message that the login.php will look for
        $_SESSION['error'] = "Invalid email or password. Please try again.";
        header('Location: login.php'); 
        exit();
    }
}
?>