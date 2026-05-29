<?php
session_start();
include 'config/db_koneksi.php';

// --- LOGIKA REGISTRASI ---
if (isset($_POST['register_mhs'])) {
    $nim      = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jurusan  = mysqli_real_escape_string($koneksi, $_POST['jurusan']);
    $kelas    = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // 1. Cek kecocokan password
    if ($password !== $confirm) {
        $_SESSION['mhs_error'] = "Konfirmasi password tidak cocok!";
        header('Location: mahasiswa/mahasiswa_register.php');
        exit();
    }

    // 2. Cek apakah NIM sudah terdaftar
    $cek_nim = mysqli_query($koneksi, "SELECT nim FROM mahasiswa WHERE nim = '$nim'");
    if (mysqli_num_rows($cek_nim) > 0) {
        $_SESSION['mhs_error'] = "NIM sudah terdaftar! Silahkan login.";
        header('Location: mahasiswa/mahasiswa_register.php');
        exit();
    }

    // 3. Hash Password untuk keamanan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 4. Insert ke Database
    $query = "INSERT INTO mahasiswa (nim, nama, jurusan, kelas, password) 
              VALUES ('$nim', '$nama', '$jurusan', '$kelas', '$hashed_password')";

    if (mysqli_query($koneksi, $query)) {
        $_SESSION['mhs_success'] = "Registrasi Berhasil! Silahkan Login.";
        header('Location: mahasiswa/mahasiswa_login.php');
        exit();
    } else {
        $_SESSION['mhs_error'] = "Gagal mendaftar: " . mysqli_error($koneksi);
        header('Location: mahasiswa/mahasiswa_register.php');
        exit();
    }
}

// --- LOGIKA LOGIN ---
if (isset($_POST['login_mhs'])) {
    $nim           = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $password      = $_POST['password'];
    $captcha_input = $_POST['captcha_input'];

    // 1. Validasi Captcha
    if ($captcha_input !== $_SESSION['captcha_login']) {
        $_SESSION['mhs_error'] = "Kode Verifikasi (Captcha) Salah!";
        header('Location: mahasiswa/mahasiswa_login.php');
        exit();
    }

    // 2. Query Data Mahasiswa
    $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim = '$nim'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        
        // 3. Verifikasi Password (menggunakan password_verify untuk hash)
        if (password_verify($password, $row['password'])) {
            $_SESSION['mhs_id']   = $row['id'];
            $_SESSION['mhs_nama'] = $row['nama'];
            $_SESSION['mhs_nim']  = $row['nim'];

            header('Location: mahasiswa/dashboard_mhs.php');
            exit();
        } else {
            $_SESSION['mhs_error'] = "Password salah!";
        }
    } else {
        $_SESSION['mhs_error'] = "NIM tidak terdaftar!";
    }
    header('Location: mahasiswa/mahasiswa_login.php');
    exit();
}

// --- LOGIKA LOGOUT ---
if (isset($_GET['logout_mhs'])) {
    session_unset();
    session_destroy();
    header('Location: mahasiswa/mahasiswa_login.php');
    exit();
}
?>