<?php
// admin/buat_jadwal.php
session_start();
include '../config/db_koneksi.php';

if (isset($_POST['simpan_jadwal'])) {
    $hari = $_POST['hari'];
    $mulai = $_POST['jam_mulai'];
    $selesai = $_POST['jam_selesai'];
    $matkul = $_POST['mata_kuliah'];
    $id_dosen = $_POST['id_dosen'];
    $ruangan = $_POST['ruangan'];
    $kelas = $_POST['kelas'];

    $query = "INSERT INTO jadwal_kuliah (hari, jam_mulai, jam_selesai, mata_kuliah, id_dosen, ruangan, kelas) 
              VALUES ('$hari', '$mulai', '$selesai', '$matkul', '$id_dosen', '$ruangan', '$kelas')";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = "Jadwal Kuliah berhasil dikirim!";
        header("Location: dashboard_admin.php");
    }
}
?>