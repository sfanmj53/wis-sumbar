<?php
session_start(); // Mulai session

// Hapus semua variabel session
$_SESSION = array();

// Jika ingin menghapus cookie session, hapus juga session ID cookie.
// Catatan: Ini akan menghancurkan session, dan bukan hanya data session!
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Akhiri session
session_destroy();

// Redirect ke halaman login
header("Location: login.php");
exit();
?>