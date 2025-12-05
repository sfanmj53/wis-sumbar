<?php
session_start();
$currentPage = basename($_SERVER['PHP_SELF']);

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
    <title>Daftar Akun Baru</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { display: flex; justify-content: center; align-items: center; margin: 0; flex-direction: column; }
        .register-container { background: rgba(255, 255, 255, 0.95); padding: 40px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); width: 90%; max-width: 400px; text-align: center; margin: auto; margin-top: 40px; margin-bottom: 40px; }
        .register-container h2 { color: #008080; margin-bottom: 25px; font-size: 2em; font-weight: 600; }
        .register-container form { display: flex; flex-direction: column; gap: 15px; background: transparent; box-shadow: none; padding: 0; }
        .register-container label { text-align: left; font-weight: bold; color: #555; margin-bottom: 5px; }
        .register-container input[type="text"],
        .register-container input[type="email"],
        .register-container input[type="password"] { width: 100%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 8px; font-size: 1em; }
        .register-container input[type="text"]:focus,
        .register-container input[type="email"]:focus,
        .register-container input[type="password"]:focus { border-color: #008080; outline: none; box-shadow: 0 0 5px rgba(0, 128, 128, 0.3); }
        .register-container .cta-button { margin-top: 20px; width: 100%; border-radius: 8px; padding: 15px 25px; font-size: 1.1em; }
        .register-container p { margin-top: 20px; font-size: 0.9em; }
        .register-container p a { color: #008080; text-decoration: none; font-weight: bold; }
        .register-container p a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo-left">
                <img src="logo_sumbar.png" alt="Logo Sumatera Barat">
            </div>
            <h1>Daftar Akun</h1>
            <div class="logo-right">
                <img src="wo_in.png" alt="Logo Wo In">
            </div>
        </div>
        <nav>
            <a href="index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Beranda</a>
            <a href="destinasi.php" class="<?php echo ($currentPage == 'destinasi.php') ? 'active' : ''; ?>">Destinasi</a>
            <a href="booking.php" class="<?php echo ($currentPage == 'booking.php') ? 'active' : ''; ?>">Booking</a>
            <a href="upload_bukti.php" class="<?php echo ($currentPage == 'upload_bukti.php') ? 'active' : ''; ?>">Bukti Pembayaran</a>
            <a href="login.php" class="<?php echo ($currentPage == 'login.php') ? 'active' : ''; ?>">Login</a>
        </nav>
    </header>
    <div class="register-container">
        <h2>Daftar Akun Baru</h2>
        <?php
        if (isset($_SESSION['message'])) {
            $message_class = ($_SESSION['message_type'] == 'success') ? 'notif-message success' : 'notif-message error';
            echo '<p class="' . $message_class . '">' . $_SESSION['message'] . '</p>';
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        }
        ?>
        <form action="proses_register.php" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" class="cta-button">Daftar Sekarang</button>
        </form>
        <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</body>
</html>