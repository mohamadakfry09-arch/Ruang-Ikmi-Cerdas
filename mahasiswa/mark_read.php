<?php
session_start();
include '../config/db_koneksi.php';

if (isset($_POST['id_notif'])) {
    $id_notif = (int)$_POST['id_notif'];
    mysqli_query($koneksi, "UPDATE notifikasi SET is_read = 1 WHERE id_notif = $id_notif");
}
header('Location: dashboard_mhs.php');
exit();