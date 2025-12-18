 <?php 
    session_start();
    unset($_SESSION['is_login']);
    unset($_SESSION['role']);
    header('location: login.php');

?>