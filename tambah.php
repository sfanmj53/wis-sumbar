<?php
    include 'koneksi.php';

    $destinasi = $_POST['destinasi'];
    $tanggal = $_POST['tanggal'];
    $jumlah = $_POST['jumlah'];

    $query = "INSERT INTO booking (destinasi, tanggal, jumlah)
    VALUES ('$destinasi', '$tanggal', '$jumlah')";

    mysqli_query($koneksi, $query);
?>