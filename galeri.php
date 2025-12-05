<?php
session_start();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Galeri Foto - Wisata Padang</title>
    <link href="styles.css" rel="stylesheet"/>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo-left">
                <img src="logo_sumbar.png" alt="Logo Sumatera Barat">
            </div>
            <h1>Galeri Wisata</h1>
            <div class="logo-right">
                <img src="wo_in.png" alt="Logo Wo In">
            </div>
        </div>
        <nav>
            <a href="index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Beranda</a>
            <a href="destinasi.php" class="<?php echo ($currentPage == 'destinasi.php') ? 'active' : ''; ?>">Destinasi</a>
            <a href="galeri.php" class="<?php echo ($currentPage == 'galeri.php') ? 'active' : ''; ?>">Galeri</a>
            <a href="booking.php" class="<?php echo ($currentPage == 'booking.php') ? 'active' : ''; ?>">Booking</a>
        </nav>
    </header>
    <main style="padding: 30px; background-color: rgba(255, 255, 255, 0.9); max-width: 1200px; margin: 20px auto; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
        <div class="galeri">
            <img alt="Pantai Air Manis" src="pantai.jpg"/>
            <img alt="Lembah Harau" src="lembah.jpg"/>
            <img alt="Jam Gadang" src="jam.jpg"/>
            <img alt="Masjid Raya" src="masjid.jpg"/>
            <img alt="Museum Adityawarman" src="museum.png"/>
        </div>
    </main>
</body>
</html>