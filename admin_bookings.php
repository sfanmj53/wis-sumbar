<?php
session_start();
include 'koneksi.php';
$currentPage = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$message = '';
$message_type = '';

// ... (logika update status dan hapus tetap sama) ...

$bookings = [];
$sql = "SELECT b.id_booking, b.destinasi, b.tanggal, b.jumlah, b.total_pembayaran,
               p.id_pembayaran, p.nama as nama_pemesan, p.email, p.hp, p.metode, p.waktu_pembayaran, p.bukti_pembayaran_path, p.status_bukti
        FROM booking b
        LEFT JOIN pembayaran p ON b.id_booking = p.id_booking
        ORDER BY b.created_at DESC";

$result = $koneksi->query($sql);
if ($result) {
    $bookings = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $message = "Gagal mengambil daftar booking: " . $koneksi->error;
    $message_type = "error";
}
$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manajemen Booking</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo-left">
                <img src="logo_sumbar.png" alt="Logo Sumatera Barat">
            </div>
            <h1>Manajemen Booking</h1>
            <div class="logo-right">
                <img src="wo_in.png" alt="Logo Wo In">
            </div>
        </div>
        <nav>
            <a href="index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Beranda</a>
            <a href="admin_panel.php" class="<?php echo ($currentPage == 'admin_panel.php') ? 'active' : ''; ?>">Manajemen Pengguna</a>
            <a href="admin_destinasi.php" class="<?php echo ($currentPage == 'admin_destinasi.php') ? 'active' : ''; ?>">Manajemen Destinasi</a>
            <a href="admin_bookings.php" class="<?php echo ($currentPage == 'admin_bookings.php') ? 'active' : ''; ?>">Manajemen Booking</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <div class="content-wrapper">
            <h2>Daftar Pemesanan & Pembayaran</h2>
            <?php if (!empty($message)): ?>
                <div class="notif-message <?php echo ($message_type == 'success') ? 'success' : 'error'; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Info Pesanan</th>
                        <th>Info Pemesan</th>
                        <th>Info Pembayaran</th>
                        <th>Bukti & Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr><td colspan="6">Tidak ada pemesanan yang ditemukan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td data-label="ID Booking"><?php echo $booking['id_booking']; ?></td>
                                <td data-label="Info Pesanan">
                                    <strong><?php echo htmlspecialchars($booking['destinasi']); ?></strong><br>
                                    Tgl: <?php echo htmlspecialchars(date('d M Y', strtotime($booking['tanggal']))); ?><br>
                                    Jumlah: <?php echo $booking['jumlah']; ?> tiket
                                </td>
                                <td data-label="Info Pemesan">
                                    <?php echo htmlspecialchars($booking['nama_pemesan'] ?? 'N/A'); ?><br>
                                    <?php echo htmlspecialchars($booking['email'] ?? 'N/A'); ?><br>
                                    <?php echo htmlspecialchars($booking['hp'] ?? 'N/A'); ?>
                                </td>
                                <td data-label="Info Pembayaran">
                                    Rp<?php echo number_format($booking['total_pembayaran'], 0, ',', '.'); ?><br>
                                    Metode: <?php echo htmlspecialchars($booking['metode'] ?? 'N/A'); ?><br>
                                    Waktu: <?php echo $booking['waktu_pembayaran'] ? htmlspecialchars(date('d M Y H:i', strtotime($booking['waktu_pembayaran']))) : 'N/A'; ?>
                                </td>
                                <td data-label="Bukti & Status">
                                    <?php if (!empty($booking['bukti_pembayaran_path'])): ?>
                                        <a href="uploads/bukti_pembayaran/<?php echo htmlspecialchars($booking['bukti_pembayaran_path']); ?>" target="_blank" class="action-button view">Lihat Bukti</a>
                                    <?php else: ?>
                                        <span style="color: #888;">Belum Diunggah</span>
                                    <?php endif; ?>
                                    <form method="POST" style="display:flex; align-items:center; margin-top: 5px;">
                                        <input type="hidden" name="id_pembayaran" value="<?php echo $booking['id_pembayaran']; ?>">
                                        <select name="new_status" class="status-select">
                                            <option value="pending" <?php echo ($booking['status_bukti'] == 'pending' || empty($booking['status_bukti'])) ? 'selected' : ''; ?>>Pending</option>
                                            <option value="uploaded" <?php echo ($booking['status_bukti'] == 'uploaded') ? 'selected' : ''; ?>>Uploaded</option>
                                            <option value="verified" <?php echo ($booking['status_bukti'] == 'verified') ? 'selected' : ''; ?>>Verified</option>
                                            <option value="rejected" <?php echo ($booking['status_bukti'] == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                                        </select>
                                        <button type="submit" name="update_status_bukti" class="status-update-btn">✔</button>
                                    </form>
                                </td>
                                <td data-label="Aksi" class="actions">
                                    <?php if ($booking['status_bukti'] == 'verified' && !empty($booking['nama_pemesan'])): ?>
                                        <a href="tiket.php?nama=<?php echo urlencode($booking['nama_pemesan']); ?>&tujuan=<?php echo urlencode($booking['destinasi']); ?>&jumlah=<?php echo $booking['jumlah']; ?>&total=<?php echo $booking['total_pembayaran']; ?>" class="action-button view" target="_blank" style="background-color: #27AE60;">Unduh Tiket</a>
                                    <?php endif; ?>
                                    <form method="POST" onsubmit="return confirm('PERINGATAN: Yakin ingin menghapus booking ini secara permanen?');">
                                        <input type="hidden" name="id_booking" value="<?php echo $booking['id_booking']; ?>">
                                        <button type="submit" name="hapus_booking" class="action-button delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>