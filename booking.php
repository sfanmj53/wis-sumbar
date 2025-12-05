<?php
session_start();
include 'koneksi.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Booking Tiket Wisata Padang</title>
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo-left">
                <img src="logo_sumbar.png" alt="Logo Sumatera Barat">
            </div>
            <h1>Booking Tiket Wisata Padang</h1>
            <div class="logo-right">
                <img src="wo_in.png" alt="Logo Wo In">
            </div>
        </div>
        <nav>
            <a href="index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Beranda</a>
            <a href="destinasi.php" class="<?php echo ($currentPage == 'destinasi.php') ? 'active' : ''; ?>">Destinasi</a>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true && $_SESSION['role'] === 'admin'): ?>
                <a href="admin_panel.php" class="<?php echo ($currentPage == 'admin_panel.php') ? 'active' : ''; ?>">Manajemen Pengguna</a>
                <a href="admin_destinasi.php" class="<?php echo ($currentPage == 'admin_destinasi.php') ? 'active' : ''; ?>">Manajemen Destinasi</a>
                <a href="admin_bookings.php" class="<?php echo ($currentPage == 'admin_bookings.php') ? 'active' : ''; ?>">Manajemen Booking</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="booking.php" class="<?php echo ($currentPage == 'booking.php') ? 'active' : ''; ?>">Booking</a>
                <a href="upload_bukti.php" class="<?php echo ($currentPage == 'upload_bukti.php') ? 'active' : ''; ?>">Bukti Pembayaran</a>
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="<?php echo ($currentPage == 'login.php') ? 'active' : ''; ?>">Login</a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <div class="content-wrapper" style="max-width: 650px; margin: 40px auto; background-color: transparent; box-shadow: none;">
            <h2>Pilih Destinasi dan Tanggal</h2>
            <form action="pembayaran.php" method="POST">
                <label for="destinasi">Destinasi Wisata:</label>
                <select id="destinasi" name="destinasi" required>
                    <option value="">-- Pilih Destinasi --</option>
                    <?php
                    $sql_destinasi_booking = "SELECT nama_destinasi FROM destinasi ORDER BY nama_destinasi ASC";
                    $result_destinasi_booking = $koneksi->query($sql_destinasi_booking);
                    if ($result_destinasi_booking->num_rows > 0) {
                        while ($row_destinasi_booking = $result_destinasi_booking->fetch_assoc()) {
                            echo '<option value="' . htmlspecialchars($row_destinasi_booking['nama_destinasi']) . '">' . htmlspecialchars($row_destinasi_booking['nama_destinasi']) . '</option>';
                        }
                    }
                    ?>
                </select>
                <label for="tanggal">Tanggal Kunjungan:</label>
                <input type="date" id="tanggal" name="tanggal" required min="<?php echo date('Y-m-d'); ?>">

                <label for="jumlah">Jumlah Tiket:</label>
                <input type="number" id="jumlah" name="jumlah" min="1" required>

                <button class="cta-button" type="submit" style="width: 100%;">Lanjutkan ke Pembayaran</button>
            </form>
        </div>
    </main>
</body>
</html>