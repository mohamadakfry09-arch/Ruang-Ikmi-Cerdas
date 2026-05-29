<?php
session_start();

// Cukup gunakan satu logika ini saja
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: index.php'); // Kembali ke halaman utama
    exit();
}
?>