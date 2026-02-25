<!-- HALAMAN DAFTAR PESANAN DI WEB ADMIN -->
<?php
require_once "auth.php";
include "../server/config.php";

/* ================= FILTER & SEARCH ================= */
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

$where = [];

if ($filter === 'aktif') {
    $where[] = "o.is_completed = 0";
} elseif ($filter === 'selesai') {
    $where[] = "o.is_completed = 1";
}

if ($search) {
    $search = $conn->real_escape_string($search);
    $where[] = "(o.invoice LIKE '%$search%' OR o.nama_tim LIKE '%$search%' OR c.nama LIKE '%$search%')";
}


/* ================= COUNT STATISTICS ================= */
$count_all = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$count_aktif = $conn->query("SELECT COUNT(*) as total FROM orders WHERE is_completed = 0")->fetch_assoc()['total'];
$count_selesai = $conn->query("SELECT COUNT(*) as total FROM orders WHERE is_completed = 1")->fetch_assoc()['total'];

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

/* ================= QUERY ================= */
$sql = "
SELECT 
    o.id,
    o.invoice,
    o.customer_id,
    c.nama AS customer,
    o.nama_tim,
    o.jumlah_jersey,
    o.total_harga,
    o.dp,
    o.sisa,
    o.created_at,
    o.status_id,
    s.nama AS status,
    o.is_completed,
    o.completed_at
FROM orders o
JOIN customers c ON o.customer_id = c.id
JOIN order_status_options s ON o.status_id = s.id
$whereSql
ORDER BY o.is_completed ASC, o.created_at DESC
";

$orders = $conn->query($sql);

