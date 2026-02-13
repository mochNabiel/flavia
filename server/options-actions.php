<?php
include "../server/config.php";

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$tbl = $_POST['tbl'] ?? '';

// Whitelist tabel yang diizinkan
$allowed_tables = ['bahan_options', 'pola_options', 'kerah_options', 'order_status_options'];

if (!in_array($tbl, $allowed_tables)) {
    echo json_encode(['status' => 'error', 'msg' => 'Tabel tidak valid']);
    exit;
}

$table_name = $tbl;

/* ================= CREATE OPSI ================= */
if ($action === 'create') {
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    // Validasi
    if (empty($nama)) {
        echo json_encode(['status' => 'error', 'msg' => 'Nama opsi tidak boleh kosong']);
        exit;
    }

    // Cek duplikat
    $stmt = $conn->prepare("SELECT id FROM {$table_name} WHERE nama = ?");
    $stmt->bind_param("s", $nama);
    $stmt->execute();

    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['status' => 'error', 'msg' => 'Opsi dengan nama ini sudah ada']);
        exit;
    }

    // Insert opsi (dengan deskripsi jika ada)
    if ($tbl === 'order_status_options' && !empty($deskripsi)) {
        $stmt = $conn->prepare("INSERT INTO {$table_name} (nama, deskripsi) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $deskripsi);
    } else {
        $stmt = $conn->prepare("INSERT INTO {$table_name} (nama) VALUES (?)");
        $stmt->bind_param("s", $nama);
    }

    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'msg' => 'Opsi berhasil ditambahkan',
            'id' => $conn->insert_id
        ]);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal menambahkan opsi: ' . $conn->error]);
    }
}

/* ================= UPDATE OPSI ================= */ elseif ($action === 'update') {
    $id = intval($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    // Validasi
    if ($id <= 0) {
        echo json_encode(['status' => 'error', 'msg' => 'ID tidak valid']);
        exit;
    }

    if (empty($nama)) {
        echo json_encode(['status' => 'error', 'msg' => 'Nama opsi tidak boleh kosong']);
        exit;
    }

    // Cek duplikat (exclude current)
    $stmt = $conn->prepare("SELECT id FROM {$table_name} WHERE nama = ? AND id != ?");
    $stmt->bind_param("si", $nama, $id);
    $stmt->execute();

    if ($stmt->get_result()->num_rows > 0) {
        echo json_encode(['status' => 'error', 'msg' => 'Opsi dengan nama ini sudah ada']);
        exit;
    }

    // Update opsi (dengan deskripsi jika tabel order_status_options)
    if ($tbl === 'order_status_options') {
        $stmt = $conn->prepare("UPDATE {$table_name} SET nama = ?, deskripsi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama, $deskripsi, $id);
    } else {
        $stmt = $conn->prepare("UPDATE {$table_name} SET nama = ? WHERE id = ?");
        $stmt->bind_param("si", $nama, $id);
    }

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['status' => 'success', 'msg' => 'Opsi berhasil diperbarui']);
        } else {
            echo json_encode(['status' => 'info', 'msg' => 'Tidak ada perubahan data']);
        }
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal memperbarui opsi: ' . $conn->error]);
    }
}

/* ================= DELETE OPSI ================= */ elseif ($action === 'delete') {
    $id = intval($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['status' => 'error', 'msg' => 'ID tidak valid']);
        exit;
    }

    // Cek constraint berdasarkan tabel
    $constraint_check = false;
    $constraint_msg = '';

    switch ($tbl) {
        case 'bahan_options':
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE bahan_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            if ($result['total'] > 0) {
                $constraint_check = true;
                $constraint_msg = 'Bahan ini digunakan oleh ' . $result['total'] . ' pesanan';
            }
            break;

        case 'pola_options':
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE pola_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            if ($result['total'] > 0) {
                $constraint_check = true;
                $constraint_msg = 'Pola ini digunakan oleh ' . $result['total'] . ' pesanan';
            }
            break;

        case 'kerah_options':
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE kerah_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            if ($result['total'] > 0) {
                $constraint_check = true;
                $constraint_msg = 'Kerah ini digunakan oleh ' . $result['total'] . ' pesanan';
            }
            break;

        case 'order_status_options':
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE status_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            if ($result['total'] > 0) {
                $constraint_check = true;
                $constraint_msg = 'Status ini digunakan oleh ' . $result['total'] . ' pesanan';
            }
            break;
    }

    if ($constraint_check) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Opsi tidak dapat dihapus. ' . $constraint_msg . '. Hapus atau ubah pesanan terlebih dahulu.'
        ]);
        exit;
    }

    // Delete opsi
    $stmt = $conn->prepare("DELETE FROM {$table_name} WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['status' => 'success', 'msg' => 'Opsi berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'Opsi tidak ditemukan']);
        }
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Gagal menghapus opsi: ' . $conn->error]);
    }
}

/* ================= INVALID ACTION ================= */ else {
    echo json_encode(['status' => 'error', 'msg' => 'Action tidak valid']);
}

$conn->close();
