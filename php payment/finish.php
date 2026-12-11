<?php
require __DIR__ . '/config.php';

$orderId = trim((string)($_GET['order_id'] ?? ''));
$stmt = $conn->prepare(
    'SELECT order_id, nama_pembeli, total, status, status_pembayaran, metode_bayar, created_at
     FROM transaksi WHERE order_id = ?'
);
$stmt->bind_param('s', $orderId);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();

if (!$pesanan) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ringkasan Pesanan - TokoKita</title>
<style>
body{margin:0;background:#f1f5f9;font-family:Arial,sans-serif;color:#0f172a}
.box{max-width:560px;margin:50px auto;background:white;padding:30px;border-radius:14px;box-shadow:0 8px 30px #0f172a12}
h1{color:#16a34a}.row{display:flex;justify-content:space-between;gap:20px;padding:12px 0;border-bottom:1px solid #e2e8f0}
a{display:inline-block;margin-top:22px;padding:12px 18px;background:#2563eb;color:white;text-decoration:none;border-radius:8px}
</style>
</head>
<body>
<main class="box">
<?php if ($pesanan): ?>
    <h1>Terima kasih!</h1>
    <p>Pesanan kamu sudah tersimpan.</p>
    <div class="row"><strong>ID Pesanan</strong><span><?= htmlspecialchars($pesanan['order_id'], ENT_QUOTES, 'UTF-8') ?></span></div>
    <div class="row"><strong>Nama</strong><span><?= htmlspecialchars($pesanan['nama_pembeli'], ENT_QUOTES, 'UTF-8') ?></span></div>
    <div class="row"><strong>Total</strong><span>Rp<?= number_format((float)$pesanan['total'], 0, ',', '.') ?></span></div>
    <div class="row"><strong>Status Pesanan</strong><span><?= htmlspecialchars($pesanan['status'], ENT_QUOTES, 'UTF-8') ?></span></div>
    <div class="row"><strong>Status Pembayaran</strong><span><?= htmlspecialchars($pesanan['status_pembayaran'], ENT_QUOTES, 'UTF-8') ?></span></div>
    <a href="katalog.html">Kembali ke Katalog</a>
<?php else: ?>
    <h1>Pesanan tidak ditemukan</h1>
    <p>Periksa kembali ID pesanan kamu.</p>
    <a href="katalog.html">Kembali ke Katalog</a>
<?php endif; ?>
</main>
</body>
</html>
