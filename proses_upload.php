<?php
session_start(); // Pastikan ini adalah baris pertama
include 'koneksi.php'; // Pastikan koneksi.php ada dan berfungsi

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars(trim($_POST['nama']));
    $email_user = htmlspecialchars(trim($_POST['email']));
    $tujuan = htmlspecialchars(trim($_POST['tujuan']));
    $jumlah = (int) $_POST['jumlah'];
    $id_booking = htmlspecialchars(trim($_POST['id_booking']));

    if (empty($nama) || empty($email_user) || empty($tujuan) || empty($jumlah) || empty($id_booking) || !isset($_FILES['bukti']) || $_FILES['bukti']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['message'] = "Terjadi kesalahan: Data tidak lengkap atau file gagal diunggah. Mohon lengkapi semua kolom.";
        $_SESSION['message_type'] = "error";
        header("Location: upload_bukti.php?id_booking=" . $id_booking);
        exit();
    }

    $target_dir = "uploads/bukti_pembayaran/";
    $original_file_name = basename($_FILES["bukti"]["name"]);
    $file_extension = strtolower(pathinfo($original_file_name, PATHINFO_EXTENSION));
    $unique_file_name = uniqid('bukti_') . '_' . time() . '.' . $file_extension;
    $target_file = $target_dir . $unique_file_name;

    $uploadOk = 1;

    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
    if (!in_array($file_extension, $allowed_types)) {
        $_SESSION['message'] = "Format file tidak diizinkan. Hanya JPG, JPEG, PNG, GIF, dan PDF yang diizinkan.";
        $_SESSION['message_type'] = "error";
        $uploadOk = 0;
    }

    if ($_FILES["bukti"]["size"] > 5000000) { // 5 MB
        $_SESSION['message'] = "Ukuran file terlalu besar. Maksimal 5MB.";
        $_SESSION['message_type'] = "error";
        $uploadOk = 0;
    }

    if ($uploadOk == 0) {
        header("Location: upload_bukti.php?id_booking=" . $id_booking);
        exit();
    } else {
        if (move_uploaded_file($_FILES["bukti"]["tmp_name"], $target_file)) {
            // File berhasil diunggah

            $stmt_update = $koneksi->prepare("UPDATE pembayaran SET bukti_pembayaran_path = ?, status_bukti = 'uploaded' WHERE id_booking = ?");
            if ($stmt_update) {
                $stmt_update->bind_param("si", $unique_file_name, $id_booking);

                if ($stmt_update->execute()) {
                    $_SESSION['message'] = "Bukti pembayaran berhasil diunggah! Tiket Anda telah dikirimkan ke email <b>" . $email_user . "</b>. Silakan cek email Anda. Anda akan secara otomatis diarahkan ke Beranda...";
                    $_SESSION['message_type'] = "success";
                } else {
                    $_SESSION['message'] = "Terjadi kesalahan saat menyimpan data bukti pembayaran ke database: " . $stmt_update->error;
                    $_SESSION['message_type'] = "error";
                    unlink($target_file);
                }
                $stmt_update->close();
            } else {
                 $_SESSION['message'] = "Terjadi kesalahan sistem (DB Prep): " . $koneksi->error;
                 $_SESSION['message_type'] = "error";
                 unlink($target_file);
            }

        } else {
            $_SESSION['message'] = "Maaf, terjadi kesalahan saat mengunggah file Anda. Mohon coba lagi. Pastikan folder 'uploads/bukti_pembayaran/' memiliki izin tulis.";
            $_SESSION['message_type'] = "error";
        }
    }

    $koneksi->close();

    // Tampilkan notifikasi di halaman proses_upload.php sebelum redirect
    $message_class = ($_SESSION['message_type'] == 'success') ? 'notif-sukses' : 'notif-error';
    echo '
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="refresh" content="3;url=index.php">
        <title>Proses Bukti Pembayaran</title>
        <link rel="stylesheet" href="styles.css">
        <style>
            body { display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background: url(\'rumah.jpg\') center center / cover no-repeat fixed; font-family: \'Open Sans\', sans-serif; }
            .notif-sukses, .notif-error {
                max-width: 500px;
                margin: 0 auto;
                padding: 30px;
                text-align: center;
                border-radius: 15px;
                font-size: 1.3em;
                font-weight: bold;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
                background-color: rgba(255, 255, 255, 0.95);
                animation: fadeInScale 1s ease-out;
            }
            .notif-sukses { border: 1px solid #c3e6cb; color: #155724; }
            .notif-error { border: 1px solid #f5c6cb; color: #721c24; }
            @keyframes fadeInScale {
                from { opacity: 0; transform: scale(0.95) translateY(20px); }
                to { opacity: 1; transform: scale(1) translateY(0); }
            }
        </style>
    </head>
    <body>';
    echo '<div class="' . $message_class . '">' . $_SESSION['message'] . '</div>';
    echo '</body></html>';
    exit();

} else {
    header("Location: upload_bukti.php");
    exit();
}
?>