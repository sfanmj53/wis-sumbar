<?php
session_start();
include 'koneksi.php';
$currentPage = basename($_SERVER['PHP_SELF']);

$id_booking_dari_url = $_GET['id_booking'] ?? '';
$prefilled_destinasi = '';

if (!empty($id_booking_dari_url)) {
    $stmt_destinasi = $koneksi->prepare("SELECT destinasi FROM booking WHERE id_booking = ?");
    if ($stmt_destinasi) {
        $stmt_destinasi->bind_param("i", $id_booking_dari_url);
        $stmt_destinasi->execute();
        $result_destinasi = $stmt_destinasi->get_result();
        if ($result_destinasi->num_rows > 0) {
            $row = $result_destinasi->fetch_assoc();
            $prefilled_destinasi = $row['destinasi'];
        }
        $stmt_destinasi->close();
    }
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
    <title>Upload Bukti Pembayaran</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .upload-container { background: rgba(255, 255, 255, 0.95); padding: 40px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); width: 90%; max-width: 500px; text-align: center; margin: 40px auto; }
        .upload-container h2 { color: #008080; margin-bottom: 25px; font-size: 2em; font-weight: 600; font-family: 'Montserrat', sans-serif; }
        .upload-container form { display: flex; flex-direction: column; gap: 15px; padding:0; box-shadow: none; background: transparent; }
        .upload-container label { text-align: left; font-weight: bold; color: #555; margin-bottom: 5px; }
        .upload-container input[type="text"],
        .upload-container input[type="email"],
        .upload-container input[type="number"],
        .upload-container select,
        .upload-container input[type="file"] { width: 100%; padding: 12px 15px; border: 1px solid #ccc; border-radius: 8px; font-size: 1em; }
        .upload-container input:focus, .upload-container select:focus { border-color: #008080; outline: none; box-shadow: 0 0 5px rgba(0, 128, 128, 0.3); }
        .upload-container input[type="file"] { border: 1px dashed #008080; padding: 15px; background-color: #f9f9f9; cursor: pointer; }
        .upload-container .cta-button { margin-top: 20px; width: 100%; border-radius: 8px; }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo-left">
                <img src="logo_sumbar.png" alt="Logo Sumatera Barat">
            </div>
            <h1>Upload Bukti Pembayaran</h1>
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
    <div class="upload-container">
        <h2>Upload Bukti Pembayaran</h2>
        <?php
        if (isset($_SESSION['message'])) {
            $message_class = ($_SESSION['message_type'] == 'success') ? 'notif-message success' : 'notif-message error';
            echo '<div class="' . $message_class . '">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        }
        ?>
        <form action="proses_upload.php" method="post" enctype="multipart/form-data">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="tujuan">Tujuan Destinasi:</label>
            <select id="tujuan" name="tujuan" required>
                <option value="" disabled <?php echo empty($prefilled_destinasi) ? 'selected' : ''; ?>>-- Pilih Destinasi --</option>
                <?php
                $sql_destinasi_upload = "SELECT nama_destinasi FROM destinasi ORDER BY nama_destinasi ASC";
                $result_destinasi_upload = $koneksi->query($sql_destinasi_upload);
                if ($result_destinasi_upload->num_rows > 0) {
                    while ($row_destinasi_upload = $result_destinasi_upload->fetch_assoc()) {
                        $selected = ($row_destinasi_upload['nama_destinasi'] == $prefilled_destinasi) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($row_destinasi_upload['nama_destinasi']) . '" ' . $selected . '>' . htmlspecialchars($row_destinasi_upload['nama_destinasi']) . '</option>';
                    }
                }
                ?>
            </select>
            <label for="jumlah">Jumlah Tiket:</label>
            <input type="number" id="jumlah" name="jumlah" min="1" required>

            <input type="hidden" name="id_booking" value="<?php echo htmlspecialchars($id_booking_dari_url); ?>">

            <label for="bukti">Upload Bukti Pembayaran:</label>
            <input type="file" id="bukti" name="bukti" accept="image/*,application/pdf" required>

            <button type="submit" class="cta-button">Kirim Bukti & Konfirmasi</button>
        </form>
    </div>
</body>
</html>