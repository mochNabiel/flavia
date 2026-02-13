<!-- FILE UNTUK MENU DASHBOARD DI WEB ADMIN -->
<?php
require_once "auth.php";
include "../server/config.php";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Flavia Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href='https://cdn.boxicons.com/3.0.6/fonts/basic/boxicons.min.css' rel='stylesheet'>
</head>

<body class="bg-sky-50 w-full flex h-screen p-4">

    <?php include 'sidebar.php'; ?>

    <main class="flex-1 px-8 flex flex-col gap-4 overflow-auto">
        <h1 class="text-3xl font-bold">Dashboard</h1>

        <section class="w-full flex flex-col gap-6">
            <?php
            $bulan_ini = date('Y-m');
            $customer_baru = $conn->query("SELECT COUNT(*) as total FROM customers WHERE DATE_FORMAT(created_at,'%Y-%m')='$bulan_ini'")->fetch_assoc()['total'];
            $total_pendapatan = $conn->query("SELECT SUM(total_harga) as total FROM orders")->fetch_assoc()['total'];
            $total_pesanan = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
            $pesanan_aktif = $conn->query("SELECT COUNT(*) as total FROM orders WHERE is_completed=0")->fetch_assoc()['total'];
            $pesanan_selesai = $conn->query("SELECT COUNT(*) as total FROM orders WHERE is_completed=1")->fetch_assoc()['total'];
            ?>
            <div class="w-full flex items-center gap-6">
                <button onclick="window.location.href = 'orders.php';" class="flex-1 bg-sky-500 shadow rounded-lg p-6 text-neutral-100 flex flex-col items-center transition hover:shadow-lg">
                    <span class="mb-2">Total Pesanan</span>
                    <span class="text-3xl font-bold"><?= $total_pesanan ?></span>
                </button>
                <button onclick="window.location.href = 'orders.php?filter=aktif';" class="flex-1 bg-amber-500 shadow rounded-lg p-6 text-neutral-100 flex flex-col items-center transition hover:shadow-lg">
                    <span class="mb-2">Pesanan Aktif</span>
                    <span class="text-3xl font-bold"><?= $pesanan_aktif ?></span>
                </button>
                <button onclick="window.location.href = 'orders.php?filter=selesai';" class="flex-1 bg-emerald-500 shadow rounded-lg p-6 text-neutral-100 flex flex-col items-center transition hover:shadow-lg">
                    <span class="mb-2">Pesanan Selesai</span>
                    <span class="text-3xl font-bold"><?= $pesanan_selesai ?></span>
                </button>
            </div>
            <div class="w-full flex items-center gap-6">
                <button onclick="window.location.href = 'customers.php';" class="flex-1 bg-white shadow rounded-lg flex flex-col items-center transition hover:shadow-lg p-8">
                    <span class="mb-2">Total Customer</span>
                    <span class="text-3xl font-bold"><?= $customer_baru ?></span>
                </button>
                <div class="flex-1 bg-white shadow rounded-lg flex flex-col items-center transition hover:shadow-lg p-8">
                    <span class="mb-2">Total Pendapatan</span>
                    <span class="text-3xl font-bold">Rp <?= number_format($total_pendapatan, 0, ",", ".") ?></span>
                </div>
            </div>
        </section>
    </main>
</body>

</html>