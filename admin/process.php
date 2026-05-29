<?php
session_start();
include '../config/db_koneksi.php';

// Pastikan hanya user yang sudah login dan role 'admin' yang bisa mengakses
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = "Anda tidak memiliki akses untuk menambah pengguna.";
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'tambah_pengguna') {
    
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $role = mysqli_real_escape_string($koneksi, $_POST['role']); // Harus 'admin' atau 'dosen'

    // 1. Validasi Input
    if (empty($username) || empty($password) || !in_array($role, ['admin', 'dosen'])) {
        $_SESSION['error'] = "Semua field harus diisi dan role harus valid.";
        header('Location: kelola_pengguna.php');
        exit();
    }

    // 2. Hash Password (Wajib untuk Keamanan!)
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // 3. Cek apakah Username sudah ada
    $check_query = "SELECT username FROM users WHERE username = '$username'";
    $check_result = mysqli_query($koneksi, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "Username sudah terdaftar. Silakan gunakan username lain.";
        header('Location: kelola_pengguna.php');
        exit();
    }

    // 4. Masukkan data ke Database
    $insert_query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password_hashed', '$role')";
    
    if (mysqli_query($koneksi, $insert_query)) {
        $_SESSION['success'] = "Pengguna baru ($username) berhasil ditambahkan sebagai $role!";
        header('Location: kelola_pengguna.php');
        exit();
    } else {
        $_SESSION['error'] = "Gagal menambahkan pengguna: " . mysqli_error($koneksi);
        header('Location: kelola_pengguna.php');
        exit();
    }
} else {
    // Jika akses langsung ke process.php tanpa POST
    header('Location: dashboard.php');
    exit();
}
?>