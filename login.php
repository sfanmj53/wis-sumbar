<?php
session_start(); // Mulai session di awal file PHP

// Cek apakah pengguna sudah login, jika ya, arahkan ke index.php
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Login Akun</title>
    <link rel="stylesheet" href="styles.css"> <style>
        /* CSS tambahan khusus untuk halaman register/login */
        body {
            /* Pastikan background dari styles.css tidak ditimpa */
            /* body { background: url('rumah.jpg') center center / cover no-repeat fixed; } sudah ada di styles.css */
            display: flex;
            justify-content: center;
            align-items: center;
            /* Hapus min-height dan padding-top dari sini karena sudah diatur di styles.css */
            margin: 0;
            box-sizing: border-box;
            flex-direction: column; /* Untuk menempatkan header di atas, dan container di tengah */
        }
        header {
            /* header { position: fixed; top: 0; width: 100%; ... } sudah ada di styles.css */
            /* Hapus CSS header yang duplikat dari sini */
            padding-bottom: 20px; /* Tambahkan padding bawah jika nav dihapus agar h1 tidak terlalu mepet ke bawah */
        }
        header h1 { /* Tambahkan ini jika belum ada untuk memastikan font dan warna header */
            font-family: 'Montserrat', sans-serif;
            font-size: 2em;
            color: white;
            margin-bottom: 0; /* Hapus margin bawah jika tidak ada nav di bawahnya */
        }
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-sizing: border-box;
            margin: auto; /* Untuk centering horizontal */
            margin-top: 80px; /* Tambahkan margin-top untuk jarak dari header */
            margin-bottom: 40px; /* Beri sedikit jarak bawah */
        }
        .login-container h2 {
            color: #008080;
            margin-bottom: 25px;
            font-size: 2em;
            font-weight: 600;
        }
        .login-container form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .login-container label {
            text-align: left;
            font-weight: bold;
            color: #555;
            margin-bottom: 5px;
        }
        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }
        .login-container input[type="text"]:focus,
        .login-container input[type="password"]:focus {
            border-color: #008080;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 128, 128, 0.3);
        }
        /* Menggunakan cta-button dari styles.css */
        .login-container .cta-button {
            margin-top: 20px;
            width: 100%;
            border-radius: 8px; /* Mengikuti gaya input */
            padding: 15px 25px; /* Sedikit lebih besar dari default */
            font-size: 1.1em; /* Mengikuti ukuran teks lain */
        }
        .login-container p {
            margin-top: 20px;
            font-size: 0.9em;
        }
        .login-container p a {
            color: #008080;
            text-decoration: none;
            font-weight: bold;
        }
        .login-container p a:hover {
            text-decoration: underline;
        }
        /* Kelas pesan sukses/error sudah di styles.css */
    </style>
</head>
<body>
    <header>
                <div class="header-content"> <div class="logo-left">
                <img src="logo_sumbar.png" alt="Logo Sumatera Barat">
            </div>
            <div class="logo-right">
                <img src="wo_in.png" alt="Logo Wo In">
            </div>
        </div>

        <h1>silahkan login terlebih dahulu</h1>
        </header>

    <div class="login-container">
        <h2>Login Akun</h2>
        <?php
        // Handle pesan dari proses_login.php atau register.php
        if (isset($_SESSION['message'])) {
            echo '<p class="' . ($_SESSION['message_type'] == 'success' ? 'success-message' : 'error-message') . '">' . $_SESSION['message'] . '</p>';
            unset($_SESSION['message']); // Hapus pesan setelah ditampilkan
            unset($_SESSION['message_type']);
        }
        ?>
        <form action="proses_login.php" method="POST">
            <label for="username_email">Username atau Email:</label>
            <input type="text" id="username_email" name="username_email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="cta-button">Login</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</body>
</html>