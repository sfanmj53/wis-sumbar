<?php
session_start(); // Pastikan ini adalah baris pertama
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_email = $koneksi->real_escape_string($_POST['username_email']);
    $password = $_POST['password'];

    // Ambil juga kolom 'role' dari database
    $sql = "SELECT id, username, password, email, role FROM users WHERE username = ? OR email = ?";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ss", $username_email, $username_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role']; // <<< SIMPAN PERAN PENGGUNA DI SESSION >>>

            $_SESSION['message'] = "Login berhasil! Selamat datang, " . htmlspecialchars($user['username']) . "!";
            $_SESSION['message_type'] = "success";
            header("Location: index.php");
            exit();
        } else {
            $_SESSION['message'] = "Password salah!";
            $_SESSION['message_type'] = "error";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['message'] = "Username atau Email tidak terdaftar!";
        $_SESSION['message_type'] = "error";
        header("Location: login.php");
        exit();
    }

    $stmt->close();
    $koneksi->close();

} else {
    header("Location: login.php");
    exit();
}
?>