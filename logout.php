<?php
// logout.php
session_start();

// 1. Hapus semua data di dalam variabel $_SESSION
$_SESSION = array();

// 2. Hancurkan sesi di sisi server
session_destroy();

// 3. Opsional: Hapus cookie sesi di browser untuk keamanan ekstra
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Arahkan pengguna langsung ke portal login awal (index.php)
header("Location: index.php");
exit();
?>