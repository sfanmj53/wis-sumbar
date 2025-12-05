<?php
session_start();
// TAMBAHKAN BARIS INI
$currentPage = basename($_SERVER['PHP_SELF']);

// Cek apakah pengguna sudah login, jika tidak, arahkan ke login.php
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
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
    <title>Beranda - Tiket Wisata Padang</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .hero { text-align: center; background: rgba(255, 255, 255, 0.9); padding: 60px 20px; margin: 40px auto; max-width: 900px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); animation: fadeInScale 1s ease-out; }
        .hero h2 { color: #008080; font-size: 3em; margin-bottom: 15px; text-shadow: 2px 2px 4px rgba(0,0,0,0.1); font-family: 'Montserrat', sans-serif; }
        .hero p { font-size: 1.2em; color: #555; margin-bottom: 30px; max-width: 700px; margin-left: auto; margin-right: auto; }
        .hero .cta-button { padding: 18px 40px; font-size: 1.3em; border-radius: 50px; transition: all 0.3s ease; font-family: 'Montserrat', sans-serif; }
        .about-section { background: rgba(255, 255, 255, 0.9); padding: 40px 20px; margin: 40px auto; max-width: 900px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); text-align: center; }
        .about-section h2 { color: #008080; font-size: 2.5em; margin-bottom: 20px; font-family: 'Montserrat', sans-serif; }
        .about-section p { font-size: 1.1em; color: #444; line-height: 1.8; max-width: 800px; margin: 0 auto; }
        .featured-destinations { background: rgba(255, 255, 255, 0.9); padding: 40px 20px; margin: 40px auto; max-width: 1000px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); text-align: center; }
        .featured-destinations h2 { color: #008080; font-size: 2.5em; margin-bottom: 30px; font-family: 'Montserrat', sans-serif; }
        .featured-destinations .galeri { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; justify-content: center; align-items: start; }
        .featured-destinations .galeri .destination-card { background-color: #f0fbfc; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); overflow: hidden; text-align: left; transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer; text-decoration: none; color: inherit; }
        .featured-destinations .galeri .destination-card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.2); }
        .featured-destinations .galeri .destination-card img { width: 100%; height: 200px; object-fit: cover; border-bottom: 1px solid #eee; transition: transform 0.3s ease; }
        .featured-destinations .galeri .destination-card:hover img { transform: scale(1.05); }
        .featured-destinations .galeri .destination-card h3 { color: #006666; font-size: 1.5em; margin: 15px 15px 10px 15px; font-family: 'Montserrat', sans-serif; }
        .featured-destinations .galeri .destination-card p { font-size: 0.95em; color: #666; padding: 0 15px 20px 15px; line-height: 1.6; }
        .featured-destinations .view-more-button { margin-top: 40px; }
        @keyframes fadeInScale { from { opacity: 0; transform: scale(0.95) translateY(20px); } to { opacity: 1; transform: scale(1) translateY(0); } }
        @media (max-width: 768px) {
            .hero h2 { font-size: 2.2em; }
            .hero p { font-size: 1em; }
            .hero .cta-button { padding: 15px 30px; font-size: 1.1em; }
            .about-section h2, .featured-destinations h2 { font-size: 2em; }
            .featured-destinations .galeri { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo-left">
                <img src="logo_sumbar.png" alt="Logo Sumatera Barat">
            </div>
            <h1>
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true && $_SESSION['role'] === 'admin'): ?>
                    Selamat datang, Admin <?php echo htmlspecialchars($_SESSION['username']); ?>!
                <?php else: ?>
                    Booking Tiket Wisata Padang
                <?php endif; ?>
            </h1>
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
        <section class="hero">
            <h2>Selamat Datang di Wisata Padang!</h2>
            <p>Jelajahi keindahan tersembunyi Sumatera Barat. Pesan tiket Anda sekarang dan wujudkan petualangan impian Anda bersama kami!</p>
            <?php if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'): ?>
                <p>Anda telah berhasil login sebagai **<?php echo htmlspecialchars($_SESSION['username']); ?>**.</p>
            <?php endif; ?>
            <a href="booking.php" class="cta-button">Pesan Tiket Sekarang</a>
        </section>
        <section class="about-section">
            <h2>Tentang Kami</h2>
            <p>Wisata Padang adalah platform terpercaya yang memudahkan Anda dalam menemukan dan memesan tiket ke berbagai destinasi wisata menakjubkan di sekitar Padang dan Sumatera Barat. Kami berkomitmen untuk memberikan pengalaman liburan yang tak terlupakan dengan proses pemesanan yang mudah dan cepat.</p>
            <a href="tentang.html" class="cta-button" style="margin-top: 20px; font-size: 1em; border-radius: 8px;">Baca Selengkapnya</a>
        </section>
        <section class="featured-destinations">
            <h2>Destinasi Unggulan</h2>
            <div class="galeri">
                <?php
                include 'koneksi.php';
                $sql_destinasi = "SELECT id_destinasi, nama_destinasi, deskripsi, harga_tiket, gambar_path FROM destinasi ORDER BY nama_destinasi ASC LIMIT 3";
                $result_destinasi = $koneksi->query($sql_destinasi);
                if ($result_destinasi->num_rows > 0) {
                    while ($row_destinasi = $result_destinasi->fetch_assoc()) {
                        $slug = strtolower(str_replace(' ', '-', $row_destinasi['nama_destinasi']));
                        ?>
                        <a href="destinasi.php#<?php echo htmlspecialchars($slug); ?>" class="destination-card">
                            <img src="<?php echo htmlspecialchars($row_destinasi['gambar_path']); ?>" alt="<?php echo htmlspecialchars($row_destinasi['nama_destinasi']); ?>">
                            <h3><?php echo htmlspecialchars($row_destinasi['nama_destinasi']); ?></h3>
                            <p class="harga-card">Rp<?php echo number_format($row_destinasi['harga_tiket'], 0, ',', '.'); ?>/orang</p>
                            <p><?php echo htmlspecialchars(substr($row_destinasi['deskripsi'], 0, 100)) . (strlen($row_destinasi['deskripsi']) > 100 ? '...' : ''); ?></p>
                        </a>
                        <?php
                    }
                } else {
                    echo "<p>Tidak ada destinasi yang ditemukan.</p>";
                }
                $koneksi->close();
                ?>
            </div>
            <a href="destinasi.php" class="cta-button view-more-button">Lihat Semua Destinasi</a>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Wisata Padang. All rights reserved.</p>
    </footer>
</body>
</html>