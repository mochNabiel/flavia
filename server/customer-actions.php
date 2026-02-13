<?php
include "../server/config.php";

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

/* ================= CREATE CUSTOMER ================= */
if ($action === 'create') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nohp = trim($_POST['nohp'] ?? '');

    // Validasi
    if (empty($nama) || empty($email) || empty($nohp)) {
        echo json_encode(['status' => 'error', 'msg' => 'Semua field harus diisi']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'msg' => 'Email tidak valid']);
        exit;
    }

    // Cek email duplikat
    $stmt = $conn->prepare("SELECT id FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['status' => 'error', 'msg' => 'Email sudah terdaftar']);
        exit;
    }

    // Insert customer
    $stmt = $conn->prepare("INSERT INTO customers (nama, email, nohp, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $nama, $email, $nohp);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'msg' => 'Customer berhasil ditambahkan', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal menambahkan customer: ' . $conn->error]);
    }
}

/* ================= UPDATE CUSTOMER ================= */ elseif ($action === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nohp = trim($_POST['nohp'] ?? '');

    // Validasi
    if ($id <= 0) {
        echo json_encode(['status' => 'error', 'msg' => 'ID tidak valid']);
        exit;
    }

    if (empty($nama) || empty($email) || empty($nohp)) {
        echo json_encode(['status' => 'error', 'msg' => 'Semua field harus diisi']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'msg' => 'Email tidak valid']);
        exit;
    }

    // Cek email duplikat (exclude current customer)
    $stmt = $conn->prepare("SELECT id FROM customers WHERE email = ? AND id != ?");
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['status' => 'error', 'msg' => 'Email sudah digunakan oleh customer lain']);
        exit;
    }

    // Update customer
    $stmt = $conn->prepare("UPDATE customers SET nama = ?, email = ?, nohp = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nama, $email, $nohp, $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['status' => 'success', 'msg' => 'Data customer berhasil diperbarui']);
        } else {
            echo json_encode(['status' => 'info', 'msg' => 'Tidak ada perubahan data']);
        }
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal memperbarui customer: ' . $conn->error]);
    }
}

/* ================= DELETE CUSTOMER ================= */ elseif ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['status' => 'error', 'msg' => 'ID tidak valid']);
        exit;
    }

    // Cek apakah customer memiliki pesanan
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE customer_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result['total'] > 0) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Customer tidak dapat dihapus karena memiliki ' . $result['total'] . ' pesanan. Hapus pesanan terlebih dahulu.'
        ]);
        exit;
    }

    // Delete customer
    $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['status' => 'success', 'msg' => 'Customer berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'Customer tidak ditemukan']);
        }
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal menghapus customer: ' . $conn->error]);
    }
}

/* ================= INVALID ACTION ================= */ else {
    echo json_encode(['status' => 'error', 'msg' => 'Action tidak valid']);
}

$conn->close();
