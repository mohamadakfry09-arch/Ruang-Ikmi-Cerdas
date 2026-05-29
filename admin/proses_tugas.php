<?php
session_start();
include '../config/db_koneksi.php';

if (isset($_POST['tambah_tugas'])) {
    $matkul = mysqli_real_escape_string($koneksi, $_POST['matkul']);
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $deadline = $_POST['deadline'];

    // 1. Simpan Tugas ke Tabel Tugas
    $query_tugas = "INSERT INTO tugas (matkul, judul, deadline, status) 
                    VALUES ('$matkul', '$judul', '$deadline', 'Belum Kumpul')";
    
    if (mysqli_query($koneksi, $query_tugas)) {
        
        // 2. LOGIKA NOTIFIKASI: Kirim pesan ke semua mahasiswa
        $pesan_notif = "Tugas Baru: $matkul - $judul. Deadline: " . date('d M Y', strtotime($deadline));
        $query_notif = "INSERT INTO notifikasi (pesan) VALUES ('$pesan_notif')";
        mysqli_query($koneksi, $query_notif);

        echo "<script>alert('Tugas berhasil dipublish dan notifikasi terkirim!'); window.location='dashboard_admin.php';</script>";
    }
}
?>