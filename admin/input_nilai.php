<?php
session_start();
include '../config/db_koneksi.php';

if ($_SESSION['role'] !== 'dosen') { header('Location: ../index.php'); exit(); }

if (isset($_POST['simpan_nilai'])) {
    $mhs_id = $_POST['mhs_id'];
    $matkul = $_POST['matkul'];
    $tugas = $_POST['tugas'];
    $uts = $_POST['uts'];
    $uas = $_POST['uas'];
    $dosen = $_SESSION['username'];

    // Hitung Nilai Akhir (Contoh: 30% Tugas, 30% UTS, 40% UAS)
    $akhir = ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);
    
    // Tentukan Grade
    if($akhir >= 85) $grade = 'A';
    elseif($akhir >= 75) $grade = 'B';
    elseif($akhir >= 60) $grade = 'C';
    else $grade = 'D';

    $check = mysqli_query($koneksi, "SELECT id_nilai FROM nilai WHERE mhs_id='$mhs_id' AND matkul='$matkul'");
    if(mysqli_num_rows($check) > 0) {
        $query = "UPDATE nilai SET tugas='$tugas', uts='$uts', uas='$uas', akhir='$akhir', grade='$grade' WHERE mhs_id='$mhs_id' AND matkul='$matkul'";
    } else {
        $query = "INSERT INTO nilai (mhs_id, matkul, tugas, uts, uas, akhir, grade, dosen_penginput) VALUES ('$mhs_id', '$matkul', '$tugas', '$uts', '$uas', '$akhir', '$grade', '$dosen')";
    }
    mysqli_query($koneksi, $query);
    $_SESSION['success'] = "Nilai berhasil diperbarui!";
}
?>