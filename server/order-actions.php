<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
include "../server/config.php";

$action = $_POST['action'] ?? $_GET['action'] ?? '';

/* ================= GET TIMELINE ================= */
if ($action === 'get_timeline') {
    $order_id = intval($_GET['order_id'] ?? 0);

    if (!$order_id) {
        echo json_encode(['status' => 'error', 'msg' => 'Order ID tidak valid']);
        exit;
    }

    try {
        // Get all status options in order
        $statuses_query = "SELECT * FROM order_status_options ORDER BY id ASC";
        $statuses_result = $conn->query($statuses_query);
        $statuses = [];
        while ($row = $statuses_result->fetch_assoc()) {
            $statuses[] = $row;
        }

        // Get status logs for this order
        $logs_query = "
            SELECT 
                osl.status_id,
                osl.created_at,
                oso.nama as status_name
            FROM order_status_log osl
            JOIN order_status_options oso ON osl.status_id = oso.id
            WHERE osl.order_id = ?
            ORDER BY osl.created_at DESC
        ";
        $stmt = $conn->prepare($logs_query);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $logs_result = $stmt->get_result();
        $logs = [];
        while ($row = $logs_result->fetch_assoc()) {
            $logs[] = $row;
        }

        echo json_encode([
            'status' => 'success',
            'statuses' => $statuses,
            'logs' => $logs
        ], JSON_UNESCAPED_UNICODE);
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Error: ' . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

/* ================= UPDATE ORDER (Total & DP) ================= */
if ($action === 'update_order') {
    $id = intval($_POST['id'] ?? 0);
    $total_harga = intval($_POST['total_harga'] ?? 0);
    $dp = intval($_POST['dp'] ?? 0);

    if (!$id) {
        echo json_encode(['status' => 'error', 'msg' => 'ID order tidak valid'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($total_harga < 0 || $dp < 0) {
        echo json_encode(['status' => 'error', 'msg' => 'Nilai tidak boleh negatif'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($dp > $total_harga) {
        echo json_encode(['status' => 'error', 'msg' => 'Jumlah yang sudah dibayar tidak boleh lebih dari total'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    try {
        // Jangan update kolom 'sisa' karena itu generated column
        $stmt = $conn->prepare("UPDATE orders SET total_harga = ?, dp = ? WHERE id = ?");
        $stmt->bind_param("iii", $total_harga, $dp, $id);

        if ($stmt->execute()) {
            // Ambil sisa yang sudah dihitung otomatis
            $result = $conn->query("SELECT sisa FROM orders WHERE id = $id");
            $row = $result->fetch_assoc();
            $sisa = $row['sisa'];

            echo json_encode([
                'status' => 'success',
                'msg' => 'Data berhasil diperbarui',
                'sisa' => $sisa
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'status' => 'error',
                'msg' => 'Gagal memperbarui data: ' . $stmt->error
            ], JSON_UNESCAPED_UNICODE);
        }
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Error: ' . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

/* ================= UPDATE STATUS ================= */
if ($action === 'update_status') {
    $order_id = intval($_POST['order_id'] ?? 0);
    $status_id = intval($_POST['status_id'] ?? 0);

    if (!$order_id || !$status_id) {
        echo json_encode(['status' => 'error', 'msg' => 'Data tidak valid'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Validate status exists
    $check_status = $conn->query("SELECT id FROM order_status_options WHERE id = $status_id");
    if ($check_status->num_rows === 0) {
        echo json_encode(['status' => 'error', 'msg' => 'Status tidak valid'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Update order status
        $update_order = $conn->prepare("UPDATE orders SET status_id = ? WHERE id = ?");
        $update_order->bind_param("ii", $status_id, $order_id);

        if (!$update_order->execute()) {
            throw new Exception('Gagal update order: ' . $update_order->error);
        }

        // Insert to log
        $insert_log = $conn->prepare("INSERT INTO order_status_log (order_id, status_id) VALUES (?, ?)");
        $insert_log->bind_param("ii", $order_id, $status_id);

        if (!$insert_log->execute()) {
            throw new Exception('Gagal insert log: ' . $insert_log->error);
        }

        $conn->commit();

        echo json_encode([
            'status' => 'success',
            'msg' => 'Status berhasil diperbarui'
        ], JSON_UNESCAPED_UNICODE);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode([
            'status' => 'error',
            'msg' => 'Gagal memperbarui status: ' . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

/* ================= COMPLETE ORDER ================= */
if ($action === 'complete_order') {
    $id = intval($_POST['id'] ?? 0);

    if (!$id) {
        echo json_encode(['status' => 'error', 'msg' => 'ID order tidak valid'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    try {
        // Cek sisa pembayaran
        $check_query = "SELECT sisa, status_id FROM orders WHERE id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();

        if (!$order) {
            echo json_encode(['status' => 'error', 'msg' => 'Pesanan tidak ditemukan'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Validasi pembayaran lunas
        if ($order['sisa'] > 0) {
            echo json_encode([
                'status' => 'error',
                'msg' => 'Pembayaran belum lunas. Sisa: Rp ' . number_format($order['sisa'], 0, ',', '.')
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Update status menjadi completed
        $update_stmt = $conn->prepare("UPDATE orders SET is_completed = 1, completed_at = NOW() WHERE id = ?");
        $update_stmt->bind_param("i", $id);

        if ($update_stmt->execute()) {
            echo json_encode([
                'status' => 'success',
                'msg' => 'Pesanan berhasil ditandai selesai'
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode([
                'status' => 'error',
                'msg' => 'Gagal menyelesaikan pesanan: ' . $update_stmt->error
            ], JSON_UNESCAPED_UNICODE);
        }
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Error: ' . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

/* ================= DELETE ORDER ================= */
if ($action === 'delete_order') {
    $id = intval($_POST['id'] ?? 0);

    if (!$id) {
        echo json_encode(['status' => 'error', 'msg' => 'ID order tidak valid'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Hapus log status terlebih dahulu (foreign key constraint)
        $delete_logs = $conn->prepare("DELETE FROM order_status_log WHERE order_id = ?");
        $delete_logs->bind_param("i", $id);

        if (!$delete_logs->execute()) {
            throw new Exception('Gagal menghapus log: ' . $delete_logs->error);
        }

        // Hapus order
        $delete_order = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $delete_order->bind_param("i", $id);

        if (!$delete_order->execute()) {
            throw new Exception('Gagal menghapus order: ' . $delete_order->error);
        }

        $conn->commit();

        echo json_encode([
            'status' => 'success',
            'msg' => 'Pesanan berhasil dihapus'
        ], JSON_UNESCAPED_UNICODE);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode([
            'status' => 'error',
            'msg' => 'Gagal menghapus pesanan: ' . $e->getMessage()
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

/* ================= CREATE ORDER FROM ADMIN ================= */
if ($action === 'create_order') {
    function generateInvoice($conn)
    {
        $date = date("Ymd");
        $q = $conn->prepare("SELECT invoice FROM orders WHERE invoice LIKE ? ORDER BY invoice DESC LIMIT 1");
        $like = "FLV-$date-%";
        $q->bind_param("s", $like);
        $q->execute();
        $res = $q->get_result()->fetch_assoc();
        $next = $res ? intval(substr($res['invoice'], -3)) + 1 : 1;
        return "FLV-$date-" . str_pad($next, 3, "0", STR_PAD_LEFT);
    }

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nohp = trim($_POST['nohp'] ?? '');
    $tim = trim($_POST['tim'] ?? '');
    $jumlah = intval($_POST['jumlah'] ?? 0);
    $bahan_id = intval($_POST['bahan'] ?? 0);
    $pola_id = intval($_POST['pola'] ?? 0);
    $kerah_id = intval($_POST['kerah'] ?? 0);
    $catatan = trim($_POST['catatan'] ?? '');
    $total_harga = intval($_POST['total_harga'] ?? 0);
    $dp = intval($_POST['dp'] ?? 0);

    if (!$nama || !$email || !$nohp || !$tim || !$jumlah || !$bahan_id || !$pola_id || !$kerah_id) {
        echo json_encode(['status' => 'error', 'msg' => 'Semua field wajib diisi'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $conn->begin_transaction();

    try {
        // Cek atau buat customer
        $customer_q = $conn->prepare("SELECT id FROM customers WHERE email=? AND nohp=?");
        $customer_q->bind_param("ss", $email, $nohp);
        $customer_q->execute();
        $res = $customer_q->get_result()->fetch_assoc();

        if ($res) {
            $customer_id = $res['id'];
        } else {
            $insert_customer = $conn->prepare("INSERT INTO customers(nama,email,nohp) VALUES(?,?,?)");
            $insert_customer->bind_param("sss", $nama, $email, $nohp);
            $insert_customer->execute();
            $customer_id = $conn->insert_id;
        }

        $invoice = generateInvoice($conn);
        $status_id = 1; // Default status (Menunggu Konfirmasi)

        $insert_order = $conn->prepare("INSERT INTO orders(invoice,customer_id,nama_tim,jumlah_jersey,bahan_id,pola_id,kerah_id,catatan,status_id,total_harga,dp) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
        $insert_order->bind_param("sisiiiisiii", $invoice, $customer_id, $tim, $jumlah, $bahan_id, $pola_id, $kerah_id, $catatan, $status_id, $total_harga, $dp);
        $insert_order->execute();
        $order_id = $conn->insert_id;

        $log_stmt = $conn->prepare("INSERT INTO order_status_log(order_id,status_id) VALUES(?,?)");
        $log_stmt->bind_param("ii", $order_id, $status_id);
        $log_stmt->execute();

        $conn->commit();
        echo json_encode(['status' => 'success', 'msg' => 'Pesanan berhasil dibuat', 'invoice' => $invoice], JSON_UNESCAPED_UNICODE);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['status' => 'error', 'msg' => 'Gagal membuat pesanan: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

/* ================= ACTION NOT FOUND ================= */
echo json_encode([
    'status' => 'error',
    'msg' => 'Action tidak dikenali: ' . $action
], JSON_UNESCAPED_UNICODE);
