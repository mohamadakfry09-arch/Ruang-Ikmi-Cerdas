<?php
// auth.php
session_start();
include 'config/db_koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        
        // Verifikasi Password
        if (password_verify($password, $row['password'])) {
            // Set Session
            $_SESSION['user_id']  = $row['id_user'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = $row['role'];
            
            // Redirect sesuai Role
            if ($row['role'] === 'admin') {
                header('Location: admin/dashboard_admin.php');
            } else {
                header('Location: admin/dashboard_dosen.php');
            }
            exit();
        } else {
            $_SESSION['error'] = "Password salah!";
        }
    } else {
        $_SESSION['error'] = "Username tidak ditemukan!";
    }
    header('Location: index.php');
    exit();
}

// Logika Logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit();
}
?>