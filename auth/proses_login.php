<?php
session_start();
include '../config/database.php';

// Ambil dan filter input
$username = isset($_POST['username']) ? mysqli_real_escape_string($conn, $_POST['username']) : '';
$password = isset($_POST['password']) ? mysqli_real_escape_string($conn, $_POST['password']) : '';

// Query sesuai struktur tabel akun
$sql = "SELECT * FROM akun WHERE username='$username' AND password='$password'";
$q = mysqli_query($conn, $sql);
$d = mysqli_fetch_assoc($q);

if($d){
    $_SESSION['login'] = true;
    $_SESSION['id'] = $d['id'];
    $_SESSION['role'] = $d['role'];
    if($d['role'] == 'admin'){
        header("Location: ../admin/dashboard_admin.php");
    } elseif($d['role'] == 'penghuni') {
        header("Location: ../user/dashboard_user.php");
    } elseif($d['role'] == 'calon') {
        header("Location: ../index.php");
    } else {
        echo "Role tidak dikenali.";
    }
    exit;
} else {
    echo "<script>alert('Login gagal. Username atau password salah!');window.location.href='login.php';</script>";
}
?>

