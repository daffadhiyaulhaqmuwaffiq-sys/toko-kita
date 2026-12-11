<?php
// api_bayar.php — API Pembayaran Simulasi (buatan sendiri, BUKAN pihak ketiga)
//
// Cara pakai: kirim POST request dengan body JSON { order_id, metode }
// API ini akan "memproses" pembayaran secara simulasi, menyimpan hasilnya
// ke database, lalu mengembalikan response JSON — persis seperti cara
// kerja payment gateway sungguhan, hanya saja semuanya terjadi di server kita sendiri.

header('Content-Type: application/json');
require 'config.php';

$input    = json_decode(file_get_contents('php://input'), true);
$order_id = $input['order_id'] ?? null;
$metode   = $input['metode'] ?? null;

if (!$order_id || !$metode) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'order_id dan metode wajib diisi']);
    exit;
}

// Ambil data pesanan
$stmt = $conn->prepare("SELECT * FROM transaksi WHERE order_id = ?");
$stmt->bind_param('s', $order_id);
$stmt->execute();
$transaksi = $stmt->get_result()->fetch_assoc();

if (!$transaksi) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => 'Pesanan tidak ditemukan']);
    exit;
}

if ($transaksi['status'] !== 'menunggu') {
    echo json_encode(['status' => 'error', 'message' => 'Pesanan ini sudah diproses sebelumnya']);
    exit;
}

// ===== SIMULASI PROSES PEMBAYARAN =====
sleep(1); // jeda buatan, meniru waktu tunggu respons bank/e-wallet sungguhan

if ($metode === 'cod') {
    // COD: status tetap "menunggu" sampai barang diterima & dikonfirmasi admin
    $status_baru = 'menunggu';
    $pesan       = 'Pesanan COD berhasil dicatat. Pembayaran dilakukan saat barang diterima.';
    $hasil       = 'success';
} else {
    // Transfer Bank / E-Wallet: simulasi 90% berhasil, 10% gagal
    // (meniru kondisi nyata bahwa transaksi online kadang gagal)
    $berhasil    = (mt_rand(1, 100) <= 90);
    $status_baru = $berhasil ? 'lunas' : 'dibatalkan';
    $hasil       = $berhasil ? 'success' : 'failed';
    $pesan       = $berhasil
        ? 'Pembayaran berhasil diverifikasi.'
        : 'Pembayaran gagal diproses. Silakan coba lagi.';
}

$stmt2 = $conn->prepare("UPDATE transaksi SET status = ?, metode_bayar = ? WHERE order_id = ?");
$stmt2->bind_param('sss', $status_baru, $metode, $order_id);
$stmt2->execute();

echo json_encode([
    'status'     => $hasil,       // success | failed
    'order_id'   => $order_id,
    'new_status' => $status_baru, // lunas | menunggu | dibatalkan
    'message'    => $pesan,
]);
