<?php
// admin/get_lokasi_mhs.php
session_start();
include '../config/db_koneksi.php';

// Cek keamanan
if (!isset($_SESSION['user_id'])) {
    die(json_encode([]));
}

$tgl = date('Y-m-d');

// Mengambil data absensi hari ini yang memiliki koordinat GPS
// Filter berdasarkan dosen yang sedang login agar tidak tertukar
$dosen_nama = $_SESSION['username'];

$query = mysqli_query($koneksi, "SELECT nama, lokasi_lat, lokasi_lng, waktu, keterangan FROM absensi WHERE tanggal = '$tgl' AND nama_dosen = '$dosen_nama' AND lokasi_lat IS NOT NULL AND lokasi_lat != ''");

$data = [];
while($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

header('Content-Type: application/json');
echo json_encode($data);