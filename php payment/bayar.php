<?php
require __DIR__ . '/config.php';

$orderId = trim((string)($_GET['order_id'] ?? ''));
if ($orderId === '') {
    http_response_code(400);
    exit('ID pesanan tidak ditemukan.');
}

$stmt = $conn->prepare('SELECT order_id, total, status, status_pembayaran FROM transaksi WHERE order_id = ?');
$stmt->bind_param('s', $orderId);
$stmt->execute();
$transaksi = $stmt->get_result()->fetch_assoc();

if (!$transaksi) {
    http_response_code(404);
    exit('Pesanan tidak ditemukan.');
}

$orderIdJs = json_encode(
    $transaksi['order_id'],
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
);
$sudahDiproses = $transaksi['status_pembayaran'] !== 'belum_bayar';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pembayaran - TokoKita</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#0f172a;font-family:Arial,sans-serif}
.container{max-width:520px;margin:50px auto;padding:28px;background:#fff;border-radius:14px;box-shadow:0 8px 30px #0f172a12}
h1{margin-top:0}.muted{color:#64748b}.total{font-size:24px;color:#2563eb;font-weight:bold}
label{display:block;margin:20px 0 8px;font-weight:600}select,button{width:100%;padding:12px;border-radius:8px;font-size:16px}
select{border:1px solid #cbd5e1;background:white}button{margin-top:18px;border:0;background:#2563eb;color:white;font-weight:bold;cursor:pointer}
button:disabled{opacity:.6;cursor:not-allowed}.notice{padding:12px;border-radius:8px;background:#eff6ff;color:#1e40af;margin-top:14px}
#hasil{margin-top:16px;padding:12px;border-radius:8px;display:none}.success{display:block!important;background:#dcfce7;color:#166534}.error{display:block!important;background:#fee2e2;color:#991b1b}
a{color:#2563eb}
</style>
</head>
<body>
<main class="container">
    <h1>Pembayaran</h1>
    <p class="muted">ID Pesanan: <strong><?= htmlspecialchars($transaksi['order_id'], ENT_QUOTES, 'UTF-8') ?></strong></p>
    <p class="total">Rp<?= number_format((float)$transaksi['total'], 0, ',', '.') ?></p>
    <?php if ($sudahDiproses): ?>
        <div class="notice">Pembayaran sudah diproses. Status: <?= htmlspecialchars($transaksi['status_pembayaran'], ENT_QUOTES, 'UTF-8') ?>.</div>
        <p><a href="finish.php?order_id=<?= urlencode($transaksi['order_id']) ?>">Lihat ringkasan pesanan</a></p>
    <?php else: ?>
        <label for="metode">Pilih metode pembayaran</label>
        <select id="metode">
            <option value="transfer">Transfer bank (simulasi)</option>
            <option value="ewallet">E-Wallet (simulasi)</option>
            <option value="cod">COD (bayar saat barang diterima)</option>
        </select>
        <div class="notice">Mode demo: transfer bank dan e-wallet hanya disimulasikan. Tidak ada pembayaran sungguhan.</div>
        <button id="btn-bayar" type="button">Proses Pembayaran</button>
        <div id="hasil" role="status"></div>
    <?php endif; ?>
</main>
<script>
const orderId = <?= $orderIdJs ?>;
const button = document.getElementById('btn-bayar');
if (button) {
    button.addEventListener('click', async function () {
        const hasil = document.getElementById('hasil');
        button.disabled = true;
        button.textContent = 'Memproses...';
        hasil.className = '';
        hasil.style.display = 'none';

        try {
            const response = await fetch('api_bayar.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    order_id: orderId,
                    metode: document.getElementById('metode').value
                })
            });
            const data = await response.json();
            if (!response.ok || data.status !== 'success') {
                throw new Error(data.message || 'Pembayaran gagal diproses.');
            }
            hasil.textContent = data.message;
            hasil.className = 'success';
            button.textContent = 'Berhasil';
            window.setTimeout(function () {
                window.location.href = 'finish.php?order_id=' + encodeURIComponent(orderId);
            }, 1200);
        } catch (error) {
            hasil.textContent = error.message || 'Terjadi kesalahan. Silakan coba kembali.';
            hasil.className = 'error';
            button.disabled = false;
            button.textContent = 'Coba Lagi';
        }
    });
}
</script>
</body>
</html>
