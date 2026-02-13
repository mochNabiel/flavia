<?php
ini_set('display_errors', 0);
error_reporting(0);

header('Content-Type: application/json');

try {
    include "config.php";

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

    // Ambil dan sanitasi input
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nohp = trim($_POST['nohp'] ?? '');
    $tim = trim($_POST['tim'] ?? '');
    $jumlah = $_POST['jumlah'] ?? '';
    $bahan = $_POST['bahan'] ?? '';
    $pola = $_POST['pola'] ?? '';
    $kerah = $_POST['kerah'] ?? '';
    $catatan = trim($_POST['catatan'] ?? '');

    // Validasi input wajib
    if (!$nama || !$email || !$nohp || !$tim || !$jumlah || !$bahan || !$pola || !$kerah) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Semua field wajib diisi'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Validasi format email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Format email tidak valid'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Validasi foreign keys
    $bahan_id = intval($bahan);
    $pola_id = intval($pola);
    $kerah_id = intval($kerah);

    $bahan_check = $conn->query("SELECT id FROM bahan_options WHERE id=$bahan_id");
    if (!$bahan_check || $bahan_check->num_rows == 0) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Bahan yang dipilih tidak valid'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $pola_check = $conn->query("SELECT id FROM pola_options WHERE id=$pola_id");
    if (!$pola_check || $pola_check->num_rows == 0) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Pola yang dipilih tidak valid'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $kerah_check = $conn->query("SELECT id FROM kerah_options WHERE id=$kerah_id");
    if (!$kerah_check || $kerah_check->num_rows == 0) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'Jenis kerah yang dipilih tidak valid'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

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
        if (!$insert_customer->execute()) {
            throw new Exception('Gagal menyimpan data customer');
        }
        $customer_id = $conn->insert_id;
    }

    // Generate invoice
    $invoice = generateInvoice($conn);

    // Ambil status default
    $status_q = $conn->query("SELECT id FROM order_status_options ORDER BY id ASC LIMIT 1");
    if (!$status_q || $status_q->num_rows == 0) {
        $conn->query("INSERT INTO order_status_options (nama, deskripsi) VALUES ('Menunggu Konfirmasi', 'Pesanan menunggu konfirmasi dari admin')");
        $status_id = $conn->insert_id;
    } else {
        $status_row = $status_q->fetch_assoc();
        $status_id = $status_row['id'];
    }

    // Konversi ke integer
    $jumlah_int = intval($jumlah);
    $nama_tim = $tim;

    // Insert order
    $insert_order = $conn->prepare("INSERT INTO orders(invoice,customer_id,nama_tim,jumlah_jersey,bahan_id,pola_id,kerah_id,catatan,status_id) VALUES(?,?,?,?,?,?,?,?,?)");
    $insert_order->bind_param("sisiiiisi", $invoice, $customer_id, $nama_tim, $jumlah_int, $bahan_id, $pola_id, $kerah_id, $catatan, $status_id);

    if (!$insert_order->execute()) {
        throw new Exception('Gagal menyimpan pesanan');
    }

    $order_id = $conn->insert_id;

    // Log status
    $log_stmt = $conn->prepare("INSERT INTO order_status_log(order_id,status_id) VALUES(?,?)");
    $log_stmt->bind_param("ii", $order_id, $status_id);
    $log_stmt->execute();

    // Ambil nama untuk pesan WhatsApp
    $bahan_name = $conn->query("SELECT nama FROM bahan_options WHERE id=$bahan_id")->fetch_assoc()['nama'] ?? '';
    $pola_name = $conn->query("SELECT nama FROM pola_options WHERE id=$pola_id")->fetch_assoc()['nama'] ?? '';
    $kerah_name = $conn->query("SELECT nama FROM kerah_options WHERE id=$kerah_id")->fetch_assoc()['nama'] ?? '';

    // Format pesan WhatsApp
    $wa_msg = "Halo Flavia Sportswear,%0A%0A" .
        "Saya ingin memesan jersey custom:%0A%0A" .
        "📋 *DETAIL PESANAN*%0A" .
        "Invoice: *" . $invoice . "*%0A" .
        "Nama Pemesan: " . urlencode($nama) . "%0A" .
        "Email: " . urlencode($email) . "%0A" .
        "No. HP: " . urlencode($nohp) . "%0A%0A" .
        "⚽ *DETAIL JERSEY*%0A" .
        "Nama Tim: " . urlencode($nama_tim) . "%0A" .
        "Jumlah Jersey: $jumlah_int pcs%0A" .
        "Bahan: " . urlencode($bahan_name) . "%0A" .
        "Pola: " . urlencode($pola_name) . "%0A" .
        "Jenis Kerah: " . urlencode($kerah_name) . "%0A%0A" .
        "📝 *CATATAN*%0A" .
        urlencode($catatan ?: "-") . "%0A%0A" .
        "Terima kasih!";

    // Nomor WhatsApp tujuan (ganti dengan nomor yang benar)
    $wa_number = "628974609430";

    echo json_encode([
        'status' => 'success',
        'wa_link' => "https://wa.me/$wa_number?text=$wa_msg",
        'invoice' => $invoice
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'msg' => 'Terjadi kesalahan sistem. Silakan coba lagi atau hubungi admin.'
    ], JSON_UNESCAPED_UNICODE);
}
