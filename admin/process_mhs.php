<?php
// admin/process_mhs.php
session_start();
include '../config/db_koneksi.php';

// Cek autentikasi dan role (hanya Admin/Dosen yang boleh menambah)
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'dosen'])) {
    $_SESSION['error'] = "Anda tidak memiliki hak akses untuk melakukan operasi ini.";
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'tambah_mahasiswa') {
    
    $nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $password = $_POST['password'];
    $captcha_input = $_POST['captcha'];
    
    // --- Validasi CAPTCHA ---
    if (!isset($_SESSION['captcha_code']) || strtolower($captcha_input) !== strtolower($_SESSION['captcha_code'])) {
        $_SESSION['error'] = "Verifikasi CAPTCHA salah. Silakan coba lagi.";
        header('Location: tambah_mahasiswa.php');
        exit();
    }
    // Hapus kode CAPTCHA setelah digunakan
    unset($_SESSION['captcha_code']); 

    // 1. Validasi Input Dasar
    if (empty($nim) || empty($password)) {
        $_SESSION['error'] = "NIM dan Password wajib diisi.";
        header('Location: tambah_mahasiswa.php');
        exit();
    }
    
    // 2. Hash Password (Wajib untuk Keamanan!)
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // 3. Cek apakah NIM sudah ada
    $check_query = "SELECT nim FROM mahasiswa WHERE nim = '$nim'";
    $check_result = mysqli_query($koneksi, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "NIM $nim sudah terdaftar. Penambahan gagal.";
        header('Location: tambah_mahasiswa.php');
        exit();
    }

    // 4. Masukkan data ke Database (asumsi Anda juga ingin menyimpan Nama Mahasiswa, jika tidak hapus kolom 'nama')
    // Karena form ini sederhana, kita asumsikan 'nama' adalah sama dengan 'nim' untuk sementara, atau Anda harus menambah field nama di form.
    $nama = $nim; // <--- GANTI JIKA ADA FIELD NAMA DI FORM

    $insert_query = "INSERT INTO mahasiswa (nim, nama, password) VALUES ('$nim', '$nama', '$password_hashed')";
    
    if (mysqli_query($koneksi, $insert_query)) {
        $_SESSION['success'] = "Mahasiswa dengan NIM: $nim berhasil ditambahkan!";
        header('Location: tambah_mahasiswa.php');
        exit();
    } else {
        $_SESSION['error'] = "Gagal menambahkan mahasiswa: " . mysqli_error($koneksi);
        header('Location: tambah_mahasiswa.php');
        exit();
    }
} else {
    // Jika akses langsung atau aksi tidak dikenal
    header('Location: dashboard.php');
    exit();
}
?>