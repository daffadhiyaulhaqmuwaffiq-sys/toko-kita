<?php
// Endpoint pembayaran DEMO. Tidak memproses transfer/QRIS sungguhan.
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
$orderId = trim((string)($input['order_id'] ?? ''));
$metode = trim((string)($input['metode'] ?? ''));

if ($orderId === '' || !in_array($metode, ['transfer', 'ewallet', 'cod'], true)) {
    kirimJson(422, ['status' => 'error', 'message' => 'ID pesanan atau metode pembayaran tidak valid.']);
}

try {
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        'SELECT status, status_pembayaran FROM transaksi WHERE order_id = ? FOR UPDATE'
    );
    $stmt->bind_param('s', $orderId);
    $stmt->execute();
    $transaksi = $stmt->get_result()->fetch_assoc();

    if (!$transaksi) {
        $conn->rollback();
        kirimJson(404, ['status' => 'error', 'message' => 'Pesanan tidak ditemukan.']);
    }

    if ($transaksi['status_pembayaran'] !== 'belum_bayar') {
        $conn->rollback();
        kirimJson(409, ['status' => 'error', 'message' => 'Pembayaran pesanan ini sudah diproses.']);
    }

    if ($metode === 'cod') {
        $statusBaru = 'menunggu';
        $statusPembayaran = 'cod';
        $pesan = 'Pesanan COD berhasil dicatat. Pembayaran dilakukan saat barang diterima.';
    } else {
        // Pembayaran online dibuat berhasil agar alur aplikasi mudah diuji.
        // Ini hanya simulasi, bukan verifikasi bank atau e-wallet sungguhan.
        $statusBaru = 'dikonfirmasi';
        $statusPembayaran = 'lunas';
        $pesan = 'Simulasi pembayaran berhasil. Tidak ada uang sungguhan yang ditransfer.';
    }

    $update = $conn->prepare(
        'UPDATE transaksi SET metode_bayar = ?, status = ?, status_pembayaran = ? WHERE order_id = ?'
    );
    $update->bind_param('ssss', $metode, $statusBaru, $statusPembayaran, $orderId);
    $update->execute();

    $conn->commit();

    kirimJson(200, [
        'status' => 'success',
        'order_id' => $orderId,
        'new_status' => $statusBaru,
        'status_pembayaran' => $statusPembayaran,
        'message' => $pesan
    ]);
} catch (Throwable $e) {
    $conn->rollback();
    error_log('TokoKita payment error: ' . $e->getMessage());
    kirimJson(500, ['status' => 'error', 'message' => 'Pembayaran gagal diproses oleh sistem.']);
}
