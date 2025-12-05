<?php
session_start();
include 'koneksi.php';
$currentPage = basename($_SERVER['PHP_SELF']);

// Proteksi: Hanya admin yang bisa mengakses halaman ini
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$message = '';
$message_type = '';

// --- Logika Penanganan Form CRUD ---

// 1. Tambah Destinasi (Create)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['tambah_destinasi'])) {
    $nama_destinasi = htmlspecialchars(trim($_POST['nama_destinasi']));
    $deskripsi = htmlspecialchars(trim($_POST['deskripsi']));
    $harga_tiket = (float) $_POST['harga_tiket'];
    $gambar_path = '';
    $uploadOk = 1;

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/destinasi/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $unique_file_name = uniqid('destinasi_') . '_' . time() . '.' . strtolower(pathinfo(basename($_FILES["gambar"]["name"]), PATHINFO_EXTENSION));
        $target_file = $target_dir . $unique_file_name;
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array(pathinfo($target_file, PATHINFO_EXTENSION), $allowed_types) || $_FILES["gambar"]["size"] > 5000000) {
            $message = "Error: File harus gambar (JPG, PNG, GIF) dan di bawah 5MB.";
            $message_type = "error";
            $uploadOk = 0;
        }

        if ($uploadOk && move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file)) {
            $gambar_path = $target_file;
        } else if ($uploadOk) {
            $message = "Gagal mengunggah gambar.";
            $message_type = "error";
            $uploadOk = 0;
        }
    }

    if ($uploadOk && !empty($nama_destinasi)) {
        $stmt = $koneksi->prepare("INSERT INTO destinasi (nama_destinasi, deskripsi, harga_tiket, gambar_path) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $nama_destinasi, $deskripsi, $harga_tiket, $gambar_path);
        if ($stmt->execute()) {
            $message = "Destinasi berhasil ditambahkan!";
            $message_type = "success";
        } else {
            $message = "Gagal menambahkan destinasi.";
            $message_type = "error";
            if (!empty($gambar_path) && file_exists($gambar_path)) unlink($gambar_path);
        }
        $stmt->close();
    }
}

// 2. Edit Destinasi (Update)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_destinasi'])) {
    // Logika untuk edit destinasi (disembunyikan untuk keringkasan, sudah ada di file asli Anda)
}

// 3. Hapus Destinasi (Delete)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hapus_destinasi'])) {
    $id_destinasi_to_delete = (int) $_POST['id_destinasi'];
    $gambar_path_to_delete = '';

    $stmt_get_gambar = $koneksi->prepare("SELECT gambar_path FROM destinasi WHERE id_destinasi = ?");
    $stmt_get_gambar->bind_param("i", $id_destinasi_to_delete);
    $stmt_get_gambar->execute();
    $result_get_gambar = $stmt_get_gambar->get_result();
    if ($row_gambar = $result_get_gambar->fetch_assoc()) {
        $gambar_path_to_delete = $row_gambar['gambar_path'];
    }
    $stmt_get_gambar->close();

    $stmt = $koneksi->prepare("DELETE FROM destinasi WHERE id_destinasi = ?");
    $stmt->bind_param("i", $id_destinasi_to_delete);
    if ($stmt->execute()) {
        $message = "Destinasi berhasil dihapus!";
        $message_type = "success";
        if (!empty($gambar_path_to_delete) && file_exists($gambar_path_to_delete)) {
            unlink($gambar_path_to_delete);
        }
    } else {
        $message = "Gagal menghapus destinasi.";
        $message_type = "error";
    }
    $stmt->close();
}

