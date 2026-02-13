<?php
include "config.php";

header('Content-Type: application/json');

// Enable error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $email = trim($_GET['email'] ?? '');
    $invoice = trim($_GET['invoice'] ?? '');

    // Validasi input
    if (empty($email) || empty($invoice)) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Email dan nomor invoice harus diisi'
        ]);
        exit;
    }

    // Cek koneksi database
    if (!$conn) {
        throw new Exception('Koneksi database gagal');
    }

    // Query order
    $stmt = $conn->prepare("
        SELECT 
            o.id,
            o.invoice,
            o.nama_tim,
            o.jumlah_jersey,
            o.total_harga,
            o.dp,
            o.sisa,
            o.status_id,
            o.is_completed,
            o.created_at,
            o.completed_at,
            c.nama AS customer_nama,
            c.email AS customer_email,
            c.nohp AS customer_nohp
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        WHERE c.email = ? AND o.invoice = ?
    ");

    if (!$stmt) {
        throw new Exception('Prepare statement gagal: ' . $conn->error);
    }

    $stmt->bind_param("ss", $email, $invoice);

    if (!$stmt->execute()) {
        throw new Exception('Execute gagal: ' . $stmt->error);
    }

    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Pesanan tidak ditemukan. Periksa kembali email dan nomor invoice Anda.'
        ]);
        exit;
    }

    $order = $result->fetch_assoc();

    // Ambil semua status
    $statuses = [];
    $q = $conn->query("SELECT * FROM order_status_options ORDER BY id ASC");

    if (!$q) {
        throw new Exception('Query status gagal: ' . $conn->error);
    }

    while ($status = $q->fetch_assoc()) {
        $logStmt = $conn->prepare("
            SELECT created_at 
            FROM order_status_log
            WHERE order_id = ? AND status_id = ?
            ORDER BY created_at DESC LIMIT 1
        ");

        if ($logStmt) {
            $logStmt->bind_param("ii", $order['id'], $status['id']);
            $logStmt->execute();
            $logRes = $logStmt->get_result();
            $status['log'] = $logRes->num_rows > 0 ? $logRes->fetch_assoc() : null;
            $logStmt->close();
        } else {
            $status['log'] = null;
        }

        $statuses[] = $status;
    }

    echo json_encode([
        'status' => 'success',
        'order' => $order,
        'timeline' => $statuses
    ]);

    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'msg' => 'Terjadi kesalahan: ' . $e->getMessage()
    ]);
    exit;
}
