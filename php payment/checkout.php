<?php
// Menerima checkout dari checkout.html, lalu menyimpan pesanan ke MySQL.
header('Content-Type: application/json; charset=utf-8');

function kirimJson(int $kode, array $data): void {
    http_response_code($kode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    kirimJson(405, ['status' => 'error', 'message' => 'Metode request tidak diizinkan.']);
}

require __DIR__ . '/config.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    kirimJson(400, ['status' => 'error', 'message' => 'Data checkout tidak valid.']);
}

$nama    = trim((string)($input['nama'] ?? ''));
$telepon = trim((string)($input['telepon'] ?? ''));
$alamat  = trim((string)($input['alamat'] ?? ''));
$items   = $input['items'] ?? [];

if ($nama === '' || $telepon === '' || $alamat === '') {
    kirimJson(422, ['status' => 'error', 'message' => 'Nama, nomor HP, dan alamat wajib diisi.']);
}
if (mb_strlen($nama) > 120 || mb_strlen($telepon) > 25 || mb_strlen($alamat) > 1000) {
    kirimJson(422, ['status' => 'error', 'message' => 'Ada data checkout yang terlalu panjang.']);
}
if (!is_array($items) || count($items) < 1 || count($items) > 50) {
    kirimJson(422, ['status' => 'error', 'message' => 'Keranjang kosong atau jumlah item tidak valid.']);
}

// Hitung ulang total di server, jangan memakai total kiriman browser.
$total = 0;
$itemValid = [];

foreach ($items as $item) {
    if (!is_array($item)) {
        kirimJson(422, ['status' => 'error', 'message' => 'Format item keranjang tidak valid.']);
    }

    $produkId = trim((string)($item['id'] ?? ''));
    $namaProduk = trim((string)($item['nama'] ?? ''));
    $harga = filter_var($item['harga'] ?? null, FILTER_VALIDATE_INT);
    $qty = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT);

    if ($produkId === '' || $namaProduk === '' || mb_strlen($produkId) > 50 ||
        mb_strlen($namaProduk) > 150 || $harga === false || $harga < 1 ||
        $harga > 100000000000 || $qty === false || $qty < 1 || $qty > 99) {
        kirimJson(422, ['status' => 'error', 'message' => 'Ada item dengan harga atau jumlah yang tidak valid.']);
    }

    $subtotal = $harga * $qty;
    $total += $subtotal;
    if ($total > 1000000000000) {
        kirimJson(422, ['status' => 'error', 'message' => 'Total pesanan terlalu besar.']);
    }

    $itemValid[] = [
        'id' => $produkId,
        'nama' => $namaProduk,
        'harga' => $harga,
        'qty' => $qty
    ];
}

$orderId = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));

try {
    $conn->begin_transaction();

    $status = 'menunggu';
    $statusPembayaran = 'belum_bayar';

    $stmt = $conn->prepare(
        'INSERT INTO transaksi (order_id, nama_pembeli, telepon, alamat, total, status, status_pembayaran)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->bind_param('ssss dss', $orderId, $nama, $telepon, $alamat, $total, $status, $statusPembayaran);
    $stmt->execute();

    $transaksiId = $conn->insert_id;
    $stmtItem = $conn->prepare(
        'INSERT INTO transaksi_item (transaksi_id, produk_id, nama_produk, harga, qty)
         VALUES (?, ?, ?, ?, ?)'
    );

    foreach ($itemValid as $item) {
        $stmtItem->bind_param(
            'issii',
            $transaksiId,
            $item['id'],
            $item['nama'],
            $item['harga'],
            $item['qty']
        );
        $stmtItem->execute();
    }

    $conn->commit();

    kirimJson(201, [
        'status' => 'success',
        'order_id' => $orderId,
        'total' => $total,
        'message' => 'Pesanan berhasil disimpan.'
    ]);
} catch (Throwable $e) {
    $conn->rollback();
    error_log('TokoKita checkout error: ' . $e->getMessage());
    kirimJson(500, ['status' => 'error', 'message' => 'Pesanan gagal disimpan. Periksa struktur database dan coba lagi.']);
}