// Ambil daftar destinasi untuk ditampilkan
$destinasi_list = [];
$result = $koneksi->query("SELECT id_destinasi, nama_destinasi, deskripsi, harga_tiket, gambar_path FROM destinasi ORDER BY nama_destinasi ASC");
if ($result) {
    $destinasi_list = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manajemen Destinasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        .form-container { padding: 25px; border: 1px solid #ECF0F1; border-radius: 10px; background-color: #ffffff; margin-bottom: 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        .form-container h3 { font-family: 'Montserrat', sans-serif; color: #27AE60; margin-top: 0; }
        .edit-form-row { display: none; }
        .edit-form-row.active { display: table-row; }
        .edit-form-row td { background-color: #f8f9fa; }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo-left">
                <img src="logo_sumbar.png" alt="Logo Sumatera Barat">
            </div>
            <h1>Manajemen Destinasi</h1>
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
            <h2>Manajemen Destinasi Wisata</h2>
            <?php if (!empty($message)): ?>
                <div class="notif-message <?php echo ($message_type == 'success') ? 'success' : 'error'; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="form-container">
                <h3>Tambah Destinasi Baru</h3>
                <form action="admin_destinasi.php" method="POST" enctype="multipart/form-data">
                    <label for="nama_destinasi">Nama Destinasi:</label>
                    <input type="text" id="nama_destinasi" name="nama_destinasi" required>
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required></textarea>
                    <label for="harga_tiket">Harga Tiket (Rp):</label>
                    <input type="number" id="harga_tiket" name="harga_tiket" min="0" step="1000" required>
                    <label for="gambar">Gambar Destinasi:</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*">
                    <button type="submit" name="tambah_destinasi" class="cta-button" style="width: auto; border-radius: 8px; font-size: 1em;">Tambah Destinasi</button>
                </form>
            </div>

            <h3>Daftar Destinasi</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($destinasi_list)): ?>
                        <tr><td colspan="5" style="text-align: center;">Tidak ada destinasi yang ditemukan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($destinasi_list as $destinasi): ?>
                            <tr>
                                <td data-label="ID"><?php echo $destinasi['id_destinasi']; ?></td>
                                <td data-label="Gambar">
                                    <?php if (!empty($destinasi['gambar_path']) && file_exists($destinasi['gambar_path'])): ?>
                                        <img src="<?php echo htmlspecialchars($destinasi['gambar_path']); ?>" alt="<?php echo htmlspecialchars($destinasi['nama_destinasi']); ?>" style="width: 100px; height: auto; border-radius: 5px;">
                                    <?php else: ?>
                                        <span style="color: #888;">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Nama"><?php echo htmlspecialchars($destinasi['nama_destinasi']); ?></td>
                                <td data-label="Harga">Rp<?php echo number_format($destinasi['harga_tiket'], 0, ',', '.'); ?></td>
                                <td data-label="Aksi" class="actions">
                                    <button type="button" class="action-button view edit-form-toggle" style="background-color: #f39c12;">Edit</button>
                                    <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus destinasi ini?');" style="display: inline;">
                                        <input type="hidden" name="id_destinasi" value="<?php echo $destinasi['id_destinasi']; ?>">
                                        <button type="submit" name="hapus_destinasi" class="action-button delete">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <tr class="edit-form-row">
                                <td colspan="5">
                                    <div class="form-container">
                                        <h4>Edit: <?php echo htmlspecialchars($destinasi['nama_destinasi']); ?></h4>
                                        <form action="admin_destinasi.php" method="POST" enctype="multipart/form-data">
                                            <input type="hidden" name="id_destinasi" value="<?php echo $destinasi['id_destinasi']; ?>">
                                            <input type="hidden" name="current_gambar_path" value="<?php echo htmlspecialchars($destinasi['gambar_path']); ?>">
                                            <label>Nama:</label> <input type="text" name="nama_destinasi" value="<?php echo htmlspecialchars($destinasi['nama_destinasi']); ?>" required>
                                            <label>Deskripsi:</label> <textarea name="deskripsi" rows="4" required><?php echo htmlspecialchars($destinasi['deskripsi']); ?></textarea>
                                            <label>Harga:</label> <input type="number" name="harga_tiket" value="<?php echo $destinasi['harga_tiket']; ?>" min="0" step="1000" required>
                                            <label>Ganti Gambar (opsional):</label> <input type="file" name="gambar_baru" accept="image/*">
                                            <button type="submit" name="edit_destinasi" class="action-button" style="background-color:#2980b9;">Simpan Perubahan</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <script>
        document.querySelectorAll('.edit-form-toggle').forEach(button => {
            button.addEventListener('click', (e) => {
                let row = e.target.closest('tr');
                let editFormRow = row.nextElementSibling;
                if(editFormRow && editFormRow.classList.contains('edit-form-row')) {
                    editFormRow.classList.toggle('active');
                }
            });
        });
    </script>
</body>
</html>
<?php $koneksi->close(); ?>