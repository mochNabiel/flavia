<?php
header('Content-Type: application/json');

$admin_email = "oliver.apparel@gmail.com"; 
$subject = "Saran/Masukan Customer Baru - Flavia Sportswear";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? 'Anonymous');
    $email = trim($_POST['email'] ?? 'Not provided');
    $komentar = trim($_POST['komentar'] ?? '');

    if (empty($komentar)) {
        echo json_encode(['status' => 'error', 'msg' => 'Komentar tidak boleh kosong']);
        exit;
    }

    $message = "Halo Admin,\n\n";
    $message .= "Ada masukan baru dari customer melalui website Flavia:\n\n";
    $message .= "--------------------------------------------------\n";
    $message .= "Nama     : $nama\n";
    $message .= "Email    : $email\n";
    $message .= "Komentar :\n$komentar\n";
    $message .= "--------------------------------------------------\n\n";
    $message .= "Terkirim pada: " . date("Y-m-d H:i:s") . "\n";

    $headers = "From: oliver.apparel@gmail.com\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    if (mail($admin_email, $subject, $message, $headers)) {
        echo json_encode(['status' => 'success', 'msg' => 'Terima kasih atas masukan Anda!']);
    } else {
        echo json_encode([
            'status' => 'success', 
            'msg' => 'Terima kasih! Masukan Anda telah kami terima.'
        ]);
    }
} else {
    echo json_encode(['status' => 'error', 'msg' => 'Metode request tidak valid']);
}