function badgeColor($status)
{
    return match ($status) {
        'Menunggu Konfirmasi' => 'bg-gray-200 text-gray-700',
        'Desain' => 'bg-indigo-100 text-indigo-700',
        'Layout' => 'bg-blue-100 text-blue-700',
        'Printing' => 'bg-cyan-100 text-cyan-700',
        'Press' => 'bg-yellow-100 text-yellow-800',
        'Potong Pola' => 'bg-orange-100 text-orange-800',
        'Quality Control' => 'bg-purple-100 text-purple-700',
        'Jahit' => 'bg-pink-100 text-pink-700',
        'Packing' => 'bg-teal-100 text-teal-700',
        'Jersey Siap' => 'bg-emerald-100 text-emerald-700',
        default => 'bg-gray-100 text-gray-700'
    };
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pesanan - Flavia Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.boxicons.com/3.0.6/fonts/basic/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .dropdown-menu {
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity 0.2s, transform 0.2s;
            pointer-events: none;
        }

        .dropdown-menu.active {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
    </style>
</head>

<body class="bg-sky-50 w-full flex h-screen p-4">

    <?php include 'sidebar.php'; ?>

    <main class="flex-1 px-8 flex flex-col gap-4 overflow-auto">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-gray-900">Daftar Pesanan</h1>
            <button type="button" id="addOrderBtn" class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-emerald-700 transition flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-plus"></i> Tambah Pesanan
            </button>
        </div>

        <!-- SEARCH & FILTER - MODERN DESIGN -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <form method="get" class="space-y-4">
                <!-- SEARCH BAR -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-search text-gray-400"></i>
                    </div>
                    <input
                        type="text"
                        name="search"
                        value="<?= htmlspecialchars($search) ?>"
                        placeholder="Cari invoice, tim, atau customer..."
                        class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition">
                    <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
                </div>

                <!-- FILTER TABS -->
                <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-gray-600">Filter:</span>
                    <div class="flex gap-2 flex-1">
                        <a href="?filter=all<?= $search ? '&search=' . urlencode($search) : '' ?>"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition <?= $filter === 'all' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                            Semua <span class="ml-1 opacity-75">(<?= $count_all ?>)</span>
                        </a>
                        <a href="?filter=aktif<?= $search ? '&search=' . urlencode($search) : '' ?>"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition <?= $filter === 'aktif' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                            Aktif <span class="ml-1 opacity-75">(<?= $count_aktif ?>)</span>
                        </a>
                        <a href="?filter=selesai<?= $search ? '&search=' . urlencode($search) : '' ?>"
                            class="px-4 py-2 rounded-lg text-sm font-medium transition <?= $filter === 'selesai' ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                            Selesai <span class="ml-1 opacity-75">(<?= $count_selesai ?>)</span>
                        </a>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition">
                            Terapkan
                        </button>
                        <?php if ($search): ?>
                            <a href="?filter=<?= htmlspecialchars($filter) ?>" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                                Reset
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>

        <!-- TABLE -->
        <div class="flex-1 bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
            <div class="h-full overflow-x-auto">
                <table class="min-w-max w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Invoice</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Pemesan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tim</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Sudah Bayar</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Sisa</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Produksi</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Dibuat</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if ($orders->num_rows > 0): ?>
                            <?php while ($row = $orders->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition <?= $row['is_completed'] ? 'bg-gray-50/50' : '' ?>">
                                    <!-- AKSI DROPDOWN -->
                                    <td class="px-4 py-3">
                                        <div class="relative action-dropdown">
                                            <!-- Dots Button (Default) -->
                                            <button class="dots-btn text-gray-400 hover:text-gray-600 p-2 hover:bg-gray-100 rounded-lg transition" data-id="<?= $row['id'] ?>">
                                                <i class="fa-solid fa-ellipsis-h"></i>
                                            </button>

                                            <!-- Edit Controls (Hidden by default) -->
                                            <div class="edit-controls hidden flex gap-2" data-id="<?= $row['id'] ?>">
                                                <button class="save-btn bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-emerald-700 transition" data-id="<?= $row['id'] ?>">
                                                    <i class="fa-solid fa-check"></i> Simpan
                                                </button>
                                                <button class="cancel-btn bg-gray-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-gray-700 transition" data-id="<?= $row['id'] ?>">
                                                    <i class="fa-solid fa-times"></i> Batal
                                                </button>
                                            </div>

                                            <!-- Dropdown Menu -->
                                            <div class="dropdown-menu absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-10" data-id="<?= $row['id'] ?>">
                                                <?php if (!$row['is_completed']): ?>
                                                    <button class="edit-option w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50 transition flex items-center gap-2" data-id="<?= $row['id'] ?>">
                                                        <i class="fa-solid fa-edit text-blue-600"></i>
                                                        <span>Edit</span>
                                                    </button>
                                                    <button class="complete-option w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50 transition flex items-center gap-2"
                                                        data-id="<?= $row['id'] ?>"
                                                        data-sisa="<?= $row['sisa'] ?>"
                                                        data-status="<?= $row['status'] ?>"
                                                        data-invoice="<?= $row['invoice'] ?>">
                                                        <i class="fa-solid fa-check-circle text-emerald-600"></i>
                                                        <span>Tandai Selesai</span>
                                                    </button>
                                                    <div class="border-t border-gray-100 my-1"></div>
                                                <?php endif; ?>
                                                <a href="print-invoice.php?id=<?= $row['id'] ?>" target="_blank" class="w-full px-4 py-2 text-left text-sm text-gray-700 hover:bg-gray-50 transition flex items-center gap-2">
                                                    <i class="fa-solid fa-print text-emerald-600"></i>
                                                    <span>Cetak Invoice</span>
                                                </a>
                                                <div class="border-t border-gray-100 my-1"></div>
                                                <button class="delete-option w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 transition flex items-center gap-2"
                                                    data-id="<?= $row['id'] ?>"
                                                    data-invoice="<?= $row['invoice'] ?>">
                                                    <i class="fa-solid fa-trash"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- STATUS BADGE -->
                                    <td class="px-4 py-3">
                                        <?php if ($row['is_completed']): ?>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">
                                                <i class="fa-solid fa-check-circle"></i> Selesai
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                                <i class="fa-solid fa-clock"></i> Aktif
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="px-4 py-3 font-medium text-gray-900"><?= $row['invoice'] ?></td>

                                    <td class="px-4 py-3">
                                        <a href="customers.php?customer_id=<?= $row['customer_id'] ?>"
                                            class="text-blue-600 hover:text-blue-700 hover:underline font-medium">
                                            <?= $row['customer'] ?>
                                        </a>
                                    </td>

                                    <td class="px-4 py-3 text-gray-700"><?= $row['nama_tim'] ?></td>
                                    <td class="px-4 py-3 text-gray-700"><?= $row['jumlah_jersey'] ?> pcs</td>

                                    <!-- TOTAL HARGA -->
                                    <td class="px-4 py-3">
                                        <span class="total-text font-medium text-gray-900" data-id="<?= $row['id'] ?>">
                                            Rp <?= number_format($row['total_harga'], 0, ',', '.') ?>
                                        </span>
                                        <input
                                            type="text"
                                            value="<?= number_format($row['total_harga'], 0, ',', '.') ?>"
                                            data-value="<?= $row['total_harga'] ?>"
                                            class="total-input hidden border border-gray-300 px-3 py-1.5 rounded-lg w-32 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                            data-id="<?= $row['id'] ?>"
                                            placeholder="0">
                                    </td>

                                    <!-- SUDAH BAYAR (DP) -->
                                    <td class="px-4 py-3">
                                        <span class="dp-text font-medium text-gray-900" data-id="<?= $row['id'] ?>">
                                            Rp <?= number_format($row['dp'], 0, ',', '.') ?>
                                        </span>
                                        <input
                                            type="text"
                                            value="<?= number_format($row['dp'], 0, ',', '.') ?>"
                                            data-value="<?= $row['dp'] ?>"
                                            class="dp-input hidden border border-gray-300 px-3 py-1.5 rounded-lg w-32 focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                            data-id="<?= $row['id'] ?>"
                                            placeholder="0">
                                    </td>

                                    <td class="px-4 py-3 font-semibold <?= $row['sisa'] > 0 ? 'text-orange-600' : 'text-emerald-600' ?>" id="sisa-<?= $row['id'] ?>">
                                        Rp <?= number_format($row['sisa'], 0, ',', '.') ?>
                                    </td>

                                    <!-- STATUS PRODUKSI -->
                                    <td class="px-4 py-3">
                                        <button
                                            class="status-badge inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium <?= badgeColor($row['status']) ?> transition hover:opacity-80"
                                            data-id="<?= $row['id'] ?>"
                                            data-status="<?= $row['status'] ?>"
                                            data-status-id="<?= $row['status_id'] ?>"
                                            data-editable="false">
                                            <?= $row['status'] ?>
                                        </button>
                                    </td>

                                    <td class="px-4 py-3 text-gray-500 text-xs">
                                        <?= date('d M Y', strtotime($row['created_at'])) ?>
                                    </td>

                                    <td class="px-4 py-3 text-gray-500 text-xs">
                                        <?= $row['completed_at'] ? date('d M Y', strtotime($row['completed_at'])) : '-' ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="12" class="p-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <i class="fa-solid fa-inbox text-5xl mb-4"></i>
                                        <p class="text-lg font-medium text-gray-600">Tidak ada data pesanan</p>
                                        <?php if ($search): ?>
                                            <p class="text-sm mt-2 text-gray-500">Tidak ditemukan hasil untuk: <strong>"<?= htmlspecialchars($search) ?>"</strong></p>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- MODAL STATUS TIMELINE -->
    <div id="statusModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 text-white p-6">
                <h2 class="text-2xl font-bold">Timeline Status Pesanan</h2>
                <p class="text-emerald-100 mt-1" id="modalInvoice"></p>
            </div>

            <div class="p-6 overflow-y-auto max-h-[calc(90vh-180px)]" id="statusTimeline">
                <div class="text-center py-8">
                    <i class="fa-solid fa-spinner fa-spin text-3xl text-gray-400"></i>
                    <p class="text-gray-500 mt-2">Memuat timeline...</p>
                </div>
            </div>

            <div class="p-4 bg-gray-50 flex justify-end gap-2 border-t border-gray-200">
                <button id="closeModal" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Tutup
                </button>
                <button id="saveStatus" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI SELESAI -->
    <div id="completeModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-emerald-600 text-white p-6">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-check-circle"></i> Konfirmasi Selesai
                </h2>
            </div>
            <div class="p-6">
                <p class="text-gray-700 mb-4">Apakah Anda yakin ingin menandai pesanan ini sebagai selesai?</p>
                <div class="bg-emerald-50 p-4 rounded-lg border border-emerald-200">
                    <p class="text-sm text-gray-600">Invoice: <span id="completeInvoice" class="font-bold text-gray-800"></span></p>
                </div>
                <p class="text-xs text-gray-500 mt-4 flex items-start gap-2">
                    <i class="fa-solid fa-info-circle mt-0.5"></i>
                    <span>Pesanan yang sudah selesai tidak bisa diedit lagi.</span>
                </p>
            </div>
            <div class="p-4 bg-gray-50 flex justify-end gap-2 border-t border-gray-200">
                <button id="cancelComplete" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Batal
                </button>
                <button id="confirmComplete" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                    <i class="fa-solid fa-check"></i> Ya, Tandai Selesai
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI HAPUS -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="bg-red-600 text-white p-6">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-trash"></i> Konfirmasi Hapus
                </h2>
            </div>
            <div class="p-6">
                <p class="text-gray-700 mb-4">Apakah Anda yakin ingin menghapus pesanan ini?</p>
                <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                    <p class="text-sm text-gray-600">Invoice: <span id="deleteInvoice" class="font-bold text-gray-800"></span></p>
                </div>
                <p class="text-xs text-red-600 mt-4 font-semibold flex items-start gap-2">
                    <span>Tindakan ini tidak dapat dibatalkan!</span>
                </p>
            </div>
            <div class="p-4 bg-gray-50 flex justify-end gap-2 border-t border-gray-200">
                <button id="cancelDelete" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    Batal
                </button>
                <button id="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <i class="fa-solid fa-trash"></i> Ya, Hapus Pesanan
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH PESANAN -->
    <div id="addOrderModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl overflow-hidden shadow-emerald-500/10 h-[90vh] overflow-y-auto">
            <div class="bg-emerald-600 text-white p-6">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <i class="fa-solid fa-plus-circle"></i> Tambah Pesanan Baru
                </h2>
                <p class="text-emerald-100 text-sm mt-1">Lengkapi data untuk membuat pesanan baru dari admin.</p>
            </div>
            <form id="addOrderForm" class="p-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Pemesan</label>
                        <input type="text" name="nama" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition" placeholder="Contoh: Ahmad">
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition" placeholder="Contoh: ahmad@gmail.com">
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">No. WhatsApp</label>
                        <input type="text" name="nohp" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition" placeholder="Contoh: 08123456789">
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Tim</label>
                        <input type="text" name="tim" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition" placeholder="Contoh: Garuda FC">
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Jersey</label>
                        <input type="number" name="jumlah" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition" placeholder="0">
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Bahan</label>
                        <select name="bahan" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
                            <option value="">Pilih Bahan</option>
                            <?php
                            $res = $conn->query("SELECT * FROM bahan_options");
                            while ($r = $res->fetch_assoc()) echo "<option value='{$r['id']}'>{$r['nama']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Pola</label>
                        <select name="pola" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
                            <option value="">Pilih Pola</option>
                            <?php
                            $res = $conn->query("SELECT * FROM pola_options");
                            while ($r = $res->fetch_assoc()) echo "<option value='{$r['id']}'>{$r['nama']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Kerah</label>
                        <select name="kerah" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition bg-white">
                            <option value="">Pilih Kerah</option>
                            <?php
                            $res = $conn->query("SELECT * FROM kerah_options");
                            while ($r = $res->fetch_assoc()) echo "<option value='{$r['id']}'>{$r['nama']}</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan</label>
                        <textarea name="catatan" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition" rows="2" placeholder="Contoh: Ukuran L: 10, M: 5"></textarea>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Total Harga (Rp)</label>
                        <input type="text" id="total_harga_mask" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition" placeholder="0">
                        <input type="hidden" name="total_harga" id="total_harga_val">
                    </div>
                    <div class="col-span-2 md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">DP (Rp)</label>
                        <input type="text" id="dp_mask" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-emerald-500 outline-none transition" placeholder="0">
                        <input type="hidden" name="dp" id="dp_val">
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2 border-t border-gray-100 pt-4">
                    <button type="button" id="closeAddModal" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition font-bold shadow-lg shadow-emerald-500/20">Simpan Pesanan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentEditId = null;
        let currentOrderId = null;
        let currentStatusId = null;
        let selectedNewStatus = null;
        let orderToComplete = null;
        let orderToDelete = null;

        /* ================= DROPDOWN TOGGLE ================= */
        document.querySelectorAll('.dots-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const id = btn.dataset.id;
                const dropdown = document.querySelector(`.dropdown-menu[data-id="${id}"]`);

                // Close all other dropdowns
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    if (menu !== dropdown) {
                        menu.classList.remove('active');
                    }
                });

                dropdown.classList.toggle('active');
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.action-dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.remove('active');
                });
            }
        });

        /* ================= EDIT MODE ================= */
        document.querySelectorAll('.edit-option').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                currentEditId = id;

                // Hide dropdown and dots button
                document.querySelector(`.dropdown-menu[data-id="${id}"]`).classList.remove('active');
                document.querySelector(`.dots-btn[data-id="${id}"]`).classList.add('hidden');

                // Show edit controls
                document.querySelector(`.edit-controls[data-id="${id}"]`).classList.remove('hidden');

                // Show input fields
                document.querySelector(`.total-text[data-id="${id}"]`).classList.add('hidden');
                document.querySelector(`.total-input[data-id="${id}"]`).classList.remove('hidden');

                document.querySelector(`.dp-text[data-id="${id}"]`).classList.add('hidden');
                document.querySelector(`.dp-input[data-id="${id}"]`).classList.remove('hidden');

                // Make status editable
                const statusBadge = document.querySelector(`.status-badge[data-id="${id}"]`);
                statusBadge.dataset.editable = 'true';
                statusBadge.classList.add('cursor-pointer', 'ring-2', 'ring-blue-400');
            });
        });

        /* ================= CANCEL EDIT ================= */
        document.querySelectorAll('.cancel-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;

                // Show dots button
                document.querySelector(`.dots-btn[data-id="${id}"]`).classList.remove('hidden');

                // Hide edit controls
                document.querySelector(`.edit-controls[data-id="${id}"]`).classList.add('hidden');

                // Reset display
                document.querySelector(`.total-text[data-id="${id}"]`).classList.remove('hidden');
                document.querySelector(`.total-input[data-id="${id}"]`).classList.add('hidden');

                document.querySelector(`.dp-text[data-id="${id}"]`).classList.remove('hidden');
                document.querySelector(`.dp-input[data-id="${id}"]`).classList.add('hidden');

                const statusBadge = document.querySelector(`.status-badge[data-id="${id}"]`);
                statusBadge.dataset.editable = 'false';
                statusBadge.classList.remove('cursor-pointer', 'ring-2', 'ring-blue-400');

                currentEditId = null;
            });
        });

        /* ================= FORMAT RUPIAH ================= */
        function formatRupiah(angka) {
            const number = parseInt(angka.toString().replace(/\D/g, '')) || 0;
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function unformatRupiah(text) {
            return parseInt(text.replace(/\D/g, '')) || 0;
        }

        /* ================= AUTO FORMAT INPUT ================= */
        document.addEventListener('input', (e) => {
            if (e.target.classList.contains('total-input') || e.target.classList.contains('dp-input')) {
                const rawValue = unformatRupiah(e.target.value);
                e.target.value = formatRupiah(rawValue);
                e.target.dataset.value = rawValue;
            }
        });

        /* ================= SAVE CHANGES ================= */
        document.querySelectorAll('.save-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const id = btn.dataset.id;
                const totalInput = document.querySelector(`.total-input[data-id="${id}"]`);
                const dpInput = document.querySelector(`.dp-input[data-id="${id}"]`);

                const total = parseInt(totalInput.dataset.value) || 0;
                const dp = parseInt(dpInput.dataset.value) || 0;

                if (total <= 0) {
                    alert('Total harus lebih dari 0');
                    return;
                }

                if (dp > total) {
                    alert('Sudah bayar tidak boleh lebih dari total');
                    return;
                }

                const formData = new URLSearchParams();
                formData.append('action', 'update_order');
                formData.append('id', id);
                formData.append('total_harga', total);
                formData.append('dp', dp);

                try {
                    const res = await fetch('../server/order-actions.php', {
                        method: 'POST',
                        body: formData
                    });

                    const data = await res.json();

                    if (data.status === 'success') {
                        alert('✅ Data berhasil disimpan!');
                        location.reload();
                    } else {
                        alert('❌ ' + data.msg);
                    }
                } catch (err) {
                    alert('❌ Terjadi kesalahan saat menyimpan data');
                }
            });
        });

        /* ================= TANDAI SELESAI ================= */
        document.querySelectorAll('.complete-option').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const sisa = parseInt(btn.dataset.sisa);
                const status = btn.dataset.status;
                const invoice = btn.dataset.invoice;

                // Close dropdown
                document.querySelector(`.dropdown-menu[data-id="${id}"]`).classList.remove('active');

                // Validasi
                if (sisa > 0) {
                    alert('❌ Pesanan belum bisa diselesaikan!\n\nSisa pembayaran masih Rp ' + formatRupiah(sisa) + '\n\nPastikan pelunasan sudah 100%.');
                    return;
                }

                if (status !== 'Jersey Siap') {
                    alert('❌ Pesanan belum bisa diselesaikan!\n\nStatus produksi masih: ' + status + '\n\nUbah status menjadi "Jersey Siap" terlebih dahulu.');
                    return;
                }

                // Tampilkan modal konfirmasi
                orderToComplete = id;
                document.getElementById('completeInvoice').textContent = invoice;
                document.getElementById('completeModal').classList.remove('hidden');
                document.getElementById('completeModal').classList.add('flex');
            });
        });

        document.getElementById('cancelComplete').addEventListener('click', () => {
            document.getElementById('completeModal').classList.add('hidden');
            document.getElementById('completeModal').classList.remove('flex');
            orderToComplete = null;
        });

        document.getElementById('confirmComplete').addEventListener('click', async () => {
            if (!orderToComplete) return;

            const formData = new URLSearchParams();
            formData.append('action', 'complete_order');
            formData.append('id', orderToComplete);

            try {
                const res = await fetch('../server/order-actions.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await res.json();

                if (data.status === 'success') {
                    alert('✅ Pesanan berhasil ditandai selesai!');
                    location.reload();
                } else {
                    alert('❌ ' + data.msg);
                }
            } catch (err) {
                alert('❌ Terjadi kesalahan');
            }
        });

        /* ================= HAPUS PESANAN ================= */
        document.querySelectorAll('.delete-option').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const invoice = btn.dataset.invoice;

                // Close dropdown
                document.querySelector(`.dropdown-menu[data-id="${id}"]`).classList.remove('active');

                orderToDelete = id;
                document.getElementById('deleteInvoice').textContent = invoice;
                document.getElementById('deleteModal').classList.remove('hidden');
                document.getElementById('deleteModal').classList.add('flex');
            });
        });

        document.getElementById('cancelDelete').addEventListener('click', () => {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            orderToDelete = null;
        });

        document.getElementById('confirmDelete').addEventListener('click', async () => {
            if (!orderToDelete) return;

            const formData = new URLSearchParams();
            formData.append('action', 'delete_order');
            formData.append('id', orderToDelete);

            try {
                const res = await fetch('../server/order-actions.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await res.json();

                if (data.status === 'success') {
                    alert('✅ Pesanan berhasil dihapus!');
                    location.reload();
                } else {
                    alert('❌ ' + data.msg);
                }
            } catch (err) {
                alert('❌ Terjadi kesalahan');
            }
        });

        /* ================= OPEN STATUS MODAL ================= */
        document.querySelectorAll('.status-badge').forEach(badge => {
            badge.addEventListener('click', async () => {
                if (badge.dataset.editable !== 'true') return;

                const orderId = badge.dataset.id;
                const currentStatusIdVal = badge.dataset.statusId;

                currentOrderId = orderId;
                currentStatusId = parseInt(currentStatusIdVal);

                const invoiceCell = badge.closest('tr').querySelector('td:nth-child(3)');
                document.getElementById('modalInvoice').textContent = 'Invoice: ' + invoiceCell.textContent;

                document.getElementById('statusModal').classList.remove('hidden');
                document.getElementById('statusModal').classList.add('flex');

                try {
                    const res = await fetch(`../server/order-actions.php?action=get_timeline&order_id=${orderId}`);
                    const data = await res.json();

                    if (data.status === 'success') {
                        renderTimeline(data.statuses, data.logs);
                    } else {
                        alert('Error: ' + data.msg);
                        document.getElementById('statusModal').classList.add('hidden');
                        document.getElementById('statusModal').classList.remove('flex');
                    }
                } catch (err) {
                    alert('Gagal memuat timeline');
                    document.getElementById('statusModal').classList.add('hidden');
                    document.getElementById('statusModal').classList.remove('flex');
                }
            });
        });

        /* ================= RENDER TIMELINE ================= */
        function renderTimeline(statuses, logs) {
            const timeline = document.getElementById('statusTimeline');
            timeline.innerHTML = '';

            const logMap = {};
            logs.forEach(log => {
                logMap[log.status_id] = log;
            });

            statuses.forEach((status, index) => {
                const log = logMap[status.id];
                const isActive = log !== undefined;
                const isPastCurrent = status.id <= currentStatusId;
                const isDisabled = status.id < currentStatusId;

                const div = document.createElement('div');
                div.className = 'flex items-start gap-4 mb-4 group';

                div.innerHTML = `
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center ${isActive ? 'bg-emerald-500 text-white' : isPastCurrent ? 'bg-gray-300' : 'bg-gray-200'} transition">
                            ${isActive ? '<i class="fa-solid fa-check"></i>' : '<span class="text-sm font-bold">' + (index + 1) + '</span>'}
                        </div>
                        ${index < statuses.length - 1 ? '<div class="w-1 h-12 ' + (isActive ? 'bg-emerald-300' : 'bg-gray-200') + '"></div>' : ''}
                    </div>
                    
                    <div class="flex-1">
                        <button 
                            class="status-option text-left w-full p-4 rounded-lg border-2 transition ${
                                isDisabled 
                                    ? 'border-gray-200 bg-gray-50 cursor-not-allowed opacity-50' 
                                    : isActive 
                                        ? 'border-emerald-500 bg-emerald-50' 
                                        : 'border-gray-200 hover:border-emerald-400 hover:bg-emerald-50 cursor-pointer'
                            }"
                            data-status-id="${status.id}"
                            ${isDisabled ? 'disabled' : ''}>
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-bold text-lg ${isActive ? 'text-emerald-700' : 'text-gray-700'}">${status.nama}</h3>
                                    <p class="text-sm text-gray-500 mt-1">${status.deskripsi || '-'}</p>
                                </div>
                                ${isActive ? '<div class="text-xs text-emerald-600 font-semibold">AKTIF</div>' : ''}
                            </div>
                            ${log ? `
                                <div class="mt-3 text-xs text-gray-600 flex items-center gap-2">
                                    <i class="fa-solid fa-clock"></i>
                                    <span>${formatDate(log.created_at)}</span>
                                </div>
                            ` : ''}
                        </button>
                    </div>
                `;

                timeline.appendChild(div);
            });

            document.querySelectorAll('.status-option:not([disabled])').forEach(btn => {
                btn.addEventListener('click', () => {
                    const statusId = parseInt(btn.dataset.statusId);
                    selectedNewStatus = statusId;

                    // Highlight pilihan
                    document.querySelectorAll('.status-option').forEach(opt => {
                        opt.classList.remove('ring-2', 'ring-emerald-500');
                    });
                    btn.classList.add('ring-2', 'ring-emerald-500');
                });
            });
        }

        /* ================= FORMAT DATE ================= */
        function formatDate(dateStr) {
            const date = new Date(dateStr);
            const options = {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            return date.toLocaleDateString('id-ID', options);
        }

        /* ================= CLOSE MODAL ================= */
        document.getElementById('closeModal').addEventListener('click', () => {
            document.getElementById('statusModal').classList.add('hidden');
            document.getElementById('statusModal').classList.remove('flex');
            selectedNewStatus = null;
        });

        /* ================= SAVE STATUS ================= */
        document.getElementById('saveStatus').addEventListener('click', async () => {
            if (!selectedNewStatus || !currentOrderId) {
                alert('Silakan pilih status terlebih dahulu');
                return;
            }

            if (selectedNewStatus === currentStatusId) {
                alert('Status tidak berubah');
                return;
            }

            const formData = new URLSearchParams();
            formData.append('action', 'update_status');
            formData.append('order_id', currentOrderId);
            formData.append('status_id', selectedNewStatus);

            try {
                const res = await fetch('../server/order-actions.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await res.json();

                if (data.status === 'success') {
                    alert('✅ Status berhasil diperbarui!');
                    location.reload();
                } else {
                    alert('❌ ' + data.msg);
                }
            } catch (err) {
                alert('❌ Terjadi kesalahan saat menyimpan status');
            }
        });

        /* ================= CLOSE MODAL ON OUTSIDE CLICK ================= */
        [document.getElementById('statusModal'),
            document.getElementById('completeModal'),
            document.getElementById('deleteModal'),
            document.getElementById('addOrderModal')
        ].forEach(modal => {
            if (modal) {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                    }
                });
            }
        });

        /* ================= ADD ORDER MODAL ================= */
        const addOrderBtn = document.getElementById('addOrderBtn');
        const addOrderModal = document.getElementById('addOrderModal');
        const closeAddModal = document.getElementById('closeAddModal');
        const addOrderForm = document.getElementById('addOrderForm');

        addOrderBtn.addEventListener('click', () => {
            addOrderModal.classList.remove('hidden');
            addOrderModal.classList.add('flex');
        });

        closeAddModal.addEventListener('click', () => {
            addOrderModal.classList.add('hidden');
            addOrderModal.classList.remove('flex');
            addOrderForm.reset();
        });

        /* ================= PRICE MASKING ================= */
        const totalMask = document.getElementById('total_harga_mask');
        const totalVal = document.getElementById('total_harga_val');
        const dpMask = document.getElementById('dp_mask');
        const dpVal = document.getElementById('dp_val');

        totalMask.addEventListener('input', (e) => {
            const val = unformatRupiah(e.target.value);
            e.target.value = formatRupiah(val);
            totalVal.value = val;
        });

        dpMask.addEventListener('input', (e) => {
            const val = unformatRupiah(e.target.value);
            e.target.value = formatRupiah(val);
            dpVal.value = val;
        });

        /* ================= SUBMIT ADD ORDER ================= */
        addOrderForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = addOrderForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...';
            submitBtn.disabled = true;

            const formData = new FormData(addOrderForm);
            formData.append('action', 'create_order');

            try {
                const res = await fetch('../server/order-actions.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await res.json();

                if (data.status === 'success') {
                    alert('✅ Pesanan berhasil dibuat!');
                    location.reload();
                } else {
                    alert('❌ ' + data.msg);
                }
            } catch (err) {
                alert('❌ Terjadi kesalahan saat membuat pesanan');
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    </script>
</body>

</html>