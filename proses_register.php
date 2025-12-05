<?php
session_start(); // Pastikan ini adalah baris pertama
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION['message'] = "Semua kolom harus diisi!";
        $_SESSION['message_type'] = "error";
        header("Location: register.php");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt_check = $koneksi->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt_check->bind_param("ss", $username, $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $_SESSION['message'] = "Username atau Email sudah terdaftar!";
        $_SESSION['message_type'] = "error";
    } else {
        // Masukkan data ke database dengan peran default 'user'
        $stmt_insert = $koneksi->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)");
        $default_role = 'user'; // Secara eksplisit menetapkan peran 'user'
        $stmt_insert->bind_param("ssss", $username, $hashed_password, $email, $default_role);

        if ($stmt_insert->execute()) {
            $_SESSION['message'] = "Pendaftaran berhasil! Silakan login.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Terjadi kesalahan saat pendaftaran: " . $stmt_insert->error;
            $_SESSION['message_type'] = "error";
        }
        $stmt_insert->close();
    }

    $stmt_check->close();
    $koneksi->close();
    header("Location: register.php");
    exit();

} else {
    header("Location: register.php");
    exit();
}
?>