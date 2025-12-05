<?php
require('fpdf/fpdf.php'); // Pastikan library FPDF tersedia di folder

// Sanitasi input dari $_GET
$nama = htmlspecialchars($_GET['nama'] ?? 'Tidak Diketahui');
$tujuan = htmlspecialchars($_GET['tujuan'] ?? 'Tidak Diketahui');
$jumlah = (int) ($_GET['jumlah'] ?? 0); // Pastikan ini integer
$total = (float) ($_GET['total'] ?? 0.00); // Pastikan ini float

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'TIKET WISATA PADANG', 0, 1, 'C');
$pdf->SetFont('Arial', '', 12);

$pdf->Ln(10);
$pdf->Cell(0, 10, "Nama Pengunjung: " . $nama, 0, 1);
$pdf->Cell(0, 10, "Tujuan: " . $tujuan, 0, 1);
$pdf->Cell(0, 10, "Jumlah Tiket: " . $jumlah, 0, 1);
$pdf->Cell(0, 10, "Total Bayar: Rp " . number_format($total, 0, ',', '.'), 0, 1);
$pdf->Cell(0, 10, "Status: SUDAH DIBAYAR", 0, 1);

// Pastikan nama file yang diunduh juga disanitasi
$filename = "Tiket_" . preg_replace('/[^a-zA-Z0-9_]/', '', str_replace(' ', '_', $nama)) . ".pdf";
$pdf->Output("D", $filename); // download otomatis
?>