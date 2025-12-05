<?php
session_start();
include 'koneksi.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Destinasi Wisata - Wisata Padang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="styles.css" rel="stylesheet"/>
    <style>
        main { padding: 30px; background-color: rgba(255, 255, 255, 0.9); max-width: 1000px; margin: 20px auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        article { scroll-margin-top: 120px; background-color: #f0fbfc; padding: 20px; margin-bottom: 30px; border-left: 5px solid #00b3b3; border-radius: 5px; }
        article h2 { color: #006666; margin-bottom: 5px; font-size: 2em; font-family: 'Montserrat', sans-serif; }
        .harga { font-family: 'Open Sans', sans-serif; font-size: 1.2em; font-weight: 700; color: #008080; margin-bottom: 15px; display: block; }
        .galeri { margin-bottom: 20px; text-align: center; }
        .galeri img { max-width: 100%; height: auto; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); transition: transform 0.3s ease; }
        .galeri img:hover { transform: scale(1.03); }
        article p { text-align: justify; line-height: 1.7; color: #444; font-size: 1.05em; font-family: 'Open Sans', sans-serif; }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo-left">
                <img src="logo_sumbar.png" alt="Logo Sumatera Barat">
            </div>
            <h1>Destinasi Wisata di Padang</h1>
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
        <?php
        $sql_destinasi = "SELECT id_destinasi, nama_destinasi, deskripsi, harga_tiket, gambar_path FROM destinasi ORDER BY nama_destinasi ASC";
        $result_destinasi = $koneksi->query($sql_destinasi);

        if ($result_destinasi->num_rows > 0) {
            while ($row_destinasi = $result_destinasi->fetch_assoc()) {
                $slug = strtolower(str_replace(' ', '-', $row_destinasi['nama_destinasi']));
                ?>
                <article id="<?php echo htmlspecialchars($slug); ?>">
                    <h2><?php echo htmlspecialchars($row_destinasi['nama_destinasi']); ?></h2>
                    <span class="harga">Harga Tiket: Rp<?php echo number_format($row_destinasi['harga_tiket'], 0, ',', '.'); ?>/orang</span>
                    <div class="galeri">
                        <?php if (!empty($row_destinasi['gambar_path']) && file_exists($row_destinasi['gambar_path'])): ?>
                            <img alt="<?php echo htmlspecialchars($row_destinasi['nama_destinasi']); ?>" src="<?php echo htmlspecialchars($row_destinasi['gambar_path']); ?>"/>
                        <?php else: ?>
                            <p>Gambar tidak tersedia.</p>
                        <?php endif; ?>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($row_destinasi['deskripsi'])); ?></p>
                </article>
                <?php
            }
        } else {
            echo "<p>Tidak ada destinasi yang ditemukan.</p>";
        }
        $koneksi->close();
        ?>
    </main>
    <footer>
        <p>&copy; 2025 Wisata Padang. All rights reserved.</p>
    </footer>
</body>
</html>