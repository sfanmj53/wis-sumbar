<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <title>Pembayaran Berhasil</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php
  session_start(); // Mulai session untuk menyimpan pesan notifikasi
  include 'koneksi.php'; // Menggunakan file koneksi.php yang sudah ada

  // Ambil data dari POST
  // Gunakan htmlspecialchars dan trim untuk membersihkan input
  $nama = htmlspecialchars(trim($_POST['nama']));
  $email = htmlspecialchars(trim($_POST['email']));
  $hp = htmlspecialchars(trim($_POST['hp']));
  $metode = htmlspecialchars(trim($_POST['metode']));
  $destinasi = htmlspecialchars(trim($_POST['destinasi']));
  $tanggal = htmlspecialchars(trim($_POST['tanggal']));
  $jumlah = (int) $_POST['jumlah'];
  $total = (float) $_POST['total'];

  // Validasi sederhana (bisa diperluas)
  if (empty($nama) || empty($email) || empty($hp) || empty($metode) || empty($destinasi) || empty($tanggal) || $jumlah <= 0 || $total <= 0) {
      $_SESSION['message'] = "Data pembayaran tidak lengkap atau tidak valid.";
      $_SESSION['message_type'] = "error";
      header("Location: pembayaran.php"); // Kembali ke halaman pembayaran jika ada masalah
      exit();
  }

// Ambil harga tiket dari database berdasarkan nama destinasi
  $sql_get_price = "SELECT harga_tiket FROM destinasi WHERE nama_destinasi = ?";
  $stmt_get_price = $koneksi->prepare($sql_get_price);
  $stmt_get_price->bind_param("s", $destinasi);
  $stmt_get_price->execute();
  $result_get_price = $stmt_get_price->get_result();

  if ($result_get_price->num_rows == 0) {
      $_SESSION['message'] = "Destinasi tidak valid.";
      $_SESSION['message_type'] = "error";
      header("Location: pembayaran.php");
      exit();
  }

  $row_price = $result_get_price->fetch_assoc();
  $harga_per_tiket_db = $row_price['harga_tiket'];
  $stmt_get_price->close();

  // Hitung ulang total pembayaran berdasarkan harga dari database
  $total_pembayaran_final = $jumlah * $harga_per_tiket_db;

  // Masukkan data booking ke database (dengan Prepared Statements untuk keamanan)
  // Pastikan `destinasi` di sini adalah nama yang sudah diambil dari input POST
  $stmt_booking = $koneksi->prepare("INSERT INTO booking (destinasi, tanggal, jumlah, total_pembayaran) VALUES (?, ?, ?, ?)");
  // Parameter: s = string, i = integer, d = double (float)
  $stmt_booking->bind_param("ssis", $destinasi, $tanggal, $jumlah, $total_pembayaran_final); // Gunakan $total_pembayaran_final
  if ($stmt_booking->execute()) {
      $id_booking = $stmt_booking->insert_id; // Dapatkan ID booking yang baru saja dibuat
      $stmt_booking->close();

      // Masukkan data pembayaran ke database (dengan Prepared Statements untuk keamanan)
      $stmt_pembayaran = $koneksi->prepare("INSERT INTO pembayaran (id_booking, nama, email, hp, metode, total) VALUES (?, ?, ?, ?, ?, ?)");
      // Parameter: i = integer, s = string, s = string, s = string, s = string, d = double (float)
      $stmt_pembayaran->bind_param("issssd", $id_booking, $nama, $email, $hp, $metode, $total);

      if ($stmt_pembayaran->execute()) {
          // Set pesan sukses ke session
          $_SESSION['message'] = "Pembayaran berhasil! Silakan unggah bukti pembayaran Anda untuk mengunduh tiket.";
          $_SESSION['message_type'] = "success";
          // Redirect ke halaman upload_bukti.php
          echo '<script>
            setTimeout(function () {
              window.location.href = "upload_bukti.php?id_booking=' . $id_booking . '"; // Kirim ID booking jika diperlukan di halaman upload bukti
            }, 3000); // Redirect setelah 3 detik
          </script>';
      } else {
          // Set pesan error pembayaran
          $_SESSION['message'] = "Terjadi kesalahan saat menyimpan data pembayaran: " . $stmt_pembayaran->error;
          $_SESSION['message_type'] = "error";
          // Hapus booking yang sudah masuk jika pembayaran gagal
          $koneksi->query("DELETE FROM booking WHERE id_booking = $id_booking");
          echo '<script>
            setTimeout(function () {
              window.location.href = "pembayaran.php";
            }, 3000);
          </script>';
      }
      $stmt_pembayaran->close();
  } else {
      // Set pesan error booking
      $_SESSION['message'] = "Terjadi kesalahan saat menyimpan data booking: " . $stmt_booking->error;
      $_SESSION['message_type'] = "error";
      echo '<script>
        setTimeout(function () {
          window.location.href = "pembayaran.php";
        }, 3000);
      </script>';
  }

  $koneksi->close();
  ?>
  <div class="notif-sukses">
    <strong>✅ Pembayaran Anda berhasil!</strong><br>
    Silakan unggah bukti pembayaran Anda di halaman berikutnya untuk mengunduh tiket. Anda akan diarahkan otomatis...
  </div>
</body>

</html>