<?php
session_start();
include 'koneksi.php';
$currentPage = basename($_SERVER['PHP_SELF']);

// Ambil informasi booking dari data POST
$destinasi = htmlspecialchars(trim($_POST['destinasi'] ?? ''));
$tanggal = htmlspecialchars(trim($_POST['tanggal'] ?? ''));
$jumlah = isset($_POST['jumlah']) ? (int)$_POST['jumlah'] : 0;

// Redirect jika data tidak lengkap
if (empty($destinasi) || empty($tanggal) || $jumlah <= 0) {
    header("Location: booking.php");
    exit();
}

// Ambil harga tiket dari database
$harga_per_tiket = 0;
$stmt_get_price = $koneksi->prepare("SELECT harga_tiket FROM destinasi WHERE nama_destinasi = ?");
if ($stmt_get_price) {
    $stmt_get_price->bind_param("s", $destinasi);
    $stmt_get_price->execute();
    $result_get_price = $stmt_get_price->get_result();
    if ($result_get_price->num_rows > 0) {
        $row_price = $result_get_price->fetch_assoc();
        $harga_per_tiket = $row_price['harga_tiket'];
    }
    $stmt_get_price->close();
}
$total_pembayaran = $jumlah * $harga_per_tiket;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Pembayaran Tiket - Wisata Padang</title>
    <link href="styles.css" rel="stylesheet">
    <style>
        .container { max-width: 600px; margin: 40px auto; padding: 30px; background-color: rgba(255,255,255,0.95); border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
        .section { margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #ECF0F1; }
        .section:last-child { border-bottom: none; }
        h3 { font-family: 'Montserrat', sans-serif; color: #008080; margin-bottom: 15px; }
        .container form { margin-top: 0; padding: 0; box-shadow: none; background: transparent; }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo-left">
                <img src="logo_sumbar.png" alt="Logo Sumatera Barat">
            </div>
            <h1>Pembayaran Tiket</h1>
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
    <div class="container">
        <form action="proses_pembayaran.php" method="post">
            <div class="section">
                <h3>Data Pengunjung</h3>
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" required />
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required />
                <label for="hp">Nomor HP</label>
                <input type="text" id="hp" name="hp" required />
            </div>
            <div class="section">
                <h3>Metode Pembayaran</h3>
                <label for="metode">Pilih Metode:</label>
                <select name="metode" id="metode" required>
                    <option value="" selected disabled>-- Pilih Metode Pembayaran --</option>
                    <option value="transfer">Transfer Bank</option>
                    <option value="qris">QRIS (GoPay/OVO/DANA/LinkAja)</option>
                </select>
                <p style="margin-top: 15px; font-weight: bold; color: #34495E;">NO REKENING: 5438 0101 9254 535 (BRI a.n. HABIB FARHAN)</p>
            </div>
            <div class="section">
                <h3>Detail Pemesanan</h3>
                <p><strong>Tujuan:</strong> <?php echo htmlspecialchars($destinasi); ?></p>
                <p><strong>Tanggal Kunjungan:</strong> <?php echo htmlspecialchars($tanggal); ?></p>
                <p><strong>Jumlah Tiket:</strong> <?php echo $jumlah; ?></p>
                <p><strong>Harga per Tiket:</strong> Rp<?php echo number_format($harga_per_tiket, 0, ',', '.'); ?></p>
                <p><strong>Total Pembayaran: </strong><span style='color: #27AE60; font-weight: bold; font-size: 1.2em;'>Rp<?php echo number_format($total_pembayaran, 0, ',', '.'); ?></span></p>
                <input type="hidden" name="destinasi" value="<?php echo htmlspecialchars($destinasi); ?>">
                <input type="hidden" name="tanggal" value="<?php echo htmlspecialchars($tanggal); ?>">
                <input type="hidden" name="jumlah" value="<?php echo $jumlah; ?>">
                <input type="hidden" name="total" value="<?php echo $total_pembayaran; ?>">
            </div>
            <button type="submit" class="cta-button" style="width: 100%;">Konfirmasi & Lanjutkan</button>
        </form>
    </div>
</body>
</html>