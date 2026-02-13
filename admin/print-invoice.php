<?php
require_once "auth.php";
include "../server/config.php";

$id = $_GET['id'] ?? 0;

if (!$id) {
    die("ID Pesanan tidak valid");
}

$sql = "
SELECT 
    o.*, 
    c.nama AS customer_nama, 
    c.email AS customer_email, 
    c.nohp AS customer_nohp,
    b.nama AS bahan,
    p.nama AS pola,
    k.nama AS kerah,
    s.nama AS status_nama
FROM orders o
JOIN customers c ON o.customer_id = c.id
JOIN bahan_options b ON o.bahan_id = b.id
JOIN pola_options p ON o.pola_id = p.id
JOIN kerah_options k ON o.kerah_id = k.id
JOIN order_status_options s ON o.status_id = s.id
WHERE o.id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    die("Pesanan tidak ditemukan");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice <?= $order['invoice'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none;
            }
            body {
                background-color: white;
            }
            .print-shadow {
                box-shadow: none !important;
                border: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-10 shadow-lg rounded-xl print-shadow">
        <!-- HEADER -->
        <div class="flex justify-between items-start border-b-2 border-gray-100 pb-8 mb-8">
            <div>
                <img src="../img/logo2.png" alt="Flavia Logo" class="w-16 mb-4">
                <h1 class="text-2xl font-bold text-emerald-600">FLAVIA SPORTSWEAR</h1>
                <p class="text-gray-500 text-sm max-w-xs">
                    Jl. Cempaka No. 3, Semanggi, Pasar Kliwon, Surakarta 57117<br>
                    WhatsApp: 0897-4609-430
                </p>
            </div>
            <div class="text-right">
                <h2 class="text-4xl font-black text-gray-200">INVOICE</h2>
                <p class="text-gray-800 font-bold mt-2"><?= $order['invoice'] ?></p>
                <p class="text-gray-500 text-sm"><?= date('d F Y', strtotime($order['created_at'])) ?></p>
                <div class="mt-4 inline-block px-3 py-1 rounded-full text-xs font-bold <?= $order['is_completed'] ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' ?>">
                    STATUS: <?= strtoupper($order['status_nama']) ?>
                </div>
            </div>
        </div>

        <!-- INFO SECTION -->
        <div class="grid grid-cols-2 gap-12 mb-10">
            <div>
                <h3 class="text-gray-400 font-bold text-xs uppercase tracking-widest mb-3">DITAGIHKAN KEPADA:</h3>
                <p class="text-gray-900 font-bold text-lg"><?= $order['customer_nama'] ?></p>
                <p class="text-gray-600"><?= $order['customer_email'] ?></p>
                <p class="text-gray-600"><?= $order['customer_nohp'] ?></p>
            </div>
            <div>
                <h3 class="text-gray-400 font-bold text-xs uppercase tracking-widest mb-3">DETAIL PESANAN:</h3>
                <p class="text-gray-900 font-bold"><?= $order['nama_tim'] ?></p>
                <p class="text-gray-600">Bahan: <?= $order['bahan'] ?></p>
                <p class="text-gray-600">Pola: <?= $order['pola'] ?></p>
                <p class="text-gray-600">Kerah: <?= $order['kerah'] ?></p>
            </div>
        </div>

        <!-- ITEMS TABLE -->
        <table class="w-full mb-10">
            <thead>
                <tr class="border-b-2 border-gray-100 text-left">
                    <th class="py-4 text-gray-400 font-bold text-xs uppercase tracking-widest">Deskripsi</th>
                    <th class="py-4 text-gray-400 font-bold text-xs uppercase tracking-widest text-center">Jumlah</th>
                    <th class="py-4 text-gray-400 font-bold text-xs uppercase tracking-widest text-right">Harga Satuan</th>
                    <th class="py-4 text-gray-400 font-bold text-xs uppercase tracking-widest text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <tr>
                    <td class="py-6">
                        <p class="font-bold text-gray-900">Custom Jersey - <?= $order['nama_tim'] ?></p>
                        <p class="text-gray-500 text-sm mt-1"><?= $order['bahan'] ?>, <?= $order['pola'] ?>, Kerah <?= $order['kerah'] ?></p>
                    </td>
                    <td class="py-6 text-center text-gray-900"><?= $order['jumlah_jersey'] ?> pcs</td>
                    <td class="py-6 text-right text-gray-900">Rp <?= number_format($order['total_harga'] / $order['jumlah_jersey'], 0, ',', '.') ?></td>
                    <td class="py-6 text-right font-bold text-gray-900">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

        <!-- SUMMARY -->
        <div class="flex justify-end border-t-2 border-gray-100 pt-8">
            <div class="w-64 space-y-3">
                <div class="flex justify-between text-gray-600">
                    <span>Total Harga:</span>
                    <span>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between text-emerald-600 font-medium">
                    <span>Sudah Bayar (DP):</span>
                    <span>- Rp <?= number_format($order['dp'], 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between text-xl font-black text-gray-900 border-t border-gray-100 pt-3">
                    <span>SISA:</span>
                    <span class="<?= $order['sisa'] > 0 ? 'text-red-600' : 'text-emerald-600' ?>">Rp <?= number_format($order['sisa'], 0, ',', '.') ?></span>
                </div>
            </div>
        </div>

        <!-- FOOTER INFO -->
        <div class="mt-20 pt-8 border-t border-gray-100 flex justify-between items-center text-gray-400 text-xs">
            <p>* Ini adalah dokumen resmi Flavia Sportswear.</p>
            <p>Dicetak pada: <?= date('d M Y H:i') ?></p>
        </div>

        <!-- ACTION BUTTONS -->
        <div class="mt-10 flex gap-4 no-print justify-center">
            <button onclick="window.print()" class="bg-emerald-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-emerald-700 transition flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" />
                </svg>
                Cetak Invoice
            </button>
            <button onclick="window.close()" class="bg-gray-200 text-gray-700 px-8 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                Tutup
            </button>
        </div>
    </div>
</body>
</html>
