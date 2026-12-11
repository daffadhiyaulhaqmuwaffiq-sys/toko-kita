<?php
require 'config.php';

$order_id = $_GET['order_id'] ?? '';

$stmt = $conn->prepare("SELECT * FROM transaksi WHERE order_id = ?");
$stmt->bind_param('s', $order_id);
$stmt->execute();
$transaksi = $stmt->get_result()->fetch_assoc();

if (!$transaksi) {
    die('Pesanan tidak ditemukan.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:500px">
  <h3>Pembayaran</h3>
  <p class="mb-1">Order ID: <strong><?= htmlspecialchars($transaksi['order_id']) ?></strong></p>
  <p class="fw-bold">Total: Rp<?= number_format($transaksi['total'], 0, ',', '.') ?></p>

  <div class="mb-3">
    <label class="form-label">Metode Pembayaran</label>
    <select id="metode" class="form-select">
      <option value="transfer">Transfer Bank</option>
      <option value="ewallet">E-Wallet</option>
      <option value="cod">COD (Bayar di Tempat)</option>
    </select>
  </div>

  <button id="btn-bayar" class="btn btn-success w-100">Bayar Sekarang</button>
  <div id="hasil" class="alert mt-3 d-none"></div>
</div>

<script>
document.getElementById('btn-bayar').addEventListener('click', async function () {
  const btn = this;
  btn.disabled = true;
  btn.textContent = 'Memproses pembayaran...';

  try {
    const res = await fetch('api_bayar.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        order_id: '<?= addslashes($transaksi['order_id']) ?>',
        metode: document.getElementById('metode').value,
      }),
    });
    const data = await res.json();

    const hasil = document.getElementById('hasil');
    hasil.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-warning');

    if (data.status === 'success' && data.new_status === 'lunas') {
      hasil.classList.add('alert-success');
    } else if (data.new_status === 'menunggu') {
      hasil.classList.add('alert-warning');
    } else {
      hasil.classList.add('alert-danger');
    }
    hasil.textContent = data.message;

    setTimeout(() => { window.location = 'finish.php'; }, 1800);
  } catch (e) {
    btn.disabled = false;
    btn.textContent = 'Bayar Sekarang';
    alert('Terjadi kesalahan, coba lagi.');
  }
});
</script>
</body>
</html>
