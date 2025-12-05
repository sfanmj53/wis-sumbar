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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_role'])) {
    $user_id_to_change = (int)$_POST['user_id'];
    $new_role = htmlspecialchars(trim($_POST['new_role']));
    if (!in_array($new_role, ['user', 'admin'])) {
        $message = "Peran tidak valid.";
        $message_type = "error";
    } else {
        if ($user_id_to_change == $_SESSION['user_id']) {
            $message = "Anda tidak bisa mengubah peran Anda sendiri.";
            $message_type = "error";
        } else {
            $stmt = $koneksi->prepare("UPDATE users SET role = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("si", $new_role, $user_id_to_change);
                if ($stmt->execute()) {
                    $message = "Peran pengguna berhasil diubah!";
                    $message_type = "success";
                } else {
                    $message = "Gagal mengubah peran: " . $stmt->error;
                    $message_type = "error";
                }
                $stmt->close();
            } else {
                $message = "Error persiapan query: " . $koneksi->error;
                $message_type = "error";
            }
        }
    }
}

$users = [];
$result = $koneksi->query("SELECT id, username, email, role FROM users ORDER BY username ASC");
if ($result) {
    $users = $result->fetch_all(MYSQLI_ASSOC);
} else {
    $message = "Gagal mengambil daftar pengguna: " . $koneksi->error;
    $message_type = "error";
}
$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manajemen Pengguna</title>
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
            <h1>Panel Admin</h1>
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
            <h2>Manajemen Pengguna</h2>
            <?php if (!empty($message)): ?>
                <div class="notif-message <?php echo ($message_type == 'success') ? 'success' : 'error'; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Peran (Role)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="4">Tidak ada pengguna.</td></tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td data-label="ID"><?php echo $user['id']; ?></td>
                                <td data-label="Username"><?php echo htmlspecialchars($user['username']); ?></td>
                                <td data-label="Email"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td data-label="Peran">
                                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                        <span style="font-weight: bold;"><?php echo htmlspecialchars(ucfirst($user['role'])); ?> (Anda)</span>
                                    <?php else: ?>
                                        <form method="POST" style="display:inline-flex; gap: 5px; align-items: center;">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <select name="new_role" class="status-select">
                                                <option value="user" <?php echo ($user['role'] == 'user') ? 'selected' : ''; ?>>User</option>
                                                <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                            </select>
                                            <button type="submit" name="change_role" class="status-update-btn">Ubah</button>
                                        </form>
                                    <?php endif; ?>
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