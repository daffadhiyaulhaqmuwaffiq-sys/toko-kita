<?php
// config.php — Koneksi database
// Versi ini TIDAK memakai API pihak ketiga (seperti Midtrans).
// Sistem pembayaran disimulasikan sendiri lewat api_bayar.php.

$host = 'localhost';
$db   = 'toko_ecommerce';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}
