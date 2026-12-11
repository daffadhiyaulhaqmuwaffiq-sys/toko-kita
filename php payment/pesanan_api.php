<?php
// API daftar pesanan dan perubahan status untuk halaman admin.
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/config.php';

function kirimJson(int $kode, array $data): void {
    http_response_code($kode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$action = (string)($_GET['action'] ?? '');
if ($action === 'stats') {
    $result = $conn->query(
        "SELECT COUNT(*) AS total,
                SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) AS menunggu
         FROM transaksi"
    );
    $stats = $result->fetch_assoc();
    kirimJson(200, [
        'status' => 'success',
        'total' => (int)($stats['total'] ?? 0),
        'menunggu' => (int)($stats['menunggu'] ?? 0)
    ]);
}

if ($action === 'list' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query(
        'SELECT id, order_id, nama_pembeli, telepon, alamat, total, status,
                status_pembayaran, metode_bayar, created_at
         FROM transaksi ORDER BY id DESC'
    );

    $orders = [];
    $stmtItems = $conn->prepare(
        'SELECT produk_id, nama_produk, harga, qty
         FROM transaksi_item WHERE transaksi_id = ? ORDER BY id ASC'
    );

    while ($row = $result->fetch_assoc()) {
        $transaksiId = (int)$row['id'];
        $stmtItems->bind_param('i', $transaksiId);
        $stmtItems->execute();
        $itemsResult = $stmtItems->get_result();
        $items = [];

        while ($item = $itemsResult->fetch_assoc()) {
            $items[] = [
                'id' => $item['produk_id'],
                'nama' => $item['nama_produk'],
                'harga' => (int)$item['harga'],
                'qty' => (int)$item['qty']
            ];
        }

        $orders[] = [
            'idPesanan' => $row['order_id'],
            'namaPenerima' => $row['nama_pembeli'],
            'telepon' => $row['telepon'],
            'alamat' => $row['alamat'],
            'total' => (float)$row['total'],
            'status' => $row['status'],
            'statusPembayaran' => $row['status_pembayaran'],
            'metodeBayar' => $row['metode_bayar'],
            'tanggal' => $row['created_at'],
            'items' => $items
        ];
    }

    kirimJson(200, ['status' => 'success', 'orders' => $orders]);
}

if ($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $orderId = trim((string)($input['order_id'] ?? ''));
    $status = trim((string)($input['status'] ?? ''));
    $allowed = ['menunggu', 'dikonfirmasi', 'diproses', 'selesai', 'dibatalkan'];

    if ($orderId === '' || !in_array($status, $allowed, true)) {
        kirimJson(422, ['status' => 'error', 'message' => 'ID pesanan atau status tidak valid.']);
    }

    $stmt = $conn->prepare('UPDATE transaksi SET status = ? WHERE order_id = ?');
    $stmt->bind_param('ss', $status, $orderId);
    $stmt->execute();

    if ($stmt->affected_rows < 1) {
        $check = $conn->prepare('SELECT id FROM transaksi WHERE order_id = ?');
        $check->bind_param('s', $orderId);
        $check->execute();
        if (!$check->get_result()->fetch_assoc()) {
            kirimJson(404, ['status' => 'error', 'message' => 'Pesanan tidak ditemukan.']);
        }
    }

    kirimJson(200, ['status' => 'success', 'message' => 'Status pesanan berhasil diperbarui.']);
}

kirimJson(400, ['status' => 'error', 'message' => 'Aksi API tidak dikenal.']);
