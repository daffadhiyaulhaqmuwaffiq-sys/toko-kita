<?php
session_start();
require 'config.php';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: keranjang.php');
    exit;
}
$total = array_sum(array_map(fn($i) => $i['harga'] * $i['qty'], $cart));
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = 'ORD-' . time();
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];

    // 1. Simpan transaksi ke database, status awal "menunggu"
    $stmt = $conn->prepare("INSERT INTO transaksi (order_id, nama_pembeli, alamat, total, status) VALUES (?, ?, ?, ?, 'menunggu')");
    $stmt->bind_param('sssi', $order_id, $nama, $alamat, $total);
    $stmt->execute();
    $transaksi_id = $conn->insert_id;

    // 2. Simpan tiap item transaksi (array of items dari keranjang)
    foreach ($cart as $item) {
        $stmt2 = $conn->prepare("INSERT INTO transaksi_item (transaksi_id, produk_id, nama_produk, harga, qty) VALUES (?, ?, ?, ?, ?)");
        $stmt2->bind_param('iisii', $transaksi_id, $item['id'], $item['nama'], $item['harga'], $item['qty']);
        $stmt2->execute();
    }

    // 3. Kosongkan keranjang, lalu arahkan ke halaman pembayaran (API sendiri)
    $_SESSION['cart'] = [];
    header('Location: bayar.php?order_id=' . urlencode($order_id));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:600px">
  <h3>Checkout</h3>
  <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <p class="fw-bold">Total: Rp<?= number_format($total, 0, ',', '.') ?></p>
  <form method="post">
    <div class="mb-3">
      <label class="form-label">Nama Penerima</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Alamat Pengiriman</label>
      <textarea name="alamat" class="form-control" required></textarea>
    </div>
    <button class="btn btn-success w-100">Lanjut ke Pembayaran</button>
  </form>
</div>
</body>
</html>
